<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;
use App\Models\ModelAdd;
use App\Models\ModelDashboard;


class Add extends Controller
{
    private $session;
    private $modelAdd;

    private $modelDashboard;
    private $db;

    public function __construct()
    {
        $this->session = Services::session();
        $this->modelAdd = new ModelAdd();
        $this->modelDashboard = new ModelDashboard();
        $this->db = \Config\Database::connect();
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

    public function crearBlog()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Acceso no permitido.'
            ]);
        }

        $data = [
            'titulo_blog' => $this->request->getPost('titulo_blog'),
            'fecha_blog' => $this->request->getPost('fecha_blog'),
            'portada_imagen' => $this->request->getPost('imagen'),
            'fuente_blog' => $this->request->getPost('fuente_blog'),
            'enlace_blog' => $this->request->getPost('enlace_blog'),
            'descripcion' => $this->request->getPost('descripcion'),
            'metadescripcion' => $this->request->getPost('metadescripcion'),
        ];

        // insertar
        if ($this->modelAdd->insertar('blog', $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Artículo creado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar en la base de datos.'
            ]);
        }
    }

    public function crearCalendario()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }
        $proyectoId = $this->request->getPost('proyecto_id');


        $data = [
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'proyecto_id' => $proyectoId,
        ];

        $inicio = $this->request->getPost('inicio');
        $fin = $this->request->getPost('fin');

        // Si tiene formato ISO (YYYY-MM-DDTHH:mm), convierte a MySQL
        $data['inicio'] = date('Y-m-d H:i:s', strtotime($inicio));
        $data['fin'] = $fin ? date('Y-m-d H:i:s', strtotime($fin)) : null;

        if ($this->modelAdd->insertar('calendario', $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Evento creado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar el evento.'
            ]);
        }
    }

    public function crearProyecto()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $data = [
            'nombre_proyecto' => $this->request->getPost('nombre_proyecto'),
            'fecha_ingreso' => $this->request->getPost('fecha_ingreso'),
            'fecha_salida' => $this->request->getPost('fecha_salida'),
            'estado_id' => $this->request->getPost('estado_id'),
            'color_proyecto' => $this->request->getPost('color_proyecto'),
            'manual_marca' => $this->request->getPost('manual_marca'),
            'valor_contrato' => $this->request->getPost('valor_contrato'),
            'usuario_id' => $this->request->getPost('usuario_id'),
            'nit' => $this->request->getPost('nit'),
            'representante_marca' => $this->request->getPost('representante_marca'),
            'telefono' => $this->request->getPost('telefono'),
            'correo' => $this->request->getPost('correo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'tipo_pago_id' => $this->request->getPost('tipo_pago_id'),
        ];

        if ($this->modelAdd->insertar('proyecto', $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Proyecto creado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar el proyecto.'
            ]);
        }
    }

    public function crearNota()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $data = [
            'titulo' => $this->request->getPost('titulo'),
            'nota' => $this->request->getPost('nota'),
            'categoria_id' => $this->request->getPost('categoria_id'),
            'importante' => $this->request->getPost('importante') ? 1 : 0,
            'usuario_id' => $this->session->get('TOKEN'),
        ];

        if ($this->modelAdd->insertar('notas', $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Nota creada correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar la nota.'
            ]);
        }
    }

    public function crearTarea()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $data = [
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'fecha_inicio' => $this->request->getPost('range-start'),
            'fecha_final' => $this->request->getPost('range-end'),
            'estado_id' => $this->request->getPost('estado_id'),
            'proyecto_id' => $this->request->getPost('proyecto_id'),
            'activo' => 1
        ];

        $this->db->transBegin();
        $this->modelAdd->insertar('tareas', $data);
        $tarea_id = $this->db->insertID();

        // Asignar usuarios
        $usuarios = $this->request->getPost('usuarios');
        if (!empty($usuarios)) {
            $asignaciones = [];
            foreach ($usuarios as $token) {
                $asignaciones[] = [
                    'tarea_id' => $tarea_id,
                    'usuario_token' => $token,
                ];
            }
            $this->modelAdd->insertar('tareas_asignada', $asignaciones);
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al crear la tarea.'
            ]);
        }

        $this->db->transCommit();
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Tarea creada correctamente.'
        ]);
    }

    public function guardarSuscripcion()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404);
        }

        $data = $this->request->getJSON();

        // Validar campos
        if (!isset($data->usuario_token, $data->endpoint, $data->public_key, $data->auth_token)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Datos incompletos'
            ]);
        }

        // Verificar que el usuario existe
        $usuario = $this->modelDashboard->getUsuarioPorToken($data->usuario_token);
        if (!$usuario) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Usuario no encontrado'
            ]);
        }

        // Evitar duplicados por endpoint
        $existe = $this->db->table('usuario_push_subscriptions')
            ->where('endpoint', $data->endpoint)
            ->get()
            ->getRow();

        if ($existe) {
            return $this->response->setJSON(['status' => 'success']);
        }

        // Guardar nueva suscripción
        $this->db->table('usuario_push_subscriptions')->insert([
            'usuario_token' => $data->usuario_token,
            'endpoint' => $data->endpoint,
            'public_key' => $data->public_key,
            'auth_token' => $data->auth_token
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Suscripción guardada'
        ]);
    }
}