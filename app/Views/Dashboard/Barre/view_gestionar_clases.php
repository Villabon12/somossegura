<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="mb-4">
            <h4 class="mb-1">Gestionar Clases</h4>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <button type="button" class="btn btn-primary" id="btnCrearClases">
                            <i class="fa fa-plus-circle me-2"></i> Agregar Clases
                        </button>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaClases" class="table table-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Clase</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Cupos</th>
                                        <th>Opciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se llena con AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div><!-- end card body -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div>
        <!-- end row -->

    </div>
    <!-- End Content -->

    <!-- Modal Crear/Editar Clase -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasClase">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-semibold" id="tituloModal">Crear Clase</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form id="formClase">
                <input type="hidden" id="schedule_id" name="schedule_id">

                <div class="mb-3">
                    <label class="form-label">Nombre de la clase <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="class_name" required>
                </div>

                <!-- Switch para clase privada -->
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_private" name="is_private" value="1">
                        <label class="form-check-label" for="is_private">
                            <strong>Clase Privada</strong>
                        </label>
                    </div>
                    <small class="text-muted">Si activas esto, la clase será visible solo para el cliente seleccionado y
                        tendrá un precio asociado.</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Fecha <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="class_date" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Capacidad <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="capacity" min="1" value="14" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Hora inicio <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" name="start_time" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Hora fin <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" name="end_time" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instructor <span class="text-danger">*</span></label>
                    <select class="form-select" name="instructor_id" required>
                        <option value="">Cargando...</option>
                    </select>
                </div>

                <!-- Sección para clases privadas (oculta por defecto) -->
                <div class="mb-3 privada-section" style="display: none;">
                    <label class="form-label">Cliente asignado <span class="text-danger">*</span></label>
                    <select class="form-select" name="assigned_client_token" id="assigned_client_token"
                        placeholder="Buscar cliente...">
                        <option value="">Seleccionar cliente...</option>
                    </select>
                    <small class="text-muted">Este cliente será el único que podrá ver y reservar esta clase.</small>
                </div>

                <div class="mb-3 privada-section" style="display: none;">
                    <label class="form-label">Precio ($) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="price" min="0" step="0.01" placeholder="Ej: 50.000">
                    <small class="text-muted">El precio se registrará como una venta pendiente.</small>
                </div>

                <div class="mb-3 privada-section" style="display: none;">
                    <label class="form-label">Caja registradora <span class="text-danger">*</span></label>
                    <select class="form-select" name="register_id" required>
                        <option value="">Seleccionar caja...</option>
                        <!-- Se llenará dinámicamente -->
                    </select>
                    <small class="text-muted">Selecciona la caja donde se registró el pago.</small>
                </div>

                <div class="mb-3 privada-section" style="display: none;">
                    <label class="form-label">Método de pago <span class="text-danger">*</span></label>
                    <select class="form-select" name="payment_method_id" required>
                        <option value="">Seleccionar método...</option>
                        <option value="1">Efectivo</option>
                        <option value="2">Bancolombia Barre</option>
                        <option value="4">Datafono</option>
                        <option value="5">Cortesia</option>
                        <option value="6">Tarjeta Regalo</option>
                    </select>
                    <small class="text-muted">Selecciona cómo se pagó la clase privada.</small>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>