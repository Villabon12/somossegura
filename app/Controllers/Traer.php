<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;
use App\Models\ModelDashboard;

class Traer extends Controller
{
    private $session;
    private $modelDashboard;

    public function __construct()
    {
        $this->session = Services::session();
        $this->modelDashboard = new ModelDashboard();
    }


    public function listar()
    {
        $proyectos = $this->request->getGet('proyectos');

        if (empty($proyectos)) {
            $eventos = $this->modelDashboard->getEventosConProyecto();
        } else {
            $proyectos = array_map('intval', (array) $proyectos);
            $eventos = $this->modelDashboard->getEventosPorProyectos($proyectos);
        }

        $data = array_map(function ($evento) {
            return [
                'id' => $evento['id'],
                'title' => $evento['titulo'],
                'start' => (new \DateTime($evento['inicio']))->format('c'),
                'end' => $evento['fin'] ? (new \DateTime($evento['fin']))->format('c') : null,
                'backgroundColor' => $evento['color'] ?? '#5485e4',
                'borderColor' => $evento['color'] ?? '#5485e4',
                'extendedProps' => [
                    'proyecto_id' => (int) $evento['proyecto_id'],
                    'proyecto' => $evento['nombre_proyecto'] ?? 'Sin proyecto',
                    'descripcion' => $evento['descripcion']
                ]
            ];
        }, $eventos);

        return $this->response->setJSON($data);
    }
    public function listarProyectos()
    {
        $proyectos = $this->modelDashboard->getProyectos();
        return $this->response->setJSON($proyectos);
    }

    public function obtenerProyecto($id)
    {
        $proyecto = $this->modelDashboard->getProyectoPorId($id);
        if ($proyecto) {
            return $this->response->setJSON($proyecto);
        } else {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Proyecto no encontrado']);
        }
    }
    public function obtenerCliente($id)
    {
        $cliente = $this->modelDashboard->getFormularioPorId($id);
        if ($cliente) {
            return $this->response->setJSON($cliente);
        } else {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Cliente no encontrado']);
        }
    }

    public function listarNotas()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $usuario_id = $this->session->get('TOKEN'); // Ajusta al campo de tu sesión
        $filtro = $this->request->getGet('filtro') ?? 'all';

        $notas = $this->modelDashboard->getNotasPorUsuario($usuario_id, $filtro);

        return $this->response->setJSON($notas);
    }

    public function obtenerNota($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $nota = $this->modelDashboard->getNotasPorId($id);
        if ($nota) {
            return $this->response->setJSON($nota);
        } else {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Nota no encontrada']);
        }
    }

    public function listarTarea()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $proyecto = $this->request->getGet('proyecto');
        $filtro = $this->request->getGet('filtro') ?? 'all';

        // Si proyecto es "all", no filtra
        $proyecto_id = $proyecto === 'all' ? null : $proyecto;

        $tareas = $this->modelDashboard->getTareasPorProyecto($proyecto_id, $filtro);

        return $this->response->setJSON($tareas);

    }

    public function obtenerTarea($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(404);
        }

        $tarea = $this->modelDashboard->getTareaPorId($id);
        if (!$tarea) {
            return $this->response->setJSON(['error' => 'Tarea no encontrada']);
        }

        $tarea['usuarios_asignados'] = $this->modelDashboard->getUsuariosAsignados($id);
        $tarea['checklist'] = $this->modelDashboard->getChecklist($id);

        return $this->response->setJSON($tarea);
    }
}