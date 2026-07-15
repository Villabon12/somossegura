<body class="account-page" data-page="registro">

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <div class="overflow-hidden p-3 acc-vh">

            <!-- start row -->
            <div class="row vh-100 w-100 g-0">

                <div class="col-lg-6 vh-100  overflow-y-auto overflow-x-hidden">

                    <!-- start row -->
                    <div class="row">

                        <div class="col-md-10 mx-auto">
                            <form id="registerForm" method="POST"
                                class=" vh-100 d-flex justify-content-between flex-column p-4 pb-0">
                                <div class="text-center mb-3 auth-logo">
                                    <img src="<?= base_url('assets/favicon/web-app-manifest-192x192.png') ?>"
                                        class="img-fluid" alt="Logo">
                                </div>
                                <div>
                                    <div class="mb-3">
                                        <h3 class="mb-2">Registro</h3>
                                        <p class="mb-0">Crea una cuenta para usar en el sistema</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nombre</label>
                                        <div class="input-group input-group-flat">
                                            <input type="text" class="form-control" name="nombre" required>
                                            <span class="input-group-text">
                                                <i class="ti ti-user"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <div class="input-group input-group-flat">
                                            <input type="email" class="form-control" name="email" required>
                                            <span class="input-group-text">
                                                <i class="ti ti-mail"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Celular</label>
                                        <div class="input-group input-group-flat">
                                            <input type="text" class="form-control" name="celular" required>
                                            <span class="input-group-text">
                                                <i class="ti ti-phone"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Fecha Nacimiento</label>
                                        <div class="input-group input-group-flat">
                                            <input type="date" class="form-control" name="fecha_nacimiento" required>
                                            <span class="input-group-text">
                                                <i class="ti ti-phone"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Usuario</label>
                                        <div class="input-group input-group-flat">
                                            <input type="text" class="form-control" name="usuario" required>
                                            <span class="input-group-text">
                                                <i class="ti ti-user"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3 generate-pass">
                                        <label class="form-label">Contraseña</label>
                                        <div class="input-group input-group-flat pass-group">
                                            <input type="password" class="form-control pass-input password"
                                                name="contrasena" id="newPassword" required>
                                            <span class="input-group-text c-pointer gen-pass"
                                                title="Generar contraseña">
                                                <i class="ti ti-refresh"></i>
                                            </span>
                                        </div>
                                        <div class="progress-bar mt-2">
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Confirmar Contraseña</label>
                                        <div class="input-group input-group-flat pass-group">
                                            <input type="password" class="form-control pass-input"
                                                name="confirmar_contrasena" id="confirmPassword" required>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="form-check form-check-md d-flex align-items-center">
                                            <input class="form-check-input mt-0" type="checkbox" name="health_consent" id="healthConsentCheck" checked="">
                                            <label class="form-check-label ms-1" for="checkebox-md">Estoy de acuerdo con
                                                los <a href="<?=base_url('legal')?>"
                                                    class="text-primary link-hover">Términos y condiciones</a>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" id="registerBtn" class="btn btn-primary w-100">Registrar</button>
                                    </div>
                                    <div class="mb-3">
                                        <p class="mb-0">¿Ya tienes una cuenta?<a href="<?= base_url('login') ?>"
                                                class="link-indigo fw-bold link-hover"> Ingresar ahora</a></p>
                                    </div>
                                </div>
                                <div class="text-center pb-4">
                                    <p class="text-dark mb-0">Copyright &copy;
                                        <script>document.write(new Date().getFullYear())</script> - CasaMume
                                    </p>
                                </div>
                            </form>
                        </div> <!-- end col -->

                    </div>
                    <!-- end row -->

                </div> <!-- end col -->

                <div class="col-lg-6 account-bg-02"></div> <!-- end col -->

            </div>
            <!-- end row -->

        </div>

    </div>