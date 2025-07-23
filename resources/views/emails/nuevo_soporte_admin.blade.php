<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo soporte</title>
</head>

<body style="font-family: Tahoma, Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background: #f7f7f7; padding: 30px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px;">
                    <tr>
                        <td align="center" style="padding-bottom: 30px;">
                            <img src="{{ asset('images/Logo_CleverBusiness.png') }}" alt="Logo" width="200" style="display: block;">
                        </td>
                    </tr>
                    <tr>
                        <td>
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
                                {!! $soporte->descripcion !!}
                            </p>
                            <p style="font-size: 16px; color: #333;">
                                Entre en la zona privada para gestionarlo:
                                <br>
                                <a href="{{ url('/home/soporte/' . $soporte->id) }}" style="color: #007bff; text-decoration: none;">
                                    Ir a la zona privada
                                </a>
                            </p>
                            @include('emails.firma')
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>