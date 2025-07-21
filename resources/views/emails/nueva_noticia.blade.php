<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva noticia</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; margin: auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px;">
        {{-- Logo --}}
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="{{ asset('images/Logo_CleverBusiness.png') }}" alt="Logo" style="max-width: 180px;">
        </div>

        {{-- Mensaje principal --}}
        <h2 style="text-align: center; color: #333;">
            <strong>Se ha añadido una nueva noticia en la zona privada</strong>
        </h2>

        <p style="font-size: 16px; color: #333;">
            El equipo técnico de Cleverbusiness ha respondido a su sugerencia.
        </p>
        <p style="font-size: 16px; color: #333; margin-top: 20px;">
            <strong>Noticia</strong><br>
            {!! nl2br(e($noticia->contenido)) !!}
        </p>
        <a href="{{ url('/home/sugerencias?appId=' . $sugerencia->aplicacion_id)}}" style="color: #007bff; text-decoration: none;">
            Haga clic aquí para verla en la zona privada.
        </a>
        </p>
        <p style="font-size: 16px; color: #333; margin-top: 20px;">
            Un saludo cordial
        </p>
    </div>
</body>

</html>