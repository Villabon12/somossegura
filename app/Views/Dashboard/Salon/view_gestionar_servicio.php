<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="mb-4">
            <h4 class="mb-1">Gestionar Servicios</h4>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <button type="button" class="btn btn-primary" id="btnCrearServicio">
                            <i class="fa fa-plus-circle me-2"></i> Agregar Servicio
                        </button>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaServicios" class="table table-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Precio</th>
                                        <th>Minutos</th>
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

    <!-- Modal Crear/Editar Servicio -->
    <div class="offcanvas offcanvas-end offcanvas-large" tabindex="-1" id="offcanvasServicio">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-semibold" id="tituloModalServicio">Crear Servicio</h5>
            <button type="button"
                class="btn-close custom-btn-close border p-1 me-0 d-flex align-items-center justify-content-center rounded-circle"
                data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <form id="formServicio">
                <input type="hidden" id="service_id" name="service_id">

                <!-- Basic Info -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Nombre servicio <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Descripción <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" required></textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Precio <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="base_price" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Duración (minutos) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="duration_minutes" required>
                        </div>
                    </div>

                    <!-- Especialidades (¡nuevo!) -->
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Especialidades requeridas <span
                                    class="text-danger">*</span></label>
                            <div id="listaEspecialidades" class="row g-2">
                                <!-- Se llena con AJAX -->
                            </div>
                            <div class="form-text">Selecciona al menos una especialidad.</div>
                        </div>
                    </div>

                    <input type="hidden" name="sede_id" value="1">
                </div>

                <div class="d-flex align-items-center justify-content-end mt-4">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Eliminar Servicio -->
    <div class="modal fade" id="modalEliminarServicio" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm rounded-0">
            <div class="modal-content rounded-0">
                <div class="modal-body p-4 text-center position-relative">
                    <div class="mb-3 position-relative z-1">
                        <span class="avatar avatar-xl badge-soft-danger border-0 text-danger rounded-circle">
                            <i class="ti ti-trash fs-24"></i>
                        </span>
                    </div>
                    <h5 class="mb-1">¿Eliminar servicio?</h5>
                    <p class="mb-3">Esta acción desactivará al servicio. ¿Estás seguro?</p>
                    <input type="hidden" id="eliminar_servicio_id">

                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-light me-2 w-100" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-danger w-100" id="btnConfirmarEliminar">Sí,
                            eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>