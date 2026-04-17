<?php

namespace App\Services\Fel;

use App\Models\Sale;
use App\Models\TenantFelConfig;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EcofacturaFelProvider implements FelProviderInterface
{
    protected ?TenantFelConfig $config;

    public function __construct(?TenantFelConfig $config = null)
    {
        $this->config = $config;
    }

    public function setConfig(TenantFelConfig $config): self
    {
        $this->config = $config;

        return $this;
    }

    public function validateNit(string $nit): array
    {
        $response = Http::get("{$this->getApiRoot()}/areceptorinfo", [
            'Cliente' => $this->config->cliente,
            'Usuario' => $this->config->usuario,
            'Clave' => $this->config->clave,
            'Receptorid' => $nit,
        ]);

        $body = $response->body();

        if (str_contains($body, 'ERROR')) {
            if (str_contains($body, '1050')) {
                return ['valid' => false, 'error' => '1050', 'message' => 'NIT no válido según SAT'];
            }
            if (str_contains($body, '1051')) {
                return ['valid' => false, 'error' => '1051', 'message' => 'NIT no encontrado en SAT'];
            }

            return ['valid' => false, 'error' => 'unknown', 'message' => $body];
        }

        return ['valid' => true, 'data' => $body];
    }

    public function generateXml(Sale $sale): string
    {
        $builder = new EcofacturaXmlBuilder($this->config, $sale);

        return $builder->build();
    }

    protected function getApiRoot(): string
    {
        $baseUrl = rtrim($this->config->base_url ?: 'http://pruebas.ecofactura.com.gt:8080', '/');

        if (preg_match('#/fel$#i', $baseUrl)) {
            return $baseUrl;
        }

        return $baseUrl . '/fel';
    }

    protected function sendXmlRequest(string $endpoint, string $xml)
    {
        return Http::withHeaders([
            'Content-Type' => 'text/xml; charset=UTF-8',
            'SOAPAction' => 'FELaction/ADOCUMENTO.Execute',
        ])->withBody($xml, 'text/xml; charset=UTF-8')->post($endpoint);
    }

    protected function buildAdocumentoRequest(Sale $sale, string $xml): string
    {
        // El manual indica que Cliente y Nitemisor deben llevar el mismo valor.
        $nitemisor = $this->config->cliente;
        $escapedXml = htmlspecialchars($xml, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8"?>'
            .'<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:fel="FEL">'
            .'<soapenv:Header/>'
            .'<soapenv:Body>'
            .'<fel:Documento.Execute>'
            .'<fel:Cliente>'.htmlspecialchars($this->config->cliente, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</fel:Cliente>'
            .'<fel:Usuario>'.htmlspecialchars($this->config->usuario, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</fel:Usuario>'
            .'<fel:Clave>'.htmlspecialchars($this->config->clave, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</fel:Clave>'
            .'<fel:Nitemisor>'.htmlspecialchars($nitemisor, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</fel:Nitemisor>'
            .'<fel:Xmldoc>'.$escapedXml.'</fel:Xmldoc>'
            .'</fel:Documento.Execute>'
            .'</soapenv:Body>'
            .'</soapenv:Envelope>';
    }

    public function certifyDocument(Sale $sale, string $xml): array
    {
        $endpoint = $this->getApiRoot() . '/adocumento';
        $requestXml = $this->buildAdocumentoRequest($sale, $xml);

        try {
            $response = $this->sendXmlRequest($endpoint, $requestXml);
            $body = $response->body();
            $formattedBody = $this->formatResponseBodyForLog($body);
            $readableError = $this->formatReadableMessage($body);

            if ($response->status() === 404) {
                $message = "Endpoint no encontrado: {$endpoint}";
                Log::error('FEL Certification Error', [
                    'error' => $message,
                    'sale_id' => $sale->id,
                    'status' => $response->status(),
                    'raw_response' => $body,
                ]);

                return [
                    'success' => false,
                    'error_code' => 'ENDPOINT_NOT_FOUND',
                    'error_message' => $message,
                    'raw_response' => $body,
                ];
            }

            $responseXml = $this->extractSoapResponse($body);
            $formattedBody = $this->formatResponseBodyForLog($body);
            $readableError = $this->formatReadableMessage($responseXml ?: $body);

            Log::info('FEL Response', [
                'body' => $formattedBody,
                'raw_body' => $body,
                'sale_id' => $sale->id,
            ]);

            $certificationData = $responseXml
                ? $this->extractCertificationData($responseXml)
                : null;

            if ($certificationData) {
                return [
                    'success' => true,
                    'uuid' => $certificationData['uuid'],
                    'series' => $certificationData['series'],
                    'number' => $certificationData['number'],
                    'raw_response' => $body,
                ];
            }

            return [
                'success' => false,
                'error_code' => $this->extractErrorCode($responseXml ?: $body),
                'error_message' => $readableError,
                'raw_response' => $body,
            ];
        } catch (\Exception $e) {
            Log::error('FEL Certification Error', ['error' => $e->getMessage(), 'sale_id' => $sale->id]);

            return [
                'success' => false,
                'error_code' => 'NETWORK_ERROR',
                'error_message' => $e->getMessage(),
            ];
        }
    }

    protected function extractSoapResponse(string $body): ?string
    {
        if (preg_match('/<Respuesta>(.*?)<\/Respuesta>/is', $body, $matches)) {
            return html_entity_decode($matches[1], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        }

        if (preg_match('/<faultstring>(.*?)<\/faultstring>/is', $body, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    protected function extractErrorCode(string $body): string
    {
        if (preg_match('/<Error[^>]*Codigo=["\']?(\d+)["\']?/i', $body, $matches)) {
            return $matches[1];
        }

        if (preg_match('/<faultcode>(.*?)<\/faultcode>/is', $body, $matches)) {
            return trim($matches[1]);
        }

        if (preg_match('/Error:\s*(\d+)/i', $body, $matches)) {
            return $matches[1];
        }

        return 'UNKNOWN';
    }

    protected function extractCertificationData(string $responseXml): ?array
    {
        if (preg_match('/<uuid>(.*?)<\/uuid>/i', $responseXml, $uuidMatch)) {
            preg_match('/<serie>(.*?)<\/serie>/i', $responseXml, $seriesMatch);
            preg_match('/<numero>(.*?)<\/numero>/i', $responseXml, $numberMatch);

            return [
                'uuid' => $uuidMatch[1] ?? null,
                'series' => $seriesMatch[1] ?? null,
                'number' => $numberMatch[1] ?? null,
            ];
        }

        if (! preg_match('/<DTE\b[^>]*NumeroAutorizacion="([^"]+)"[^>]*Numero="([^"]+)"[^>]*Serie="([^"]+)"/i', $responseXml, $matches)) {
            if (! preg_match('/<DTE\b[^>]*Serie="([^"]+)"[^>]*Numero="([^"]+)"[^>]*NumeroAutorizacion="([^"]+)"/i', $responseXml, $matches)) {
                return null;
            }

            return [
                'uuid' => $matches[3] ?? null,
                'series' => $matches[1] ?? null,
                'number' => $matches[2] ?? null,
            ];
        }

        return [
            'uuid' => $matches[1] ?? null,
            'series' => $matches[3] ?? null,
            'number' => $matches[2] ?? null,
        ];
    }

    protected function formatResponseBodyForLog(string $body): string
    {
        if ($json = json_decode($body, true)) {
            return json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        return $this->formatReadableMessage($body);
    }

    protected function formatReadableMessage(string $body): string
    {
        $body = preg_replace('/<\s*head[^>]*>.*?<\/\s*head\s*>/is', '', $body);
        $body = preg_replace('/<\s*style[^>]*>.*?<\/\s*style\s*>/is', '', $body);
        $body = preg_replace('/<\s*script[^>]*>.*?<\/\s*script\s*>/is', '', $body);
        $body = preg_replace('/<\s*(br|p|div|li|tr|td|th|h[1-6]|hr)[^>]*>/i', "\n", $body);
        $body = strip_tags($body);
        $body = html_entity_decode($body, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $body = preg_replace('/\r\n|\r|\n+/', "\n", $body);
        $body = preg_replace('/[ \t]{2,}/', ' ', $body);
        $body = preg_replace('/\n\s+/', "\n", $body);
        $body = preg_replace('/\s+\n/', "\n", $body);
        $body = preg_replace('/\n{2,}/', "\n", $body);

        return trim($body);
    }
}
