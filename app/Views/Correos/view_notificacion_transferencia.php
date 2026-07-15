<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Transferencia Recibida</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #88642d 0%, #c7b54d 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: bold;">
                                ¡Excelente Noticia! 🎉
                            </h1>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding-bottom: 20px;">
                                        <p style="margin: 0; font-size: 16px; color: #333333; line-height: 1.6;">
                                            El cliente <strong style="color: #667eea;"><?=$name?></strong> acaba de realizar una nueva transferencia.
                                        </p>
                                    </td>
                                </tr>
                                
                                <!-- Info Box -->
                                <tr>
                                    <td style="padding: 20px 0;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8f9ff; border-left: 4px solid #667eea; border-radius: 4px;">
                                            <tr>
                                                <td style="padding: 20px;">
                                                    <p style="margin: 0 0 10px 0; font-size: 14px; color: #666666;">
                                                        <strong style="color: #333333;">Detalles de la operación:</strong>
                                                    </p>
                                                    <p style="margin: 5px 0; font-size: 14px; color: #666666;">
                                                        📋 Cliente: <strong><?=$name?></strong>
                                                    </p>
                                                    <p style="margin: 5px 0; font-size: 14px; color: #666666;">
                                                        💰 Monto: <strong><?=number_format($amount, 2, ',', '.') ?></strong>
                                                    </p>
                                                    <p style="margin: 5px 0; font-size: 14px; color: #666666;">
                                                        🕐 Fecha: <strong><?=date('d/m/Y H:i:s')?></strong>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                
                                <!-- Action Text -->
                                <tr>
                                    <td style="padding: 20px 0;">
                                        <p style="margin: 0; font-size: 16px; color: #333333; line-height: 1.6; text-align: center;">
                                            Revisa la operación en <strong>Operaciones de Caja</strong> y procede a aprobarla o rechazarla.
                                        </p>
                                    </td>
                                </tr>
                                
                                <!-- Buttons -->
                                <tr>
                                    <td style="padding: 10px 0 30px 0;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" style="padding: 10px;">
                                                    <a href="<?=base_url('billetera/transferencia')?>" style="display: inline-block; padding: 14px 40px; background-color: #667eea; color: #ffffff; text-decoration: none; border-radius: 6px; font-size: 16px; font-weight: bold; box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);">
                                                        👁 Ir a la web
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                
                                <!-- Warning -->
                                <tr>
                                    <td style="padding: 20px; background-color: #fef3c7; border-radius: 4px; border-left: 4px solid #f59e0b;">
                                        <p style="margin: 0; font-size: 13px; color: #92400e; line-height: 1.5;">
                                            ⚠️ <strong>Importante:</strong> Por favor revisa esta operación lo antes posible para mantener la eficiencia en el procesamiento de transferencias.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #6b7280;">
                                Este es un correo automático, por favor no responder.
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #9ca3af;">
                                © 2026 CasaMume. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>