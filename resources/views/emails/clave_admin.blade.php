<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clave de administración</title>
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
                                <strong>Clave de administración</strong>
                            </h2>
                            <p style="font-size: 16px; color: #333;">
                                Hola {{ $usuario->nombre ?? $usuario->userName }},<br><br>
                                Su clave de administración es:
                            </p>
                            <p style="font-size: 20px; color: #007bff; font-weight: bold; text-align: center; margin: 30px 0;">
                                {{ $usuario->clave_admin }}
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
