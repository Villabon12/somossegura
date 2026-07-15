<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Mis Citas</h4>
            <p class="text-muted" id="subtituloCitas">Tus próximas citas programadas</p>
        </div>

        <!-- Filtros (solo para profesional) -->
        <div id="filtrosProfesional" class="card mb-3" style="display:none;">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="date" id="filtroFecha" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3">
                        <select id="filtroEstado" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="confirmada">Confirmada</option>
                            <option value="completada">Completada</option>
                            <option value="cancelada">Cancelada</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button id="btnFiltrar" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de citas -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaCitas" class="table table-nowrap datatable">
                        <thead>
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Servicio</th>
                                <th>Profesional</th>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Se llena con AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Detalle de cita -->
<div class="modal fade" id="modalDetalleCita" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de la Cita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalleCitaContenido">
                <!-- Se llena con AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-danger" id="btnCancelarCita" style="display:none;">Cancelar
                    Cita</button>
            </div>
        </div>
    </div>
</div>
