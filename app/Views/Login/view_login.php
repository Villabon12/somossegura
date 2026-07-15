<body class="account-page bg-white" data-page="login">

    <!-- Begin Wrapper -->
    <div class="main-wrapper">

        <div class="overflow-hidden p-3 acc-vh">

            <!-- start row -->
            <div class="row vh-100 w-100 g-0">

                <div class="col-lg-6 vh-100 overflow-y-auto overflow-x-hidden">

                    <!-- start row -->
                    <div class="row">

                        <div class="col-md-10 mx-auto">
                            <form id="loginForm"
                                class=" vh-100 d-flex justify-content-between flex-column p-4 pb-0">
                                <div class="text-center mb-4 auth-logo">
                                    <img src="<?= base_url('assets/favicon/web-app-manifest-192x192.png') ?>"
                                        class="img-fluid" alt="Logo">
                                </div>
                                <div>
                                    <div class="mb-3">
                                        <h3 class="mb-2">Iniciar sesión</h3>
                                        <p class="mb-0">Ingresa a tu cuenta</p>
                                        <p class="fs-12 fw-medium text-muted">Recuerda que puedes iniciar con tu correo o
                                    usuario, si olvidas la contraseña comunicate con el administrador.</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email o Usuario</label>
                                        <div class="input-group input-group-flat">
                                            <input type="text" class="form-control" name="usuario">
                                            <span class="input-group-text">
                                                <i class="ti ti-mail"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Contraseña</label>
                                        <div class="input-group input-group-flat pass-group">
                                            <input type="password" class="form-control pass-input" name="contrasena" required>
                                            <span class="input-group-text toggle-password ">
                                                <i class="ti ti-eye-off"></i>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Iniciar</button>
                                    </div>
                                    <div class="mb-3">
                                        <p class="mb-0">¿Nuevo en la plataforma?<a href="<?= base_url('registro') ?>"
                                                class="link-indigo fw-bold link-hover"> Registrarme</a></p>
                                    </div>
                                    
                                </div>
                                <div class="text-center pb-4">
                                    <p class="text-dark mb-0">Copyright &copy;
                                        <script>document.write(new Date().getFullYear())</script>
                                        - CasaMume
                                    </p>
                                </div>
                            </form>
                        </div> <!-- end col -->

                    </div>
                    <!-- end row -->

                </div>

                <div class="col-lg-6 account-bg-01"></div> <!-- end col -->

            </div>
            <!-- end row -->

        </div>

    </div>
  