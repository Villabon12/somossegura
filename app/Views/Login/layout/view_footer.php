<!-- End Wrapper -->

<!-- jQuery -->
<script src="<?= base_url('assets/dashboard/js/jquery-3.7.1.min.js') ?>"></script>

<!-- Bootstrap Core JS -->
<script src="<?= base_url('assets/dashboard/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Main JS -->
<script src="<?= base_url('assets/dashboard/js/script.js') ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!--! END: Theme Customizer !-->

<script>
    if (document.body.dataset.page === 'asignar') {
        $(document).ready(function () {
            $('#formAsignar').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const button = form.find('button[type="submit"]');
                const originalText = button.html();

                // Deshabilitar botón
                button.html('<span class="spinner-border spinner-border-sm"></span> Asignando...').prop('disabled', true);

                $.ajax({
                    url: '<?= base_url('asignar-password') ?>',
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Listo!',
                                text: res.message,
                                confirmButtonText: 'Iniciar sesión',
                                confirmButtonColor: '#007bff'
                            }).then(() => {
                                window.location.href = res.redirect || '<?= base_url('login') ?>';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message || 'No se pudo asignar la contraseña.',
                                confirmButtonText: 'Intentar de nuevo'
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de conexión',
                            text: 'No se pudo conectar al servidor.',
                            confirmButtonText: 'Cerrar'
                        });
                    },
                    complete: function () {
                        button.html(originalText).prop('disabled', false);
                    }
                });
            });

            // === Funciones reutilizables (igual que en registro) ===

            function generatePassword(length = 12) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+-=';
                let result = '';
                for (let i = 0; i < length; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return result;
            }

            function checkPasswordStrength(password) {
                const bars = document.querySelectorAll('.progress-bar div');
                let strength = 0;
                if (password.length >= 6) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                const colors = ['#ccc', '#d32f2f', '#f57c00', '#388e3c'];
                const color = strength < 2 ? colors[1] : strength < 4 ? colors[2] : colors[3];

                bars.forEach((bar, index) => {
                    bar.style.backgroundColor = index < strength ? color : '#eee';
                    bar.style.height = '5px';
                    bar.style.borderRadius = '2px';
                });
            }

            // Actualizar barra al escribir
            const newPasswordInput = document.getElementById('newPassword');
            if (newPasswordInput) {
                newPasswordInput.addEventListener('input', function () {
                    checkPasswordStrength(this.value);
                });
            }

            // Generar contraseña (mismo comportamiento que en registro)
            document.addEventListener('click', function (e) {
                if (e.target.closest('.gen-pass')) {
                    const passInput = document.getElementById('newPassword');
                    const confirmInput = document.getElementById('confirmPassword');

                    if (!passInput || !confirmInput) return;

                    const newPassword = generatePassword();

                    passInput.type = 'text';
                    passInput.value = newPassword;
                    confirmInput.value = newPassword;

                    checkPasswordStrength(newPassword);

                    Swal.fire({
                        icon: 'info',
                        title: '🔐 Contraseña generada',
                        text: 'La contraseña se ha copiado a ambos campos.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2500,
                        background: '#fff',
                        iconColor: '#007bff'
                    });

                    setTimeout(() => {
                        if (passInput.value === newPassword) {
                            passInput.type = 'password';
                        }
                    }, 2500);
                }
            });
        });
    }
    
    if (document.body.dataset.page === 'registro') {
        $(document).ready(function () {
            $('#registerForm').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const button = form.find('button[type="submit"]');
                const originalText = button.html();

                // Deshabilitar botón
                button.html('<span class="spinner-border spinner-border-sm"></span> Registrando...').prop('disabled', true);

                $.ajax({
                    url: '<?= base_url('registrarUsuario') ?>',
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Éxito!',
                                text: res.message,
                                confirmButtonText: 'Iniciar sesión',
                                confirmButtonColor: '#007bff'
                            }).then(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            });
                        } else {
                            if (res.errors) {
                                const errors = Object.values(res.errors).join('\n');
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Corrige los errores',
                                    text: 'Por favor revisa los campos.',
                                    footer: `<pre style="text-align: left; margin: 10px 0;">${errors}</pre>`,
                                    confirmButtonText: 'Entendido'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: res.message,
                                    confirmButtonText: 'Intentar de nuevo'
                                });
                            }
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de conexión',
                            text: 'No se pudo conectar al servidor.',
                            confirmButtonText: 'Cerrar'
                        });
                    },
                    complete: function () {
                        button.html(originalText).prop('disabled', false);
                    }
                });
            });
        });

        // Función para generar contraseña segura
        function generatePassword(length = 12) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+-=';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result;
        }

        // Función para evaluar fortaleza
        function checkPasswordStrength(password) {
            const bars = document.querySelectorAll('.progress-bar div');
            let strength = 0;
            if (password.length >= 6) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            const colors = ['#ccc', '#d32f2f', '#f57c00', '#388e3c'];
            const color = strength < 2 ? colors[1] : strength < 4 ? colors[2] : colors[3];

            bars.forEach((bar, index) => {
                bar.style.backgroundColor = index < strength ? color : '#eee';
                bar.style.height = '5px';
                bar.style.borderRadius = '2px';
            });
        }

        document.getElementById('healthConsentCheck').addEventListener('change', function () {
            const registerBtn = document.getElementById('registerBtn');
            registerBtn.disabled = !this.checked;
        });

        // Manejar clic en "Generar contraseña"
        document.addEventListener('click', function (e) {
            // Detectar clic en cualquier elemento con clase .gen-pass
            if (e.target.closest('.gen-pass')) {
                const passInput = document.getElementById('newPassword');
                const confirmInput = document.getElementById('confirmPassword');

                if (!passInput || !confirmInput) return;

                const newPassword = generatePassword();

                // Mostrar temporalmente para permitir copiar
                passInput.type = 'text';
                passInput.value = newPassword;
                confirmInput.value = newPassword;

                // Actualizar barra de fortaleza
                checkPasswordStrength(newPassword);

                // Feedback visual
                Swal.fire({
                    icon: 'info',
                    title: '🔐 Contraseña generada',
                    text: 'La contraseña se ha copiado a ambos campos.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2500,
                    background: '#fff',
                    iconColor: '#007bff'
                });

                // Volver a ocultar después de 2.5 segundos (seguridad)
                setTimeout(() => {
                    if (passInput.value === newPassword) {
                        passInput.type = 'password';
                    }
                }, 2500);
            }
        });
    }

    if (document.body.dataset.page === 'login') {
        $('#loginForm').on('submit', function (e) {
            e.preventDefault();

            const form = $(this);
            const button = $('#loginBtn');
            const originalText = button.html();

            // Mostrar SweetAlert de carga
            Swal.fire({
                title: 'Iniciando sesión...',
                text: 'Verificando credenciales',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '<?= base_url("validaAcceso") ?>',
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function (res) {
                    if (res.status === true) {
                        if (res.token) {
                            localStorage.setItem('auth_token', res.token);
                        }
                        Swal.fire({
                            icon: 'success',
                            title: '¡Bienvenido!',
                            text: res.message || 'Inicio de sesión exitoso.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = res.redirect || '<?= base_url("dashboard") ?>';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: res.message || 'Usuario o contraseña inválidos.',
                            confirmButtonText: 'Intentar de nuevo'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'No se pudo conectar al servidor.',
                        confirmButtonText: 'Reintentar'
                    });
                }
            });
        });

    }

    // Manejo de "mostrar/ocultar" para el PRIMER formulario
    const showPassBtnV2 = document.querySelector('#registerForm .show-pass');
    if (showPassBtnV2) {
        showPassBtnV2.addEventListener('click', function () {
            const passwordInput = document.getElementById('newPassword');
            const icon = this.querySelector('i');

            if (!passwordInput || !icon) return;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('ti-eye-off');
                icon.classList.add('ti-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('ti-eye');
                icon.classList.add('ti-eye-off');
            }
        });
    }

</script>
</body>


</html>