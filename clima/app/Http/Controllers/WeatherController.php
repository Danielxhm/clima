<?php

namespace App\Http\Controllers;

use App\Contracts\ClimaInterface;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
   
    public function __construct(protected ClimaInterface $weatherProvider)
    {
    }

    public function show(Request $request)
    {
        // Ciudad por defecto
        $city = $request->input('city', 'San Salvador'); 

        // Usamos el servicio para obtener los datos del clima
        $weatherData = $this->weatherProvider->getTimeClima($city);

        // Enviamos los datos a la vista para que se muestren
        return view('weather', ['weather' => $weatherData]);
    }
}