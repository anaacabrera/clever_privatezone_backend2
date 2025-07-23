<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva respuesta</title>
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
                            @include('emails.firma')
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>