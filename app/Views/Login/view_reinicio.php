<body class="account-page" data-page="asignar">

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <div class="overflow-hidden p-3 acc-vh">

            <!-- start row -->
            <div class="row vh-100 w-100 g-0">

                <div class="col-lg-6 vh-100  overflow-y-auto overflow-x-hidden">

                    <!-- start row -->
                    <div class="row">

                        <div class="col-md-10 mx-auto">
                            <form id="formAsignar" class=" vh-100 d-flex justify-content-between flex-column p-4 pb-0">
                                <input type="hidden" name="token" value="<?= esc($token) ?>">
                                <div class="text-center mb-4 auth-logo">
                                    <img src="<?= base_url('assets/favicon/web-app-manifest-192x192.png') ?>"
                                        class="img-fluid" alt="Logo">
                                </div>
                                <div>
                                    <div class="mb-3">
                                        <h3 class="mb-2">Asigna una contraseña para tu perfil</h3>
                                        <p class="mb-0">Coloca el código de seguridad que llegó a tu correo y asigna una
                                            contraseña a tu cuenta</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Código de seguridad</label>
                                        <div class="input-group input-group-flat pass-group">
                                            <input type="text" name="codigo_seguridad" class="form-control pass-input">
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
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Asignar Contraseña</button>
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

                </div>

                <div class="col-lg-6 account-bg-04"></div> <!-- end col -->

                <!-- end row -->

            </div>
            <!-- end row -->

        </div>

    </div>
    <!-- End Wrapper -->