<?php

namespace App\Services\Fel;

use App\Models\ElectronicDocument;
use App\Models\Sale;
use App\Models\TenantFelConfig;
use Illuminate\Support\Facades\DB;

class FelService
{
    protected ?TenantFelConfig $config;

    protected EcofacturaFelProvider $provider;

    public function __construct()
    {
        $this->provider = new EcofacturaFelProvider;
    }

    public function setConfig(TenantFelConfig $config): self
    {
        $this->config = $config;
        $this->provider->setConfig($config);

        return $this;
    }

    public function processFelSale(Sale $sale): ElectronicDocument
    {
        $this->config = $this->config
            ?? $sale->tenant->activeFelConfig()->first();

        if (! $this->config) {
            throw new \Exception('No hay configuración FEL activa para este tenant');
        }

        $this->provider->setConfig($this->config);

        return DB::transaction(function () use ($sale) {
            $xml = $this->provider->generateXml($sale);

            $doc = ElectronicDocument::create([
                'tenant_id' => $sale->tenant_id,
                'sale_id' => $sale->id,
                'provider' => 'ecofactura',
                'document_type' => 'FACT',
                'request_xml' => $xml,
                'status' => 'pending',
            ]);

            $result = $this->provider->certifyDocument($sale, $xml);

            if ($result['success']) {
                $doc->update([
                    'uuid' => $result['uuid'],
                    'series' => $result['series'],
                    'number' => $result['number'],
                    'certified_at' => now(),
                    'status' => 'certified',
                    'response_raw' => $result['raw_response'],
                ]);

                $sale->update([
                    'should_send_to_sat' => true,
                    'sent_to_sat_at' => now(),
                ]);
            } else {
                $doc->update([
                    'status' => 'failed',
                    'error_code' => $result['error_code'] ?? 'UNKNOWN',
                    'error_message' => $result['error_message'] ?? 'Error desconocido',
                    'response_raw' => $result['raw_response'] ?? null,
                ]);
            }

            return $doc;
        });
    }

    public function validateNit(string $nit): array
    {
        if (! $this->config) {
            throw new \Exception('No hay configuración FEL configurada');
        }

        return $this->provider->validateNit($nit);
    }
}
