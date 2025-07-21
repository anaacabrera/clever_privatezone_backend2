<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo seguimiento</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <div style="max-width: 600px; margin: auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px;">
        {{-- Logo --}}
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="{{ asset('images/Logo_CleverBusiness.png') }}" alt="Logo" style="max-width: 180px;">
        </div>

        {{-- Mensaje principal --}}
        <h2 style="text-align: center; color: #333;">
            <strong>Se ha creado un nuevo seguimiento para el soporte nº{{ $seguimiento->soporte_id }}</strong>
        </h2>

        <p style="font-size: 16px; color: #333;">
            El usuario <strong>{{ $usuario->nombre }}</strong> ha registrado un nuevo seguimiento.
        </p>
        <p style="font-size: 16px; color: #333; margin-top: 20px;">
            <strong>Nuevo seguimiento</strong><br>
             {!! nl2br(e($seguimiento->comentario)) !!}
        </p>
        <p style="font-size: 16px; color: #333;">
            Entra en la zona privada para gestionarlo:
            <br>
            <a href="{{ url('/home/soporte/' . $seguimiento->soporte_id) }}" style="color: #007bff; text-decoration: none;">
                Ir a la zona privada
            </a>
        </p>
    </div>
</body>

</html>