<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva respuesta</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; margin: auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px;">
        {{-- Logo --}}
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="{{ asset('images/Logo_CleverBusiness.png') }}" alt="Logo" style="max-width: 180px;">
        </div>

        {{-- Mensaje principal --}}
        <h2 style="text-align: center; color: #333;">
            <strong>Nueva respuesta para su soporte nº{{ $seguimiento->soporte_id }}</strong>
        </h2>
        <p style="font-size: 16px; color: #333;">
            El equipo técnico de Cleverbusiness ha respondido su consulta.
        </p>
        <p style="font-size: 16px; color: #333; margin-top: 20px;">
            <strong>Respuesta</strong><br>
             <a href="{{ url('/home/soporte/' . $seguimiento->soporte_id . '?appId=' . $soporte->aplicacion_id) }}" style="color: #007bff; text-decoration: none;">
                Haga clic aquí para verla en la zona privada.
            </a>
        </p>
        <p style="font-size: 16px; color: #333; margin-top: 20px;">
            Un saludo cordial
        </p>
    </div>
</body>

</html>