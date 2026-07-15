<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;
use App\Models\ModelUpdate;

class Update extends Controller
{
    private $session;
    private $modelUpdate;

    private $db;

    public function __construct()
    {
        $this->session = Services::session();
        $this->modelUpdate = new ModelUpdate();
        $this->db = \Config\Database::connect();

    }

    public function updateBlog($id = null)
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'No permitido']);
        }

        $data = [
            'titulo_blog' => $this->request->getPost('titulo_blog'),
            'fecha_blog' => $this->request->getPost('fecha_blog'),
            'fuente_blog' => $this->request->getPost('fuente_blog'),
            'enlace_blog' => $this->request->getPost('enlace_blog'),
            'descripcion' => $this->request->getPost('descripcion'),
            'metadescripcion' => $this->request->getPost('metadescripcion')
        ];

        $imagen = $this->request->getPost('imagen');
        if (!empty($imagen)) {
            $data['portada_imagen'] = $imagen;
        }

        if ($this->modelUpdate->actualizar('blog', $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Registro actualizado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al eliminar.'
            ]);
        }
    }

    public function updateCalendario()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $id = $this->request->getPost('id');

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

        if ($this->modelUpdate->actualizar('calendario', $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Calendario actualizado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar el calendario.'
            ]);
        }
    }

    public function updateProyecto()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $id = $this->request->getPost('id');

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

        if ($this->modelUpdate->actualizar('proyecto', $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Proyecto actualizado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar el proyecto.'
            ]);
        }
    }
    public function updateCliente()
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $id = $this->request->getPost('id_cliente');

        $data = [
            'estado_id' => $this->request->getPost('estado_id'),
        ];

        if ($this->modelUpdate->actualizar('formulario', $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Formulario actualizado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar el formulario.'
            ]);
        }
    }

    public function updateNota($id = null)
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        // Validar que el ID sea válido
        if (!$id || !is_numeric($id)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID de nota inválido.'
            ]);
        }

        // Recoger todos los campos que pueden actualizarse
        $data = [];

        // Solo incluir campos si están presentes en POST
        $importante = $this->request->getPost('importante');
        if ($importante !== null) {
            $data['importante'] = $importante ? 1 : 0;
        }

        $archivado = $this->request->getPost('archivado');
        if ($archivado !== null) {
            $data['archivado'] = $archivado ? 1 : 0;
        }

        $titulo = $this->request->getPost('titulo');
        if ($titulo !== null) {
            $data['titulo'] = trim($titulo);
        }

        $nota = $this->request->getPost('nota');
        if ($nota !== null) {
            $data['nota'] = trim($nota);
        }

        $categoria_id = $this->request->getPost('categoria_id');
        if ($categoria_id !== null && is_numeric($categoria_id)) {
            $data['categoria_id'] = (int) $categoria_id;
        }

        // Validar que haya al menos un campo para actualizar
        if (empty($data)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'No se proporcionaron datos para actualizar.'
            ]);
        }

        // Actualizar en la base de datos
        if ($this->modelUpdate->actualizar('notas', $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Nota actualizada correctamente.',
                'data' => $data // Opcional: devolver los datos actualizados
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar la nota.'
            ]);
        }
    }

    public function actualizarTarea($id = null)
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No permitido']);
        }

        $data = [
            'descripcion' => $this->request->getPost('descripcion'),
            'fecha_inicio' => $this->request->getPost('fecha_inicio'),
            'fecha_final' => $this->request->getPost('fecha_final'),
            'estado_id' => $this->request->getPost('estado_id'),
            'proyecto_id' => $this->request->getPost('proyecto_id')
        ];

        $this->db->transBegin();

        // Actualizar tarea
        $this->modelUpdate->actualizar('tareas', $id, $data);

        // Actualizar usuarios asignados
        $usuarios = $this->request->getPost('usuarios');
        $this->db->table('tareas_asignada')->where('tarea_id', $id)->delete();
        if (!empty($usuarios)) {
            $asignaciones = [];
            foreach ($usuarios as $token) {
                $asignaciones[] = ['tarea_id' => $id, 'usuario_token' => $token, 'activo' => 1];
            }
            $this->db->table('tareas_asignada')->insertBatch($asignaciones);
        }

        // Actualizar checklist
        $checklist = json_decode($this->request->getPost('checklist'), true);
        $this->db->table('tarea_checklist')->where('tarea_id', $id)->delete();
        if (!empty($checklist)) {
            $items = [];
            foreach ($checklist as $item) {
                $items[] = [
                    'tarea_id' => $id,
                    'checklist' => $item['texto'],
                    'check' => $item['check']
                ];
            }
            $this->db->table('tarea_checklist')->insertBatch($items);
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al actualizar la tarea.'
            ]);
        }

        $this->db->transCommit();

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Tarea actualizada correctamente.'
        ]);
    }

    public function eliminar($tabla = null, $id = null)
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'No permitido']);
        }

        $data = [
            'estado' => 0
        ];

        // Eliminar lógicamente
        if ($this->modelUpdate->actualizar($tabla, $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Registro eliminado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al eliminar.'
            ]);
        }
    }

    public function eliminarAlternativo($tabla = null, $id = null)
    {
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'No permitido']);
        }

        $data = [
            'activo' => 0
        ];

        // Eliminar lógicamente
        if ($this->modelUpdate->actualizar($tabla, $id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Registro eliminado correctamente.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al eliminar.'
            ]);
        }
    }

}