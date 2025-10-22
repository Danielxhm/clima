<?php

namespace App\Services;

use App\Contracts\ClimaInterface;

class ServiceFicticio1 implements ClimaInterface
{
    public function getTimeClima(string $city): array
    {
        return [
            'proveedor' => 'OpenWeather(Soleado)',
            'localizacion' => $city,
            'temperatura' => 28,
            'descripcion' => 'Mayormente soleado con pocas nubes',
        ];
    }
}