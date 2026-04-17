<?php

namespace App\Services\Fel;

use App\Models\Sale;
use App\Models\TenantFelConfig;
use Illuminate\Support\Str;

class EcofacturaXmlBuilder
{
    protected TenantFelConfig $config;

    protected Sale $sale;

    public function __construct(TenantFelConfig $config, Sale $sale)
    {
        $this->config = $config;
        $this->sale = $sale;
    }

    public function build(): string
    {
        $tenant = $this->sale->tenant;
        $customer = $this->sale->customer;
        $items = $this->sale->items;

        $date = $this->sale->sale_date->format('Y-m-d');
        $nitRec = $this->normalizeNit($customer?->nit);
        $trnNum = $this->sale->id ?: 1;

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<stdTWS xmlns="FEL">';
        $xml .= '<TrnEstNum>'.htmlspecialchars($tenant->establishment_code ?: '1', ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnEstNum>';
        $xml .= '<TipTrnCod>FACT</TipTrnCod>';
        $xml .= '<TrnNum>'.htmlspecialchars((string) $trnNum, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnNum>';
        $xml .= '<TrnFec>'.$date.'</TrnFec>';
        $xml .= '<MonCod>GTQ</MonCod>';
        $xml .= '<TrnBenConNIT>'.htmlspecialchars($nitRec, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnBenConNIT>';
        $xml .= '<TrnExp>0</TrnExp>';
        $xml .= '<TrnExento>0</TrnExento>';
        $xml .= '<TrnFraseTipo>0</TrnFraseTipo>';
        $xml .= '<TrnEscCod>0</TrnEscCod>';
        $xml .= '<TrnEFACECliCod></TrnEFACECliCod>';
        $xml .= '<TrnEFACECliNom>'.htmlspecialchars($customer?->name ?: 'CONSUMIDOR FINAL', ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnEFACECliNom>';
        $xml .= '<TrnEFACECliDir>'.htmlspecialchars($customer?->address ?: 'Ciudad', ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnEFACECliDir>';
        $xml .= '<TrnObs>0</TrnObs>';
        $xml .= '<TrnEmail>'.htmlspecialchars($customer?->email ?: '', ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnEmail>';
        $xml .= '<stdTWSD>';

        foreach ($items as $index => $item) {
            $xml .= '<stdTWS.stdTWSCIt.stdTWSDIt>';
            $xml .= '<TrnLiNum>'.htmlspecialchars((string) ($index + 1), ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnLiNum>';
            $xml .= '<TrnArtCod>'.htmlspecialchars($this->normalizeProductCode($item->description), ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnArtCod>';
            $xml .= '<TrnArtNom>'.htmlspecialchars($item->description, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</TrnArtNom>';
            $xml .= '<TrnCan>'.number_format($item->qty, 6, '.', '').'</TrnCan>';
            $xml .= '<TrnVUn>'.number_format($this->getInclusiveUnitValue($item), 6, '.', '').'</TrnVUn>';
            $xml .= '<TrnUniMed>UNI</TrnUniMed>';
            $xml .= '<TrnVDes>0</TrnVDes>';
            $xml .= '<TrnArtBienSer>B</TrnArtBienSer>';
            $xml .= '<TrnArtImpAdiCod>0</TrnArtImpAdiCod>';
            $xml .= '<TrnArtImpAdiUniGrav>0</TrnArtImpAdiUniGrav>';
            $xml .= '</stdTWS.stdTWSCIt.stdTWSDIt>';
        }

        $xml .= '</stdTWSD>';
        $xml .= '</stdTWS>';

        return $xml;
    }

    protected function normalizeNit(?string $nit): string
    {
        if (empty($nit)) {
            return 'CF';
        }

        $clean = preg_replace('/[^0-9A-Za-z]/', '', $nit);

        return $clean === '' ? 'CF' : $clean;
    }

    protected function getTaxRate(): float
    {
        if ($this->sale->subtotal <= 0 || $this->sale->tax_amount <= 0) {
            return 0.0;
        }

        return floatval($this->sale->tax_amount) / floatval($this->sale->subtotal);
    }

    protected function getInclusiveUnitValue($item): float
    {
        $basePrice = floatval($item->unit_price ?: 0);
        $rate = $this->getTaxRate();

        return $basePrice * (1 + $rate);
    }

    protected function normalizeProductCode(string $description): string
    {
        $code = preg_replace('/[^A-Za-z0-9]/', '', $description);

        return substr($code, 0, 50) ?: 'ITEM';
    }
}
