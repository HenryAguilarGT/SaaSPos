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

        $date = $this->sale->sale_date->format('Y-m-d\TH:i:s');
        $uuid = Str::uuid()->toString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<stdTWS xmlns="FEL">';
        $xml .= '<Trn*>';
        $xml .= '<IdDoc>';
        $xml .= '<TipTrnCod>FACT</TipTrnCod>';
        $xml .= '<EstNum>'.htmlspecialchars($tenant->establishment_code ?: '1').'</EstNum>';
        $xml .= '<NumeroInterno>'.$uuid.'</NumeroInterno>';
        $xml .= '<TrnFec>'.$date.'</TrnFec>';
        $xml .= '<TrnHor>'.$this->sale->sale_date->format('H:i:s').'</TrnHor>';
        $xml .= '</IdDoc>';

        $xml .= '<Emisor>';
        $xml .= '<NITEmi>'.htmlspecialchars($tenant->nit ?: '').'</NITEmi>';
        $xml .= '<NomEmi>'.htmlspecialchars($tenant->trade_name ?: $tenant->name).'</NomEmi>';
        $xml .= '<ActEcoEmi>620100</ActEcoEmi>';
        $xml .= '<NomComercial>'.htmlspecialchars($tenant->name).'</NomComercial>';
        $xml .= '<DirEmi>'.htmlspecialchars($tenant->address ?: 'Ciudad').'</DirEmi>';
        $xml .= '<CodEstable>'.htmlspecialchars($tenant->establishment_code ?: '1').'</CodEstable>';
        $xml .= '</Emisor>';

        $xml .= '<Receptor>';
        $xml .= '<NITRec>'.htmlspecialchars($customer?->nit ?: 'CF').'</NITRec>';
        $xml .= '<NomRec>'.htmlspecialchars($customer?->name ?: 'CONSUMIDOR FINAL').'</NomRec>';
        $xml .= '<DirRec>'.htmlspecialchars($customer?->address ?: 'Ciudad').'</DirRec>';
        $xml .= '<TrnBenConNIT>'.htmlspecialchars($customer?->nit ?: 'CF').'</TrnBenConNIT>';
        $xml .= '<TrnEFACECliNom>'.htmlspecialchars($customer?->name ?: 'CONSUMIDOR FINAL').'</TrnEFACECliNom>';
        $xml .= '<TrnEFACECliDir>'.htmlspecialchars($customer?->address ?: 'Ciudad').'</TrnEFACECliDir>';
        $xml .= '</Receptor>';

        $xml .= '<Items>';

        foreach ($items as $item) {
            $xml .= '<Item>';
            $xml .= '<NumLinea>'.$item->id.'</NumLinea>';
            $xml .= '<CodProd>'.htmlspecialchars($item->description).'</CodProd>';
            $xml .= '<DescProd>'.htmlspecialchars($item->description).'</DescProd>';
            $xml .= '<Cantidad>'.number_format($item->qty, 2, '.', '').'</Cantidad>';
            $xml .= '<Unidad>UNI</Unidad>';
            $xml .= '<UniMatRec>UNI</UniMatRec>';
            $xml .= '<MontoItem>'.number_format($item->line_total, 2, '.', '').'</MontoItem>';
            $xml .= '</Item>';
        }

        $xml .= '</Items>';

        $xml .= '<Totales>';
        $xml .= '<MonGravable>'.number_format($this->sale->subtotal, 2, '.', '').'</MonGravable>';
        $xml .= '<MonImpuesto>'.number_format($this->sale->tax_amount, 2, '.', '').'</MonImpuesto>';
        $xml .= '<MonTotal>'.number_format($this->sale->total, 2, '.', '').'</MonTotal>';
        $xml .= '</Totales>';

        $xml .= '<DatosAdicionales>';
        $xml .= '<CampoAdicional Nombre="NIT">'.htmlspecialchars($tenant->nit ?: '').'</CampoAdicional>';
        $xml .= '<CampoAdicional Nombre="NOMBRE">'.htmlspecialchars($tenant->trade_name ?: $tenant->name).'</CampoAdicional>';
        $xml .= '<CampoAdicional Nombre="DIRECCION">'.htmlspecialchars($tenant->address ?: 'Ciudad').'</CampoAdicional>';
        $xml .= '</DatosAdicionales>';

        $xml .= '<DatosLogin>';
        $xml .= '<Usuario>'.htmlspecialchars($this->config->usuario).'</Usuario>';
        $xml .= '<Clave>'.htmlspecialchars($this->config->clave).'</Clave>';
        $xml .= '<IdCliente>'.htmlspecialchars($this->config->cliente).'</IdCliente>';
        $xml .= '</DatosLogin>';

        $xml .= '</Trn*>';
        $xml .= '</stdTWS>';

        return $xml;
    }
}
