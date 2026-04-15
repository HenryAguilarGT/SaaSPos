<?php

namespace App\Services\Fel;

use App\Models\Sale;

interface FelProviderInterface
{
    public function validateNit(string $nit): array;

    public function certifyDocument(Sale $sale, string $xml): array;

    public function generateXml(Sale $sale): string;
}
