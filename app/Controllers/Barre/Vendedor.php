<?php

namespace App\Controllers\Barre;

use App\Controllers\BaseController;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Vendedor extends BaseController
{
    private const ROLE_CLIENTE = 12;   // ← Ajusta este valor
    protected $userService;
    protected $db;

    public function __construct()
    {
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
            'title' => 'Agendar Clases - Club Barre',
            'user_token' => $userToken,
            'body' => 'agendar_clases_barre',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_crear_reserva', $data, 'dashboard');
    }

    public function buscarCliente()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $query = trim($this->request->getPost('query'));
        if (empty($query)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Ingresa un nombre o teléfono.'
            ]);
        }

        // Buscar cliente (solo con rol de cliente)
        $cliente = $this->db
            ->table('users u')
            ->select('u.user_token, u.full_name, u.phone')
            ->groupStart()
            ->like('u.phone', $query)
            ->orLike('u.full_name', $query)
            ->groupEnd()
            ->where('u.user_token IN (
            SELECT ur.user_token 
            FROM user_roles ur 
            WHERE ur.role_id = ' . self::ROLE_CLIENTE . ' 
            AND ur.deleted_at IS NULL
        )')
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$cliente) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cliente no encontrado.'
            ]);
        }

        $saldo = $this->calcularSaldoClases($cliente->user_token);

        return $this->response->setJSON([
            'status' => true,
            'cliente' => [
                'user_token' => $cliente->user_token,
                'full_name' => $cliente->full_name,
                'phone' => $cliente->phone
            ],
            'saldo' => $saldo
        ]);
    }

    private function calcularSaldoClases(string $userToken): int
    {
        // Total comprado
        $totalComprado = $this->db->table('credit_balances')
            ->select('COALESCE(SUM(class_quota), 0) as total')
            ->where('user_token', $userToken)
            ->where('is_redeemed', 0)
            ->where('is_cancelled', 0)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRow()
            ->total ?? 0;

        // Total usado (reservas no canceladas)
        $totalUsado = $this->db->table('bookings')
            ->where('user_token', $userToken)
            ->whereIn('status', ['pendiente', 'confirmada', 'asistida', 'no_show'])
            ->where('deleted_at IS NULL')
            ->countAllResults();

        return max(0, (int) $totalComprado - (int) $totalUsado);
    }
}