<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\UserRoleModel;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Dashboard extends BaseController
{
    protected $userRoleModel;
    protected $userModel;
    protected $db;
    protected $userService;

    public function __construct()
    {
        $this->userRoleModel = new UserRoleModel();
        $this->userModel = new UserModel();
        $this->userService = new UserService();
        // Inicializar la conexión a la base de datos para usar $this->db
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Asumimos que el filtro Auth ya validó el JWT y lo guardó en $request->jwt
        $decoded = $this->request->jwt ?? null;

        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }

        $userToken = $decoded->user_token;

        // Obtener roles del usuario (activos y no eliminados)
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);

        // Extraer IDs para usar en la vista
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Panel Principal',
            'user_token' => $userToken,
            'body' => 'inicio_dashboard',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/view_inicio', $data, 'dashboard');
    }

    public function perfil()
    {
        $decoded = $this->request->jwt ?? null;

        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }

        $userToken = $decoded->user_token;

        // Obtener roles del usuario (activos y no eliminados)
        $user = $this->userModel
            ->select('*')
            ->where('user_token', $userToken)
            ->where('deleted_at', null)
            ->findAll();

        // Obtener roles del usuario (activos y no eliminados)
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);

        // Extraer IDs para usar en la vista
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Perfil de Usuario',
            'user_token' => $userToken,
            'user' => $user,
            'body' => 'perfil',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];
        return renderLayout('Dashboard/Perfil/view_perfil', $data, 'dashboard');
    }

    public function seguridad()
    {
        $decoded = $this->request->jwt ?? null;

        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }

        $userToken = $decoded->user_token;

        // Obtener roles del usuario (activos y no eliminados)
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);

        // Extraer IDs para usar en la vista
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Perfil de Usuario',
            'body' => 'seguridad',
            'user_token' => $userToken,
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];
        return renderLayout('Dashboard/Perfil/view_security_perfil', $data, 'dashboard');
    }

    public function actualizarPerfil()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $decoded = $this->request->jwt ?? null;

        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $userToken = $decoded->user_token;

        // Validación
        $rules = [
            'user_token' => [
                'rules' => 'required|alpha_numeric',
                'errors' => [
                    'required' => 'El identificador del usuario es obligatorio.',
                    'alpha_numeric' => 'El identificador del usuario debe ser alfanumérico.'
                ]
            ],
            'full_name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre completo es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 150 caracteres.'
                ]
            ],
            'user' => [
                'rules' => "required|min_length[3]|max_length[50]|is_unique[users.user,user_token,{$userToken}]",
                'errors' => [
                    'required' => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre de usuario no puede exceder los 50 caracteres.',
                    'is_unique' => 'Este nombre de usuario ya está en uso. Por favor, elige otro.'
                ]
            ],
            'phone' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El número de teléfono es obligatorio.'
                ]
            ],
            'email' => [
                'rules' => "required|valid_email|is_unique[users.email,user_token,{$userToken}]",
                'errors' => [
                    'required' => 'El correo electrónico es obligatorio.',
                    'valid_email' => 'Por favor, ingresa un correo electrónico válido.',
                    'is_unique' => 'Este correo ya está asociado a otra cuenta. Usa uno diferente.'
                ]
            ]
        ];

        $data = $this->request->getPost(array_keys($rules));
        $data['user_token'] = $userToken;

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Preparar datos para actualizar
        $updateData = [
            'full_name' => $data['full_name'],
            'user' => $data['user'],
            'phone' => $data['phone'],
            'email' => $data['email'],
        ];

        // Si se subió una imagen nueva, ya debe estar en $_POST['photo_perfil']
        if ($this->request->getPost('photo_perfil')) {
            $updateData['photo_perfil'] = $this->request->getPost('photo_perfil');
        }
        // Actualizar en BD
        try {
            $result = $this->db->table('users')
                ->set($updateData)
                ->where('user_token', $userToken)
                ->update();
            if ($result === false) {
                throw new \Exception('Error al actualizar en el modelo.');
            }
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Perfil actualizado correctamente.'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar los cambios.'
            ]);
        }
    }

    public function cambiarContrasena()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $userToken = $decoded->user_token;

        // Validación
        $rules = [
            'contrasena_actual' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Debes ingresar tu contraseña actual para continuar.'
                ]
            ],
            'contrasena_nueva' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'La nueva contraseña es obligatoria.',
                    'min_length' => 'La nueva contraseña debe tener al menos 6 caracteres.'
                ]
            ],
            'contrasena_confirmar' => [
                'rules' => 'required|matches[contrasena_nueva]',
                'errors' => [
                    'required' => 'Debes confirmar tu nueva contraseña.',
                    'matches' => 'Las contraseñas no coinciden. Por favor, verifica lo que escribiste.'
                ]
            ]
        ];

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Verificar contraseña actual
        $user = $this->userModel
            ->where('user_token', $userToken)
            ->first();

        if (!$user || !password_verify($data['contrasena_actual'], $user->password_hash)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'La contraseña actual es incorrecta.'
            ]);
        }

        // Actualizar contraseña
        $nuevaContrasenaHash = password_hash($data['contrasena_nueva'], PASSWORD_BCRYPT);

        try {
            $result = $this->db->table('users')
                ->set(['password_hash' => $nuevaContrasenaHash])
                ->where('user_token', $userToken)
                ->update();
            if ($result === false) {
                throw new \Exception('Error al actualizar en el modelo.');
            }
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Contraseña actualizada correctamente.'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar los cambios.'
            ]);
        }
    }

    public function upload_images()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON([
                'error' => 'Acceso no permitido.'
            ]);
        }
        $carpeta = FCPATH . 'assets/uploads/images/';
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        if (empty($_FILES['file']) || $_FILES['file']['error']) {
            return $this->response->setJSON([
                'error' => 'No se ha seleccionado ninguna imagen o hubo un error.'
            ]);
        }

        $archivo = $_FILES['file'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $nombre_original = pathinfo($archivo['name'], PATHINFO_FILENAME);

        // Limpiar nombre
        $nombre_limpio = preg_replace('/[^a-z0-9\-_]/i', '_', $nombre_original);
        $nombre_limpio = preg_replace('/_+/', '_', $nombre_limpio);
        $nombre_limpio = trim($nombre_limpio, '_');
        $nombre_base = uniqid('img_') . '_' . $nombre_limpio;

        $nombre_subida = $nombre_base . '.' . $extension;
        $ruta_subida = $carpeta . $nombre_subida;

        // Validar tipo y tamaño
        $tipos_permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extension, $tipos_permitidos)) {
            return $this->response->setJSON([
                'error' => 'Tipo de archivo no permitido.'
            ]);
        }

        // Mover archivo subido
        if (!move_uploaded_file($archivo['tmp_name'], $ruta_subida)) {
            return $this->response->setJSON([
                'error' => 'Error al mover el archivo.'
            ]);
        }

        // Convertir a WebP
        $ruta_webp = $carpeta . $nombre_base . '.webp';
        $conversion_exitosa = $this->convertirAWebP($ruta_subida, $ruta_webp);

        // Eliminar original si se convirtió
        if ($conversion_exitosa) {
            unlink($ruta_subida);
            $archivo_final = 'assets/uploads/images/' . $nombre_base . '.webp';
        } else {
            $archivo_final = 'assets/uploads/images/' . $nombre_subida;
        }

        // Retornar URL pública
        $url_final = base_url($archivo_final);

        return $this->response->setJSON([
            'nombreArchivo' => $archivo_final
        ]);
    }

    protected function convertirAWebP($ruta_original, $ruta_webp, $calidad = 80)
    {
        $extension = strtolower(pathinfo($ruta_original, PATHINFO_EXTENSION));
        $imagen = false;

        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                $imagen = imagecreatefromjpeg($ruta_original);
                break;
            case 'png':
                $imagen = imagecreatefrompng($ruta_original);
                // Soporte para transparencia
                imagepalettetotruecolor($imagen);
                imagealphablending($imagen, false);
                imagesavealpha($imagen, true);
                break;
            case 'webp':
                // Ya es WebP
                copy($ruta_original, $ruta_webp);
                return true;
            default:
                return false;
        }

        if ($imagen) {
            $resultado = imagewebp($imagen, $ruta_webp, $calidad);
            imagedestroy($imagen);
            return $resultado;
        }

        return false;
    }
}