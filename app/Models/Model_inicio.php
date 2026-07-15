<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\HTTP\IncomingRequest;
use DateTime;

class Model_inicio extends Model
{
    // Inyectar Request si es necesario (mejor práctica)
    protected $request;

    public function __construct(IncomingRequest $request = null)
    {
        parent::__construct();
        $this->request = $request ?? \Config\Services::request();
    }

    public function insertar_comentario(array $data): bool
    {
        $db = $this->db;
        $builder = $db->table('comentario');

        // Campos permitidos (protección)
        $allowed = ['nombre', 'correo', 'comentario', 'blog_id'];
        $filteredData = array_intersect_key($data, array_flip($allowed));

        try {
            return $builder->insert($filteredData);
        } catch (\Exception $e) {
            log_message('error', 'Error al insertar comentario: ' . $e->getMessage());
            return false;
        }
    }

    public function insertID(): int
    {
        // Retorna el último ID insertado
        return $this->db->insertID();
    }

    public function getBlog()
    {
        return $this->db->table('blog')
            ->where('estado', '1')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function getBlogLimit()
    {
        return $this->db->table('blog')
            ->where('estado', '1')
            ->orderBy('id', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();
    }
    public function getComentario($id)
    {
        return $this->db->table('comentario')
            ->where('blog_id', $id)
            ->where('estado', '1')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function getBlogId($id)
    {
        return $this->db->table('blog')
            ->where('id', $id)
            ->where('estado', '1')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();
    }
}