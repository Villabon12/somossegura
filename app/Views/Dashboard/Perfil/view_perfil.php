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
                                    class="d-block p-2 fw-medium active">Perfil</a>
                                <a href="<?= base_url('dashboard/perfil/seguridad') ?>"
                                    class="d-block p-2 fw-medium">Seguridad</a>
                            </div>
                        </div>
                    </div> <!-- end card body -->
                </div> <!-- end card -->

            </div> <!-- end col -->

            <div class="col-xl-9 col-lg-12">

                <div class="card mb-0">
                    <div class="card-body">
                        <div class="border-bottom mb-3 pb-3">
                            <h5 class="mb-0 fs-17">Perfil</h5>
                        </div>
                        <form action="#" id="formPerfil">
                            <div class="mb-3">
                                <h6 class="mb-1">Información</h6>
                                <p class="mb-0">Provee información</p>
                            </div>
                            <div class="mb-3">
                                <div class="profile-upload d-flex align-items-center">
                                    <div
                                        class="profile-upload-img avatar avatar-xxl border border-dashed rounded position-relative flex-shrink-0">
                                        <span><i class="ti ti-photo"></i></span>
                                        <img id="ImgPreview"
                                            src="<?= base_url($user[0]->photo_perfil ? $user[0]->photo_perfil : 'assets/dashboard/img/profiles/avatar-02.jpg') ?>"
                                            alt="img" class="preview1">
                                        <a href="javascript:void(0);" id="removeImage1" class="profile-remove">
                                            <i class="ti ti-x"></i>
                                        </a>
                                    </div>
                                    <div class="profile-upload-content ms-3">
                                        <label
                                            class="d-inline-flex align-items-center position-relative btn btn-primary btn-sm mb-2">
                                            <i class="ti ti-file-broken me-1"></i>Subir archivos
                                            <input type="file" id="imag" name="photo_perfil"
                                                class="input-img position-absolute w-100 h-100 opacity-0 top-0 end-0">
                                        </label>
                                        <p class="mb-0">JPG, GIF or PNG. Max size of 1MB</p>
                                    </div>
                                </div>
                            </div>
                            <div class="border-bottom mb-3">

                                <!-- start row -->
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Nombre completo <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="full_name" value="<?= esc($user[0]->full_name) ?>"
                                                class="form-control">
                                        </div>
                                    </div> <!-- end col -->

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Usuario <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="user" value="<?= esc($user[0]->user) ?>"
                                                class="form-control">
                                        </div>
                                    </div> <!-- end col -->

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Celular <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="phone" value="<?= esc($user[0]->phone) ?>"
                                                class="form-control">
                                        </div>
                                    </div> <!-- end col -->

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Correo electrónico <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="email" value="<?= esc($user[0]->email) ?>"
                                                class="form-control">
                                        </div>
                                    </div> <!-- end col -->
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Fecha cumpleaños <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" name="fecha_nacimiento" value="<?= esc($user[0]->fecha_nacimiento) ?>"
                                                class="form-control">
                                        </div>
                                    </div> <!-- end col -->

                                </div>
                                <!-- end row -->

                            </div>

                            <div class="d-flex align-items-center justify-content-end flex-wrap gap-2">
                                <button type="submit" class="btn btn-sm btn-primary">Guardar cambios</button>
                            </div>
                        </form>
                    </div> <!-- end card body -->
                </div> <!-- end card -->

            </div> <!-- end col -->

        </div>
        <!-- end row -->

    </div>
    <!-- End Content -->
