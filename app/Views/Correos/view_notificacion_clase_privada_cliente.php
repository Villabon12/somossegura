<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Clase Privada ha sido Agendada</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <!-- Header -->
        <tr>
            <td style="background-color: #28a745; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;">
                <h1 style="color: #ffffff; margin: 0; font-size: 24px;">
                    ✨ ¡Tu Clase Privada está Lista!
                </h1>
            </td>
        </tr>
        
        <!-- Content -->
        <tr>
            <td style="padding: 30px 20px;">
                <h2 style="color: #333333; margin-top: 0;">Hola <?= esc($client_name ?? 'Cliente') ?>,</h2>
                
                <p style="color: #666666; line-height: 1.6;">
                    ¡Excelentes noticias! Tu clase privada ha sido agendada exitosamente. 
                    Aquí están los detalles:
                </p>
                
                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #28a745;">
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>Clase:</strong> <?= esc($class_name ?? 'Sin nombre') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>Instructor:</strong> <?= esc($instructor_name ?? 'Por asignar') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>📅 Fecha:</strong> <?= esc($fecha ?? 'Sin fecha') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>🕐 Hora:</strong> <?= esc($hora ?? 'Sin hora') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>💰 Precio:</strong> $<?= number_format($price ?? 0, 0, ',', '.') ?>
                    </p>
                    <p style="margin: 10px 0; color: #333333;">
                        <strong>💳 Método de pago:</strong> <?= esc(ucfirst(str_replace('_', ' ', $payment_method ?? 'efectivo'))) ?>
                    </p>
                </div>
                
                <p style="color: #666666; line-height: 1.6; background-color: #fff3cd; padding: 15px; border-radius: 6px; border-left: 4px solid #ffc107;">
                    <strong>📝 Recuerda:</strong> Llega 10 minutos antes de la clase para prepararte. 
                    Usa ropa cómoda y trae tu botella de agua.
                </p>
                
                <div style="text-align: center; margin: 30px 0;">
                    <a href="<?= base_url('cliente/mis-clases') ?>" 
                       style="background-color: #28a745; color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
                        Ver Mis Clases
                    </a>
                </div>
                
                <p style="color: #666666; line-height: 1.6; margin-top: 20px;">
                    Si necesitas cancelar o reprogramar tu clase, por favor contáctanos con al menos 
                    4 horas de anticipación para poder ayudarte.
                </p>
            </td>
        </tr>
        
        <!-- Footer -->
        <tr>
            <td style="background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 0 0 8px 8px; color: #666666; font-size: 14px;">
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