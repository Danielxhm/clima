<?php

namespace App\Services;

use App\Contracts\ClimaInterface;

class ServiceFicticio2 implements ClimaInterface
{
    public function getTimeClima(string $city): array
    {
        return [
            'proveedor' => 'WeatherAPI(Lluvioso)',
            'localizacion' => $city,
            'temperatura' => 22,
            'descripcion' => 'Cielo nublado con probabilidad de lluvia',
        ];
    }
}