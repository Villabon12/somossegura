<?php

namespace App\Controllers;

use App\Models\UserRoleModel;
use CodeIgniter\Controller;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\UserModel;

class Login extends Controller
{
    private UserModel $userModel;
    private UserRoleModel $userRoleModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userRoleModel = new UserRoleModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data["title"] = 'Iniciar sesión';
        return renderLayout('Login/view_login', $data, 'login');
    }

    public function registrar()
    {
        $data["title"] = 'Registrar usuario';
        return renderLayout('Login/view_register', $data, 'login');
    }

    public function asignar($token)
    {
        $usuario = $this->userModel
            ->where('user_token', $token)
            ->where('password_hash IS NULL OR password_hash = ""') // Solo usuarios sin contraseña
            ->first();

        if (!$usuario) {
            // Token inválido o ya tiene contraseña
            return redirect()->to('/login')->with('error', 'El enlace es inválido o ya ha sido usado.');
        }

        $data["title"] = 'Asignar contraseña';
        $data["token"] = $token; // Pasar el token a la vista para usarlo en el formulario
        return renderLayout('Login/view_reinicio', $data, 'login');
    }

    public function procesarAsignarContrasena()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $token = $this->request->getPost('token');
        $codigoIngresado = $this->request->getPost('codigo_seguridad');
        $contrasena = $this->request->getPost('contrasena');
        $confirmar = $this->request->getPost('confirmar_contrasena');

        // Validaciones
        if (!$token || !$codigoIngresado || !$contrasena || !$confirmar) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Todos los campos son obligatorios.'
            ]);
        }

        if ($contrasena !== $confirmar) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Las contraseñas no coinciden.'
            ]);
        }

        if (strlen($contrasena) < 6) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'La contraseña debe tener al menos 6 caracteres.'
            ]);
        }

        // Buscar usuario por token y verificar código de seguridad
        $usuario = $this->userModel
            ->where('user_token', $token)
            ->where('security_code', $codigoIngresado)
            ->where('password_hash IS NULL OR password_hash = ""')
            ->first();

        if (!$usuario) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Código de seguridad inválido'
            ]);
        }

        // Actualizar contraseña y limpiar el código de seguridad (por seguridad)
        $dataUpdate = [
            'password_hash' => password_hash($contrasena, PASSWORD_DEFAULT),
            'security_code' => null,
        ];

        if ($this->userModel->update($usuario->user_token, $dataUpdate)) {
            return $this->response->setJSON([
                'status' => true,
                'message' => '¡Contraseña asignada con éxito! Ahora puedes iniciar sesión.',
                'redirect' => base_url('login')
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al guardar la contraseña. Intente nuevamente.'
        ]);
    }

    public function registrarUsuario()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $rules = [
            'nombre' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 150 caracteres.'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|max_length[255]|is_unique[users.email]',
                'errors' => [
                    'required' => 'El correo electrónico es obligatorio.',
                    'valid_email' => 'Por favor, ingresa un correo electrónico válido.',
                    'max_length' => 'El correo no puede exceder los 255 caracteres.',
                    'is_unique' => 'Este correo ya está registrado. Usa otro o inicia sesión.'
                ]
            ],
            'celular' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El número de celular es obligatorio.'
                ]
            ],
            'contrasena' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'La contraseña es obligatoria.',
                    'min_length' => 'La contraseña debe tener al menos 6 caracteres.'
                ]
            ],
            'confirmar_contrasena' => [
                'rules' => 'required|matches[contrasena]',
                'errors' => [
                    'required' => 'Debes confirmar tu contraseña.',
                    'matches' => 'Las contraseñas no coinciden. Por favor, verifica.'
                ]
            ]
        ];

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }
        // Generar user_token (UUID o string seguro)
        $userToken = bin2hex(random_bytes(16)); // 32 chars
        $securityCode = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

        $data = [
            'user_token' => $userToken,
            'email' => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('nombre'),
            'phone' => $this->request->getPost('celular'),
            'user' => $this->request->getPost('usuario'),
            'password_hash' => password_hash($this->request->getPost('contrasena'), PASSWORD_DEFAULT),
            'security_code' => $securityCode,
            'health_consent' => $this->request->getPost('health_consent') ? 1 : 0,
            'fecha_nacimiento' => $this->request->getPost('fecha_nacimiento'),
            'is_active' => true,
        ];

        try {
            if ($this->userModel->insert($data)) {
                // Asignar rol de cliente
                if (
                    !$this->userRoleModel->insert([
                        'user_token' => $userToken,
                        'role_id' => 12,
                        'sede_id' => 1, // ajusta según tu lógica
                    ])
                ) {
                    throw new \Exception('Error al asignar el rol de cliente');
                }

                $this->db->table('credit_balances')->insert([
                    'user_token' => $userToken,
                    'amount' => 0,
                    'reason' => 'clase_cortesia',
                    'sede_id' => 1,
                    'class_quota' => 1,
                    'is_redeemed' => false,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                return $this->response->setJSON([
                    'status' => true,
                    'message' => '¡Registro exitoso! Ya puedes iniciar sesión.',
                    'redirect' => base_url('login')
                ]);
            }
            throw new \Exception('Error al insertar');
        } catch (\Exception $e) {
            log_message('error', 'Registro fallido: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al registrar. Intente más tarde.'
            ]);
        }
    }

    public function validaAcceso()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $email = $this->request->getPost('usuario'); // o 'email'
        $password = $this->request->getPost('contrasena');

        if (empty($email) || empty($password)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Todos los campos son obligatorios.'
            ]);
        }

        $user = $this->userModel->where('email', $email)->orWhere('user', $email)->first();

        if (!$user || !password_verify($password, $user->password_hash)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Credenciales inválidas.'
            ]);
        }

        if (!$user->is_active || $user->is_locked) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cuenta desactivada o bloqueada.'
            ]);
        }

        // ✅ Generar JWT
        $jwtConfig = new \Config\Jwt();
        $payload = [
            'iat' => time(),
            'exp' => time() + $jwtConfig->expiresIn,
            'user_token' => $user->user_token,
            'email' => $user->email,
            // Puedes añadir roles aquí si los cargas
        ];

        $token = JWT::encode($payload, $jwtConfig->secretKey, $jwtConfig->algo);

        // Resetear intentos fallidos
        $this->userModel->update($user->user_token, [
            'login_attempts' => 0,
            'is_locked' => false
        ]);

        return $this->response
            ->setCookie('auth_token', $token, $jwtConfig->expiresIn, '', '/', '', true, true, 'Lax')
            ->setJSON([
                'status' => true,
                'message' => 'Inicio de sesión exitoso.',
                'token' => $token,
                'redirect' => base_url('dashboard')
            ]);
    }

    public function session_dest()
    {
        // Determinar si es una petición AJAX/API o navegación web
        $isAjax = $this->request->isAJAX();
        $acceptHeader = $this->request->getHeaderLine('Accept');
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false;

        // Eliminar cookie (si usas cookies para el token en web)
        $response = $this->response
            ->setCookie('auth_token', '', time() - 3600, '', '/', '', true, true, 'Lax');


        if ($isAjax || $isJsonRequest) {
            // Respuesta para móvil o AJAX
            return $response->setJSON([
                'status' => true,
                'message' => 'Sesión cerrada correctamente.'
            ]);
        }

        // Redirección para web tradicional
        return $response->redirect(base_url('login'));
    }
}