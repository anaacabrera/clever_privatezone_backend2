<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva sugerencia</title>
</head>

<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background: #f7f7f7; padding: 30px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eee; padding: 30px;">
                    <tr>
                        <td align="center" style="padding-bottom: 30px;">
                            <img src="{{ asset('images/Logo_CleverBusiness.png') }}" alt="Logo" width="180" style="display: block;">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2 style="text-align: center; color: #333;">
                                <strong>Se ha creado una nueva sugerencia nº{{ $sugerencia->id }}</strong>
                            </h2>
                            <p style="font-size: 16px; color: #333;">
                                El usuario <strong>{{ $usuario->nombre }}</strong> ha creado una nueva sugerencia.
                            </p>
                            <p style="font-size: 16px; color: #333; margin-top: 30px;">
                                <strong>Sugerencia</strong><br>
                                {{ $sugerencia->descripcion }}
                            </p>
                            <p style="font-size: 16px; color: #333;">
                                Entra en la zona privada para gestionarla:
                                <br>
                                <a href="{{ url('/home/sugerencias?id=' . $sugerencia->id . '&openDialog=true') }}" style="color: #007bff; text-decoration: none;">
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