<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Agendar Cita</h4>
            <p class="text-muted">Busca un cliente y agenda su servicio</p>
        </div>

        <!-- Buscador de cliente -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-8">
                        <input type="text" id="buscadorCliente" class="form-control"
                            placeholder="Ingresa teléfono o nombre...">
                    </div>
                    <div class="col-md-4">
                        <button id="btnBuscarCliente" class="btn btn-primary w-100">Buscar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de cliente -->
        <div id="panelCliente" style="display:none;" class="mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 id="nombreCliente"></h5>
                    <div id="accionesCliente"></div>
                </div>
            </div>
        </div>

        <!-- Lista de servicios disponibles -->
        <div id="contenedorServicios" class="row g-3" style="display:none;">
            <!-- Se llena con AJAX: servicios + profesionales disponibles -->
        </div>
    </div>
</div>


<!-- Offcanvas para agendar cita (se abre al seleccionar servicio) -->
<div class="offcanvas offcanvas-end offcanvas-large" tabindex="-1" id="offcanvasAgendarCita">
    <div class="offcanvas-header border-bottom">
        <h5 class="fw-semibold" id="tituloOffcanvas">Agendar Servicio</h5>
        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form id="formAgendarCita">
            <input type="hidden" id="offcanvasServiceId" name="service_id">

            <div class="mb-3">
                <label class="form-label">Profesional <span class="text-danger">*</span></label>
                <select class="form-select" id="offcanvasStaffId" name="staff_id" required>
                    <option value="">Cargando...</option>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Fecha <span class="text-danger">*</span></label>
                        <input type="date" id="offcanvasFecha" class="form-control" name="booking_date" min="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Hora <span class="text-danger">*</span></label>
                        <select class="form-select" id="offcanvasHora" name="start_time" required>
                            <option value="">Selecciona fecha y profesional</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Notas (opcional)</label>
                <textarea class="form-control" name="notes" rows="2"></textarea>
            </div>

            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar Cita</button>
            </div>
        </form>
    </div>
</div>
