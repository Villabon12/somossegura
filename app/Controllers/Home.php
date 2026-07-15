<?php

namespace App\Controllers;

use App\Libraries\EmailService;
use App\Models\Model_inicio;
use CodeIgniter\Controller;
use Config\Services;

use App\Models\PaymentModel;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;

class Home extends Controller
{
    private $model_inicio;
    private $session;
    protected $db;
    protected $paymentModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->paymentModel = new PaymentModel();
        $this->model_inicio = new Model_inicio();
    }

    public function index()
    {
        $data['title'] = 'Inicio - CASA MUME';
        $data['descripcion'] = '';


        return renderLayout('Inicio/view_inicio', $data);
    }

    public function about()
    {
        $data['title'] = 'Nosotros - CASA MUME';
        $data['descripcion'] = '';


        return renderLayout('Inicio/view_nosotros', $data);
    }
    public function Blog()
    {
        $data['title'] = 'Blog - CASA MUME';
        $data['descripcion'] = 'Explora nuestro blog para descubrir los cuidados y consejos para tu salud y belleza.';
        $data['blog'] = $this->model_inicio->getBlog();

        return renderLayout('Inicio/view_blog', $data);
    }
    public function detalle_blog($id)
    {

        $blog = $this->model_inicio->getBlogId($id);
        if (empty($blog)) {
            return redirect()->to(base_url('dashboard/blog'))->with('error', 'Artículo no encontrado.');
        }
        $data['title'] = $blog['titulo_blog'] . ' - UP';
        $data['descripcion'] = $blog['metadescripcion'];
        $data['blog'] = $blog;
        $data['blogs'] = $this->model_inicio->getBlogLimit();
        $data['comentarios'] = $this->model_inicio->getComentario($id);
        return renderLayout('Inicio/view_detalle_blog', $data);
    }
    public function Contact()
    {
        $data['title'] = 'Contact - CASA MUME';
        $data['descripcion'] = '';


        return renderLayout('Inicio/view_contact', $data);
    }
    public function Spa()
    {
        $data['title'] = 'Spa / Peluqueria  - CASA MUME';
        $data['descripcion'] = '';


        return renderLayout('Inicio/view_spa', $data);
    }

    public function Pilate()
    {
        $data['title'] = 'Pilate / Barre  - CASA MUME';
        $data['descripcion'] = '';


        return renderLayout('Inicio/view_Pilate', $data);
    }
    public function legal()
    {
        $data['title'] = 'Aviso Legal - UP';
        $data['descripcion'] = 'Lee nuestro aviso legal para entender cómo protegemos tu privacidad y manejamos tus datos en UP. Tu confianza es nuestra prioridad.';
        return renderLayout('Inicio/view_legal', $data);
    }

    public function recordar()
    {
        $hoy = new \DateTime();
        $data = $this->model_inicio->getContactenosAll();
        if (empty($data)) {
            log_message('info', 'No hay dato para enviar.');
        }
        $email = new EmailService();
        foreach ($data as $contacto) {

            $updated_at = new \DateTime($contacto['update_at']);
            $dias = $hoy->diff($updated_at)->days;

            $html = view('Correos/view_bienvenida', [
                'id' => $contacto['id'],
                'nombre' => $contacto['nombre_completo'],
            ]);
            if ($dias == 2) {
                $email->enviar($contacto['email'], 'Recordatorio de verificacion', $html);
            } elseif ($dias == 5) {
                $email->enviar($contacto['email'], 'Recordatorio de verificacion', $html);
            } elseif ($dias == 7) {
                $this->model_inicio->actualizar_contactenos($contacto['id'], ['estado_id' => 4]);
                log_message('info', "Contacto ID {$contacto['id']} cerrado (estado_id = 4)");
            }
        }

        log_message('info', 'Cron job de recordatorios ejecutado correctamente.');
    }

    public function enviarComentario()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nombre' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'comentario' => 'required|min_length[10]|max_length[1000]',
        ], [
            // Mensajes personalizados (opcional)
            'nombre' => [
                'required' => 'El nombre es obligatorio.',
            ],
            'email' => [
                'required' => 'El correo es obligatorio.',
            ],
            'comentario' => [
                'required' => 'El comentario es obligatorio.',
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $validation->getErrors()
            ]);
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'correo' => $this->request->getPost('email'),
            'comentario' => $this->request->getPost('comentario'),
            'blog_id' => $this->request->getPost('blog_id')
        ];

        if ($this->model_inicio->insertar_comentario($data)) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Gracias por tu comentario.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al enviar. Intente más tarde.'
            ]);
        }
    }

    public function generateRandomString($length)
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        return substr(str_shuffle(str_repeat($chars, ceil($length / strlen($chars)))), 0, $length);
    }

    public function webhook()
    {
        $config = new \Config\MercadoPago();
        $accessToken = $config->getAccessToken();
        MercadoPagoConfig::setAccessToken($accessToken);

        $payload = file_get_contents('php://input');
        $data = json_decode($payload, true);

        // Log para depuración (ya lo tienes funcionando)
        $filePath = WRITEPATH . 'logs/mp_webhook_' . date('Ymd_His') . '.log';
        file_put_contents($filePath, "Received webhook:\n" . json_encode($data, JSON_PRETTY_PRINT) . "\n", FILE_APPEND);

        // Responder inmediatamente con 200
        http_response_code(200);

        // Solo procesar el webhook de tipo "payment.created"
        if (isset($data['action']) && $data['action'] === 'payment.created') {
            $paymentId = $data['data']['id'] ?? null;
            if ($paymentId) {
                try {
                    $ch = curl_init("https://api.mercadopago.com/v1/payments/{$paymentId}");
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        "Authorization: Bearer {$accessToken}",
                        "Accept: application/json"
                    ]);
                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if ($httpCode === 200 && $response) {
                        $mpPayment = json_decode($response, true);
                        if (isset($mpPayment['status']) && $mpPayment['status'] === 'approved') {
                            // Asegúrate de que external_reference sea un JSON válido
                            $ref = json_decode($mpPayment['external_reference'] ?? '', true);
                            if ($ref && isset($ref['user_token'], $ref['service_id'], $ref['class_quota'], $ref['sede_id'])) {
                                // Registrar pago pendiente
                                $paymentData = [
                                    'amount' => $ref['amount'],
                                    'payment_method_id' => 3,
                                    'status' => 'completed',
                                    'sede_id' => $ref['sede_id'],
                                    'service_id' => $ref['service_id'],
                                    'coupon_id' => $ref['coupon_id'],
                                    'created_by_user_token' => $ref['user_token'],
                                    'created_at' => date('Y-m-d H:i:s'),
                                ];
                                $this->paymentModel->insert($paymentData);
                                $pagoId = $this->paymentModel->getInsertID();

                                $this->db->table('sales')->insert([
                                    'register_id' => 5, // ← ¡Ahora es dinámico!
                                    'customer_token' => $ref['user_token'],
                                    'service_id' => $ref['service_id'],
                                    'coupon_id' => $ref['coupon_id'],
                                    'amount' => (float) $ref['amount'],
                                    'payment_method_id' => 3,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);

                                $this->db->table('credit_balances')->insert([
                                    'user_token' => $ref['user_token'],
                                    'amount' => 0,
                                    'reason' => 'compra_mp_' . $ref['service_id'],
                                    'sede_id' => $ref['sede_id'],
                                    'class_quota' => $ref['class_quota'],
                                    'payment_id' => $pagoId,
                                    'is_redeemed' => false,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            } else {
                                log_message('error', "Webhook: external_reference inválido en pago {$paymentId}");
                            }
                        }
                    } else {
                        log_message('error', "MP webhook fetch failed for payment {$paymentId}. HTTP: {$httpCode}. Response: " . ($response ?: 'empty'));
                    }
                } catch (\Exception $e) {
                    log_message('error', "Error en webhook MP: " . $e->getMessage());
                }
            }
        }

        return $this->response->setStatusCode(200);
    }

    public function recordarWhatsApp()
    {
        $model = $this->model_inicio;
        // 1. Obtener próximos eventos
        $eventos = $model->getProximosEventos(5);
        if (empty($eventos)) {
            log_message('info', 'No hay eventos próximos para notificar.');
            return;
        }

        // 2. Obtener teléfonos de usuarios
        $usuarios = $model->getTelefonosUsuariosNotificacion();
        if (empty($usuarios)) {
            log_message('warning', 'No hay usuarios con celular para notificar.');
            return;
        }

        // 3. Enviar a cada usuario
        foreach ($usuarios as $usuario) {
            $telefono = $usuario['celular'];
            if (!$this->validarTelefono($telefono))
                continue;

            // Si hay más de 3 eventos, se usa "y X más"
            $listaEventos = $this->formatearEventosParaPlantilla($eventos);

            // Enviar mensaje
            $this->enviarMensajeWhatsApp($telefono, $listaEventos);
        }

        log_message('info', 'Recordatorios de WhatsApp enviados.');
    }

    private function validarTelefono($telefono)
    {
        // Limpiar y validar formato internacional
        $telefono = preg_replace('/[^0-9]/', '', $telefono);
        return strlen($telefono) >= 10 && in_array(substr($telefono, 0, 2), ['57', '1']); // 57=Colombia, 1=EE.UU
    }

    private function formatearEventosParaPlantilla($eventos)
    {
        $lista = [];
        foreach ($eventos as $event) {
            $lista[] = [
                'titulo' => $event['titulo'],
                'fecha' => $event['fecha'],
                'hora' => $event['hora']
            ];
        }
        return $lista;
    }

    private function enviarMensajeWhatsApp($telefono, $eventos)
    {
        $accessToken = ''; // Tu token
        $url = 'https://graph.facebook.com/v22.0/727002947167749/messages';

        $listaEventos = '';
        foreach ($eventos as $evento) {
            $listaEventos .= " • {$evento['fecha']} ({$evento['hora']}): {$evento['titulo']}";
        }
        $listaEventos = trim($listaEventos);
        $data = [
            'messaging_product' => 'whatsapp',
            'to' => $telefono,
            'type' => 'template',
            'template' => [
                'name' => 'recordatorio_calendario',
                'language' => ['code' => 'es_CO'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $listaEventos],
                            ['type' => 'text', 'text' => 'termina aquí']
                        ]
                    ]
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);
        log_message('debug', "WhatsApp API Response: " . $response);
        if ($error) {
            log_message('error', "Curl Error: " . $error);
        }
        log_message('debug', "WhatsApp enviado a $telefono: " . json_encode($data));
    }

    public function enviarWhatsAppEmbudo($telefono, $nombre, $id)
    {
        $accessToken = ''; // Tu token
        $url = 'https://graph.facebook.com/v22.0/727002947167749/messages';
        ;
        $data = [
            'messaging_product' => 'whatsapp',
            'to' => $telefono,
            'type' => 'template',
            'template' => [
                'name' => 'embudo_venta',
                'language' => ['code' => 'es_CO'],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $nombre]
                        ]
                    ],
                    [
                        'type' => 'button',
                        'sub_type' => 'url',
                        'index' => 0, // El primer botón (índice 0)
                        'parameters' => [
                            [
                                'type' => 'text',
                                'text' => rawurlencode("https://www.upbeyond.com.co/verificacion/{$id}")
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);
        log_message('debug', "WhatsApp API Response: " . $response);
        if ($error) {
            log_message('error', "Curl Error: " . $error);
        }
        log_message('debug', "WhatsApp enviado a $telefono: " . json_encode($data));
    }
}
