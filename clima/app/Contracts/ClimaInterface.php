<?php

namespace App\Contracts;

interface ClimaInterface
{
    public function getTimeClima(string $city): array;
}