<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Gestionar Profesionales</h4>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <button type="button" class="btn btn-primary" id="btnCrearProfesional">
                            <i class="fa fa-plus-circle me-2"></i> Agregar Profesional
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaProfesionales" class="table table-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Celular</th>
                                        <th>Email</th>
                                        <th>Usuario</th>
                                        <th>Especialidades</th>
                                        <th>Estado</th>
                                        <th>Opciones</th>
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
    </div>

    <!-- Offcanvas: Crear/Editar Profesional -->
    <div class="offcanvas offcanvas-end offcanvas-large" tabindex="-1" id="offcanvasProfesional">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-semibold" id="tituloModalProfesional">Crear Profesional</h5>
            <button type="button"
                class="btn-close custom-btn-close border p-1 me-0 d-flex align-items-center justify-content-center rounded-circle"
                data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav nav-tabs mb-3" id="profesionalTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="datos-tab" data-bs-toggle="tab" data-bs-target="#datos">
                        Datos personales
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="especialidades-tab" data-bs-toggle="tab" data-bs-target="#especialidades">
                        Especialidades
                    </button>
                </li>
            </ul>
            <div class="tab-content">
                <!-- Pestaña: Datos personales -->
                <div class="tab-pane fade show active" id="datos">
                    <form id="formProfesional">
                        <input type="hidden" id="user_token" name="user_token">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="full_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Usuario <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="user" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Celular <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control phone" name="phone" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Estado</label>
                                    <select class="form-control" name="is_active">
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Pestaña: Especialidades -->
                <div class="tab-pane fade" id="especialidades">
                    <div class="mb-3">
                        <label class="form-label">Selecciona las especialidades del profesional</label>
                        <div id="listaEspecialidadesProfesional" class="row g-2">
                            <!-- Se llena con AJAX -->
                        </div>
                        <div class="form-text">Marca todas las áreas en las que está capacitado.</div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-end mt-4">
                <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarProfesional">Guardar</button>
            </div>
        </div>
    </div>

    <!-- Modal Eliminar -->
    <div class="modal fade" id="modalEliminarProfesional" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm rounded-0">
            <div class="modal-content rounded-0">
                <div class="modal-body p-4 text-center position-relative">
                    <div class="mb-3 position-relative z-1">
                        <span class="avatar avatar-xl badge-soft-danger border-0 text-danger rounded-circle">
                            <i class="ti ti-trash fs-24"></i>
                        </span>
                    </div>
                    <h5 class="mb-1">¿Eliminar profesional?</h5>
                    <p class="mb-3">Esta acción desactivará al profesional. ¿Estás seguro?</p>
                    <input type="hidden" id="eliminar_user_token">
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-light me-2 w-100" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-danger w-100" id="btnConfirmarEliminar">Sí, eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>