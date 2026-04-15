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
        $baseUrl = $this->config->base_url ?: 'http://pruebas.ecofactura.com.gt:8080';

        $response = Http::get("{$baseUrl}/fel/areceptorinfo", [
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

    public function certifyDocument(Sale $sale, string $xml): array
    {
        $baseUrl = $this->config->base_url ?: 'http://pruebas.ecofactura.com.gt:8080';

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/xml',
            ])->post("{$baseUrl}/fel/certificar", $xml);

            $body = $response->body();

            Log::info('FEL Response', ['body' => $body, 'sale_id' => $sale->id]);

            if (str_contains($body, '<uuid>')) {
                preg_match('/<uuid>(.*?)<\/uuid>/', $body, $uuidMatch);
                preg_match('/<serie>(.*?)<\/serie>/', $body, $seriesMatch);
                preg_match('/<numero>(.*?)<\/numero>/', $body, $numberMatch);

                return [
                    'success' => true,
                    'uuid' => $uuidMatch[1] ?? null,
                    'series' => $seriesMatch[1] ?? null,
                    'number' => $numberMatch[1] ?? null,
                    'raw_response' => $body,
                ];
            }

            return [
                'success' => false,
                'error_code' => $this->extractErrorCode($body),
                'error_message' => $body,
                'raw_response' => $body,
            ];
        } catch (\Exception $e) {
            Log::error('FEL Certification Error', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'error_code' => 'NETWORK_ERROR',
                'error_message' => $e->getMessage(),
            ];
        }
    }

    protected function extractErrorCode(string $body): string
    {
        if (preg_match('/Error:\s*(\d+)/', $body, $matches)) {
            return $matches[1];
        }

        return 'UNKNOWN';
    }
}
