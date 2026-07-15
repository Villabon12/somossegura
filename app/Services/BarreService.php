<?php

namespace App\Services;

use App\Models\ServiceModel;
use App\Models\ServiceScheduleModel;
use App\Models\BookingModel;
use CodeIgniter\Database\BaseBuilder;

class BarreService
{
    protected ServiceModel $serviceModel;
    protected ServiceScheduleModel $scheduleModel;
    protected BookingModel $bookingModel;

    public function __construct()
    {
        $this->serviceModel = model(ServiceModel::class);
        $this->scheduleModel = model(ServiceScheduleModel::class);
        $this->bookingModel = model(BookingModel::class);
    }

    /**
     * Obtiene servicios con filtros y paginación
     */
    public function getServicesQuery(string $search = '', int $sedeId = 1, $service = 'barre'): BaseBuilder
    {
        return $this->serviceModel->db->table('services s')
            ->select('s.*')
            ->where('s.deleted_at', null)
            ->where('s.sede_id', $sedeId)
            ->where('s.category', $service)
            ->groupStart()
                ->like('s.name', $search)
            ->groupEnd();
    }

    /**
     * Obtiene horarios programados para un servicio
     */
    public function getSchedulesByService(int $serviceId): array
    {
        return $this->scheduleModel
            ->select('service_schedules.*, users.full_name as instructor_name')
            ->join('staff staff', 'staff.staff_id = service_schedules.instructor_id')
            ->join('users', 'users.user_token = staff.user_token')
            ->where('service_schedules.service_id', $serviceId)
            ->where('service_schedules.is_active', 1)
            ->findAll();
    }

    /**
     * Crea un nuevo horario programado
     */
    public function createSchedule(array $data): bool
    {
        // Calcular end_time = start_time + duration
        $service = $this->serviceModel->find($data['service_id']);
        if (!$service) {
            return false;
        }

        $startTime = new \DateTime($data['start_time']);
        $endTime = clone $startTime;
        $endTime->modify("+{$service->duration_minutes} minutes");

        $scheduleData = [
            'service_id' => $data['service_id'],
            'instructor_id' => $data['instructor_id'],
            'class_date' => $data['class_date'],
            'start_time' => $startTime->format('H:i:s'),
            'end_time' => $endTime->format('H:i:s'),
            'is_active' => 1,
        ];

        return $this->scheduleModel->insert($scheduleData) !== false;
    }

    /**
     * Elimina un horario (soft delete)
     */
    public function deleteSchedule(int $scheduleId): bool
    {
        return $this->scheduleModel->delete($scheduleId);
    }

    /**
     * Obtiene disponibilidad para una fecha específica
     */
    public function getAvailabilityForDate(string $date, int $sedeId): array
    {
        $dayOfWeek = date('N', strtotime($date)); // 1=lunes, 7=domingo

        // Obtener horarios programados para ese día
        $schedules = $this->scheduleModel
            ->select('ss.*, s.name as service_name, s.max_capacity, s.duration_minutes, u.full_name as instructor_name')
            ->join('services s', 's.service_id = ss.service_id')
            ->join('staff st', 'st.staff_id = ss.instructor_id')
            ->join('users u', 'u.user_token = st.user_token')
            ->where('ss.day_of_week', $dayOfWeek)
            ->where('ss.is_active', 1)
            ->where('s.is_active', 1)
            ->where('s.category', 'barre')
            ->where('s.sede_id', $sedeId)
            ->findAll();

        $availability = [];
        foreach ($schedules as $schedule) {
            // Contar reservas existentes para esta fecha + horario
            $bookingsCount = $this->bookingModel
                ->where('schedule_id', $schedule->schedule_id)
                ->where('booking_date', $date)
                ->where('status !=', 'cancelada')
                ->countAllResults();

            $available = $bookingsCount < $schedule->max_capacity;
            $spotsLeft = $schedule->max_capacity - $bookingsCount;

            $availability[] = [
                'schedule_id' => $schedule->schedule_id,
                'service_name' => $schedule->service_name,
                'instructor_name' => $schedule->instructor_name,
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time,
                'max_capacity' => $schedule->max_capacity,
                'bookings_count' => $bookingsCount,
                'spots_left' => $spotsLeft,
                'available' => $available,
                'date' => $date,
            ];
        }

        return $availability;
    }

    /**
     * Crea una reserva para un cliente
     */
    public function createBooking(array $data): bool
    {
        $bookingData = [
            'user_token' => $data['user_token'],
            'schedule_id' => $data['schedule_id'],
            'service_id' => $data['service_id'],
            'sede_id' => $data['sede_id'],
            'booking_date' => $data['booking_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => 'confirmada',
            'created_by_user_token' => $data['user_token'],
        ];

        return $this->bookingModel->insert($bookingData) !== false;
    }
}