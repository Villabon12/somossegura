<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4 text-center">
            <h4 class="mb-1">Agenda tu Cita</h4>
            <p class="text-muted">Elige un servicio y reserva tu horario</p>
        </div>

        <!-- Selección de servicio -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">1. Selecciona un servicio</h5>
            </div>
            <div class="card-body">
                <div id="contenedorServiciosCliente" class="row g-3">
                    <!-- Se llena con AJAX -->
                </div>
            </div>
        </div>

        <!-- Selección de profesional y fecha -->
        <div id="panelAgendamiento" style="display:none;">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">2. Elige profesional y fecha</h5>
                </div>
                <div class="card-body">
                    <form id="formAgendarCliente">
                        <input type="hidden" id="clienteServiceId" name="service_id">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Profesional</label>
                                    <select class="form-select" id="clienteStaffId" name="staff_id" required>
                                        <option value="">Selecciona un servicio primero</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Fecha</label>
                                    <input type="date" class="form-control" id="clienteFecha" name="booking_date" 
                                           min="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hora disponible</label>
                            <select class="form-select" id="clienteHora" name="start_time" required>
                                <option value="">Selecciona fecha y profesional</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notas (opcional)</label>
                            <textarea class="form-control" name="notes" rows="2" 
                                      placeholder="Ej: Prefiero sin amoníaco, soy alérgico..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Agendar Cita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

