<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content">

        <!-- Page Header -->
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
            <div>
                <h4 class="mb-1">Perfil</h4>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="row">

            <div class="col-xl-3 col-lg-12 theiaStickySidebar">

                <div class="card mb-3 mb-xl-0">
                    <div class="card-body">
                        <div class="settings-sidebar">
                            <h5 class="mb-3 fs-17">Configuración General</h5>
                            <div class="list-group list-group-flush settings-sidebar">
                                <a href="<?= base_url('dashboard/perfil') ?>"
                                    class="d-block p-2 fw-medium">Perfil</a>
                                <a href="<?= base_url('dashboard/perfil/seguridad') ?>"
                                    class="d-block p-2 fw-medium active">Seguridad</a>
                            </div>
                        </div>
                    </div> <!-- end card body -->
                </div> <!-- end card -->

            </div> <!-- end col -->

            <div class="col-xl-9 col-lg-12">

                <div class="card mb-0">
                    <div class="card-body pb-0">
                        <div class="border-bottom mb-3 pb-3">
                            <h5 class="mb-0 fs-17">Seguridad</h5>
                        </div>

                        <!-- start row -->
                        <div class="row">

                            <div class="col-lg-4 col-md-6 d-flex">
                                <div class="card border shadow-none flex-fill mb-3">
                                    <div class="card-body d-flex justify-content-between flex-column">
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <h6 class="fs-14 fw-semibold mb-0">Contraseña</h6>
                                            </div>
                                            <!-- <p class="fs-13 mb-0">Last Changed 03 Jan 2025, 09:00 AM</p> -->
                                        </div>
                                        <div>
                                            <a href="javascript:void(0)" class="btn btn-xs btn-light"
                                                data-bs-toggle="modal" data-bs-target="#change_password">
                                                Cambiar contraseña
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                            <!-- end row -->
                        </div>
                    </div> <!-- end card body -->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row -->

    </div>
    <!-- End Content -->
    <!-- Change Password -->
    <div class="modal fade" id="change_password" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cambiar contraseña</h5>
                    <button
                        class="btn-close custom-btn-close border p-1 me-0 d-flex align-items-center justify-content-center rounded-circle"
                        data-bs-dismiss="modal" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form id="formCambioContrasena">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Contraseña Anterior <span class="text-danger">*</span></label>
                            <input type="password" name="contrasena_actual" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nueva Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="contrasena_nueva" class="form-control">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Confirmar Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="contrasena_confirmar" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex align-items-center">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Change Password -->