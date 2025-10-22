<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clima Actual</title>
    <style>
        body { 
            font-family: sans-serif; 
            display: flex; 
            justify-content: center; 
            margin-top: 50px; 
            background-color: #f0f4f8; }

        .card { background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 4px S10px rgba(0,0,0,0.1); 
            text-align: center; 
            min-width: 300px; }
        .card h1 { margin-top: 0; }
        .weather-info { font-size: 3rem; 
            margin: 1rem 0; }
        .provider { font-size: 0.8rem;
             color: #777; 
             margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        @if(isset($weather['error']))
            <h1>Error</h1>
            <p>{{ $weather['error'] }}</p>
        @else
            <h1>Clima en: {{ $weather['localizacion'] }}</h1>
            <div class="weather-info">
                <span>{{ $weather['temperatura'] }}°C</span>
                
            </div>
            <p>{{ $weather['descripcion'] }}</p>
            <p class="provider">Proveedor: {{ $weather['proveedor'] }}</p>
        @endif
    </div>
</body>
</html>