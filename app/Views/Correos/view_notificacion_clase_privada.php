<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Clase Privada Asignada</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <!-- Header -->
        <tr>
            <td style="background-color: #0d6efd; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;">
                <h1 style="color: #ffffff; margin: 0; font-size: 24px;">
                    🎯 Nueva Clase Privada
                </h1>
            </td>
        </tr>

        <!-- Content -->
        <tr>
            <td style="padding: 30px 20px;">
                <h2 style="color: #333333; margin-top: 0;">Hola
                    <?= esc($instructor_name ?? 'Instructor') ?>,
                </h2>

                <p style="color: #666666; line-height: 1.6;">
                    <?= esc($razon ?? 'Te han asignado una nueva clase privada') ?>
                </p>

                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>Clase:</strong>
                        <?= esc($class_name ?? 'Sin nombre') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>Cliente:</strong>
                        <?= esc($client_name ?? 'Por asignar') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>Fecha:</strong>
                        <?= esc($fecha ?? 'Sin fecha') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>Precio:</strong> $
                        <?= number_format($price ?? 0, 0, ',', '.') ?>
                    </p>
                </div>

                <p style="color: #666666; line-height: 1.6;">
                    Por favor, confirma tu disponibilidad para esta clase privada.
                    Si tienes alguna consulta, no dudes en contactarnos.
                </p>

                <div style="text-align: center; margin: 30px 0;">
                    <a href="<?= base_url('dashboard') ?>"
                        style="background-color: #0d6efd; color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
                        Ver en el Dashboard
                    </a>
                </div>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td
                style="background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 0 0 8px 8px; color: #666666; font-size: 14px;">
                <p style="margin: 5px 0;">
                    <strong>CasaMume</strong>
                </p>
                <p style="margin: 5px 0;">
                    📍 Cra. 35 #52-34, Cabecera del Llano, Bucaramanga
                </p>
                <p style="margin: 5px 0;">
                    📞 Contacto: +57 (300) 243-5658
                </p>
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #999999;">
                    Este es un mensaje automático, por favor no respondas a este correo.
                </p>
            </td>
        </tr>
    </table>
</body>

</html>