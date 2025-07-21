<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo soporte</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; margin: auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px;">
        {{-- Logo --}}
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="{{ asset('images/Logo_CleverBusiness.png') }}" alt="Logo" style="max-width: 180px;">
        </div>

        {{-- Mensaje principal --}}
        <h2 style="text-align: center; color: #333;">
            <strong>Se ha creado un nuevo soporte nº{{ $soporte->id }}</strong>
        </h2>

        <p style="font-size: 16px; color: #333;">
            El usuario <strong>{{ $usuario->nombre }}</strong> ha creado un nuevo soporte:
        </p>

        <p style="font-size: 16px; color: #333; margin-top: 30px;">
            <strong>Asunto</strong><br>
            {{ $soporte->asunto }}
        </p>

        <p style="font-size: 16px; color: #333; margin-top: 20px;">
            <strong>Consulta</strong><br>
            {!! nl2br(e(strip_tags($soporte->descripcion))) !!}
        </p>
        <p style="font-size: 16px; color: #333;">
            Entre en la zona privada para gestionarlo:
            <br>
            <a href="{{ url('/home/soporte/' . $soporte->id) }}" style="color: #007bff; text-decoration: none;">
                Ir a la zona privada
            </a>
        </p>
    </div>
</body>
</html>