<!-- Start Footer -->
<footer class="footer d-block d-md-flex justify-content-between text-md-start text-center">
    <p class="mb-md-0 mb-1">Copyright &copy;
        <script>document.write(new Date().getFullYear())</script> <a href="javascript:void(0);"
            class="link-primary text-decoration-underline">CasaMume</a>
    </p>
    <div class="d-flex align-items-center gap-2 footer-links justify-content-center justify-content-md-end">
        <a href="javascript:void(0);">About</a>
        <a href="javascript:void(0);">Terms</a>
        <a href="javascript:void(0);">Contact Us</a>
    </div>
</footer>
<!-- End Footer -->

</div>

<!-- ========================
            End Page Content
        ========================= -->

</div>
<!-- End Wrapper -->


<!-- jQuery -->
<script src="<?= base_url('assets/dashboard/js/jquery-3.7.1.min.js') ?>"></script>

<!-- Bootstrap Core JS -->
<script src="<?= base_url('assets/dashboard/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Simplebar JS -->
<script src="<?= base_url('assets/dashboard/plugins/simplebar/simplebar.min.js') ?>"></script>

<!-- Datatable JS -->
<script src="<?= base_url('assets/dashboard/plugins/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/dashboard/plugins/datatables/js/dataTables.bootstrap5.min.js') ?>"></script>

<!-- Daterangepicker JS -->
<script src="<?= base_url('assets/dashboard/js/moment.min.js') ?>"></script>
<script src="<?= base_url('assets/dashboard/plugins/daterangepicker/daterangepicker.js') ?>"></script>

<!-- Apexchart JS -->
<script src="<?= base_url('assets/dashboard/plugins/apexchart/apexcharts.min.js') ?>"></script>
<script src="<?= base_url('assets/dashboard/plugins/apexchart/chart-data.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Custom Json Js -->
<script src="<?= base_url('assets/dashboard/json/deals-project.js') ?>"></script>

<!-- Perfil -->
<script src="<?= base_url('assets/dashboard/plugins/select2/js/select2.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Profile Upload JS -->
<script src="<?= base_url('assets/dashboard/js/profile-upload.js') ?>"></script>
<!-- Main JS -->
<script src="<?= base_url('assets/dashboard/js/script.js') ?>"></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>


<script>
    $(document).ready(function () {
        if (document.body.dataset.page === 'perfil') {

            let uploadedImagePath = '<?= esc($user[0]->photo_perfil ?? '') ?>';

            // Subir imagen
            $('#imag').on('change', function (e) {
                const file = e.target.files[0];
                if (!file) return;

                const formData = new FormData();
                formData.append('file', file);

                $.ajax({
                    url: '<?= base_url('dashboard/upload_images') ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    beforeSend: function () {
                        Swal.fire({ title: 'Subiendo...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    },
                    success: function (res) {
                        if (res.error) {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo subir la imagen',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        } else {
                            uploadedImagePath = res.nombreArchivo;
                            $('#ImgPreview').attr('src', '<?= base_url() ?>/' + uploadedImagePath);
                            Swal.close();
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });

            // Eliminar imagen
            $('#removeImage1').on('click', function () {
                uploadedImagePath = '';
                $('#ImgPreview').attr('src', '<?= base_url('assets/dashboard/img/profiles/avatar-02.jpg') ?>');
            });

            // Guardar perfil
            $('#formPerfil').on('submit', function (e) {
                e.preventDefault();

                const formData = $(this).serializeArray();
                // Añadir la ruta de la imagen si existe
                if (uploadedImagePath) {
                    formData.push({ name: 'photo_perfil', value: uploadedImagePath });
                }

                $.ajax({
                    url: '<?= base_url('dashboard/actualizarPerfil') ?>',
                    type: 'POST',
                    data: $.param(formData),
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                        } else {
                            if (res.errors) {
                                let errors = Object.values(res.errors).join('\n');
                                Swal.fire('Errores', errors, 'warning');
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        }

    });

    if (document.body.dataset.page === 'inicio_dashboard') {
        $(document).ready(function () {
            renderDashboard();
        });

        function renderDashboard() {
            const $container = $('#dashboard-content');

            if (hasRole([1, 2, 6])) {
                // Admin: mostrar el dashboard actual de "Deals"
                $container.html(`
                        <style>
                            /* Estilos para el contenedor del calendario */
                            .fc-calendar-container {
                                min-height: 600px;
                                padding: 10px;
                                position: relative;
                            }
                            
                            /* Asegurar que el calendario ocupe todo el espacio */
                            .fc {
                                height: 100% !important;
                            }
                            
                            /* Estilos para eventos - Clases Barre */
                            .event-barre {
                                background-color: #0d6efd !important;
                                border-color: #0d6efd !important;
                                color: #ffffff !important;
                            }
                            
                            .event-barre-full {
                                background-color: #dc3545 !important;
                                border-color: #dc3545 !important;
                                color: #ffffff !important;
                            }
                            
                            /* Estilos para eventos - Reservas Salón */
                            .event-salon-pendiente {
                                background-color: #ffc107 !important;
                                border-color: #ffc107 !important;
                                color: #000000 !important; /* Texto negro para mejor contraste */
                                font-weight: 600 !important;
                            }
                            
                            .event-salon {
                                background-color: #20c997 !important;
                                border-color: #20c997 !important;
                                color: #ffffff !important;
                                font-weight: 600 !important;
                            }
                            
                            .event-salon-cancelado {
                                background-color: #6c757d !important;
                                border-color: #6c757d !important;
                                color: #ffffff !important;
                                text-decoration: line-through !important;
                                opacity: 0.7 !important;
                            }
                            
                            /* Asegurar visibilidad en todas las vistas */
                            .fc .fc-event {
                                opacity: 1 !important;
                                display: block !important;
                            }
                            
                            .fc-daygrid-event {
                                margin: 2px 0 !important;
                                padding: 2px 4px !important;
                            }
                            
                            .fc-timegrid-event {
                                box-shadow: 0 1px 3px rgba(0,0,0,0.1) !important;
                            }
                            
                            /* Responsive */
                            @media (max-width: 768px) {
                                .fc-calendar-container {
                                    min-height: 400px !important;
                                }
                            }
                        </style>
                        <!-- Tabs para los dos calendarios -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <ul class="nav nav-tabs card-header-tabs" id="calendarTabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="barre-tab" data-bs-toggle="tab" data-bs-target="#barre-calendar-tab" type="button" role="tab">
                                                    <i class="bi bi-person-workspace"></i> Clases Barre
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="salon-tab" data-bs-toggle="tab" data-bs-target="#salon-calendar-tab" type="button" role="tab">
                                                    <i class="bi bi-building"></i> Reservas Salón
                                                </button>
                                            </li>
                                            <li class="nav-item ms-auto">
                                                <button class="btn btn-sm btn-primary" id="btnRefreshCalendar">
                                                    <i class="bi bi-arrow-clockwise"></i> Actualizar
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="tab-content" id="calendarTabsContent">
                                            <!-- Calendario Clases Barre -->
                                            <div class="tab-pane fade show active" id="barre-calendar-tab" role="tabpanel">
                                                <div id="calendar-barre" class="fc-calendar-container"></div>
                                            </div>
                                            
                                            <!-- Calendario Reservas Salón -->
                                            <div class="tab-pane fade" id="salon-calendar-tab" role="tabpanel">
                                                <div id="calendar-salon" class="fc-calendar-container"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       <!-- Controles superiores -->
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
                            <h4 class="mb-0">Dashboard Administrativo</h4>
                            <div class="d-flex gap-2">
                                <select id="metrica-selector" class="form-select w-auto">
                                    <option value="ventas">Ventas</option>
                                    <option value="clases">Clases</option>
                                    <option value="clientes">Clientes</option>
                                </select>
                                <select id="rango-selector" class="form-select w-auto">
                                    <option value="dia">Hoy</option>
                                    <option value="mes">Este mes</option>
                                    <option value="anio">Este año</option>
                                </select>
                            </div>
                        </div>

                        <!-- Resumen rápido -->
                        <div class="row mb-4">
                            <div class="col-md-4 d-flex">
                                <div class="card flex-fill text-center">
                                    <div class="card-body">
                                        <h2 id="total-clases-hoy">--</h2>
                                        <p class="text-muted mb-0">Clases hoy</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex">
                                <div class="card flex-fill text-center">
                                    <div class="card-body">
                                        <h2 id="clientes-hoy">--</h2>
                                        <p class="text-muted mb-0">Clientes registrados hoy</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex">
                                <div class="card flex-fill text-center">
                                    <div class="card-body">
                                        <h2 id="ventas-hoy">--</h2>
                                        <p class="text-muted mb-0">Ventas hoy</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gráfico -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Evolución (<span id="grafico-titulo">Hoy</span>)</h6>
                                    </div>
                                    <div class="card-body">
                                        <div style="height: 300px; width: 100%;">
                                            <canvas id="admin-chart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal para ver detalles -->
                        <div class="modal fade" id="modalDetallesEvento" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTituloEvento"></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="modalContenidoEvento">
                                        <!-- Contenido dinámico -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal para ver asistentes -->
                        <div class="modal fade" id="modalAsistentes" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="bi bi-people"></i> Asistentes - 
                                            <span id="modalClaseNombre"></span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small id="modalClaseInfo"></small>
                                            <span class="badge bg-info" id="modalTotalAsistentes"></span>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped" id="tablaAsistentes">
                                                <thead>
                                                    <tr>
                                                        <th>Cliente</th>
                                                        <th>Teléfono</th>
                                                        <th>Email</th>
                                                        <th>Reservado</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tbodyAsistentes">
                                                    <tr><td colspan="6" class="text-center"><div class="spinner-border spinner-border-sm" role="status"></div> Cargando...</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                `);
                initAdminDashboard(); // si tienes funciones de gráficos, las llamas aquí

            } else if (hasRole(3)) {
                // Instructor
                $container.html(`
                    <div class="row" >
                        <div class="col-md-12 d-flex">
                            <div class="card flex-fill">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Mis Próximas Clases (7 días)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-nowrap" id="instructor-clases">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Clase</th>
                                                    <th>Fecha</th>
                                                    <th>Hora</th>
                                                    <th>Capacidad</th>
                                                    <th>Asistentes</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td colspan="6" class="text-center">Cargando...</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div >
                    `);
                loadInstructorClasses();

            } else if (hasRole(12)) {
                // Cliente
                $container.html(`
                    <div class="row" >
                        <!--Tarjeta de Saldo de Clases-- >
                        <div class="col-md-4 d-flex">
                            <div class="card flex-fill text-center">
                                <div class="card-body">
                                    <h2 id="saldo-clases" class="mb-1">--</h2>
                                    <p class="text-muted mb-0">Clases disponibles</p>
                                </div>
                            </div>
                        </div>

                        <!--Tarjeta: Compradas-- >
                        <div class="col-md-4 d-flex">
                            <div class="card flex-fill text-center">
                                <div class="card-body">
                                    <h2 id="clases-compradas" class="mb-1">--</h2>
                                    <p class="text-muted mb-0">Clases compradas</p>
                                </div>
                            </div>
                        </div>

                        <!--Tarjeta: Usadas-- >
                    <div class="col-md-4 d-flex">
                        <div class="card flex-fill text-center">
                            <div class="card-body">
                                <h2 id="clases-usadas" class="mb-1">--</h2>
                                <p class="text-muted mb-0">Clases usadas</p>
                            </div>
                        </div>
                    </div>
                    </div >

                    <div class="row mt-4">
                        <!-- Próximas Reservas -->
                        <div class="col-md-6 d-flex">
                            <div class="card flex-fill">
                                <div class="card-header">
                                    <h6 class="mb-0">Próximas Clases (4 días)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Clase</th>
                                                    <th>Instructor</th>
                                                    <th>Fecha</th>
                                                    <th>Hora</th>
                                                </tr>
                                            </thead>
                                            <tbody id="proximas-clases">
                                                <tr><td colspan="4" class="text-center">Cargando...</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Historial de Redenciones -->
                        <div class="col-md-6 d-flex">
                            <div class="card flex-fill">
                                <div class="card-header">
                                    <h6 class="mb-0">Últimas Clases Tomadas</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Clase</th>
                                                    <th>Fecha</th>
                                                    <th>Hora</th>
                                                </tr>
                                            </thead>
                                            <tbody id="historial-redenciones">
                                                <tr><td colspan="3" class="text-center">Cargando...</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);

                loadClientDashboard();

            } else {
                // Rol no soportado: mostrar mensaje genérico
                $container.html(`< div class="alert alert-info" > No hay dashboard personalizado para tu rol.</div > `);
            }
        }

        function initAdminDashboard() {
            loadResumenHoy();
            renderChart();
            initCalendariosAdmin();

            $('#rango-selector, #metrica-selector').on('change', renderChart);

            // Filtros de calendario
            $('#btn-ver-todos').on('click', function () {
                $(this).addClass('active');
                $('#btn-ver-barre, #btn-ver-salon').removeClass('active');
                if (window.adminCalendar) {
                    window.adminCalendar.setOptions({ taskView: true, scheduleView: true });
                }
            });

            $('#btn-ver-barre').on('click', function () {
                $(this).addClass('active');
                $('#btn-ver-todos, #btn-ver-salon').removeClass('active');
                if (window.adminCalendar) {
                    // Mostrar solo clases de barre
                    const eventos = window.adminCalendar.getScheduleList();
                    window.adminCalendar.clear();
                    eventos.forEach(e => {
                        if (e.category === 'barre') {
                            window.adminCalendar.createSchedules([e]);
                        }
                    });
                }
            });

            $('#btn-ver-salon').on('click', function () {
                $(this).addClass('active');
                $('#btn-ver-todos, #btn-ver-barre').removeClass('active');
                if (window.adminCalendar) {
                    // Mostrar solo reservas de salón
                    const eventos = window.adminCalendar.getScheduleList();
                    window.adminCalendar.clear();
                    eventos.forEach(e => {
                        if (e.category === 'salon') {
                            window.adminCalendar.createSchedules([e]);
                        }
                    });
                }
            });
        }

        function cargarAsistentesClase(classId, className, classDate, classTime) {
            // Actualizar título del modal
            $('#modalClaseNombre').text(className);
            $('#modalClaseInfo').html(`<strong>${classDate}</strong> - ${classTime}`);

            // Mostrar modal de carga
            const modal = new bootstrap.Modal(document.getElementById('modalAsistentes'));
            $('#tbodyAsistentes').html('<tr><td colspan="6" class="text-center"><div class="spinner-border spinner-border-sm" role="status"></div> Cargando...</td></tr>');
            modal.show();

            // Cargar asistentes
            $.ajax({
                url: '<?= base_url("barre/clase/asistentes") ?>',
                method: 'GET',
                data: { schedule_id: classId, class_date: classDate },
                dataType: 'json',
                success: function (res) {
                    if (res.status && res.data) {
                        const tbody = $('#tbodyAsistentes');

                        if (res.data.length === 0) {
                            tbody.html('<tr><td colspan="6" class="text-center">No hay asistentes registrados para esta clase.</td></tr>');
                            $('#modalTotalAsistentes').text('0 asistentes');
                            return;
                        }

                        $('#modalTotalAsistentes').text(`${res.data.length} asistente${res.data.length > 1 ? 's' : ''}`);

                        let rows = '';
                        res.data.forEach(asistente => {
                            const fechaReserva = asistente.booking_date
                                ? new Date(asistente.booking_date).toLocaleDateString('es-ES')
                                : 'N/A';

                            const acciones = `
                                <button class="btn btn-sm btn-danger cancelar-reserva-btn"
                                        data-booking-id="${asistente.booking_id}"
                                        data-client-name="${esc(asistente.client_name)}">
                                    <i class="bi bi-x"></i> Cancelar
                                </button>
                            `;

                            rows += `<tr>
                        <td>
                            <strong>${esc(asistente.client_name)}</strong>
                        </td>
                        <td>${esc(asistente.phone || 'N/A')}</td>
                        <td>${esc(asistente.email || 'N/A')}</td>
                        <td>${fechaReserva}</td>
                    </tr>`;
                        });

                        tbody.html(rows);

                    } else {
                        $('#tbodyAsistentes').html('<tr><td colspan="6" class="text-center text-danger">Error al cargar los asistentes.</td></tr>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error al cargar asistentes:', error);
                    $('#tbodyAsistentes').html('<tr><td colspan="6" class="text-center text-danger">Error de conexión.</td></tr>');
                }
            });
        }

        let adminChart = null;

        function renderChart() {
            const rango = $('#rango-selector').val(); // 'dia', 'mes', 'anio'
            const metrica = $('#metrica-selector').val(); // 'ventas', 'clases', 'clientes'

            let titulo = '';
            if (rango === 'dia') titulo = 'Hoy';
            else if (rango === 'mes') titulo = 'Últimos 30 días';
            else if (rango === 'anio') titulo = 'Este año';
            $('#grafico-titulo').text(titulo);

            $.ajax({
                url: `<?= base_url("admin/metrica") ?>/${metrica}/${rango}`,
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (!res.status) {
                        console.error('Error en métrica:', res.message);
                        return;
                    }

                    const ctx = document.getElementById('admin-chart').getContext('2d');

                    if (adminChart) adminChart.destroy();

                    adminChart = new Chart(ctx, {
                        type: rango === 'dia' ? 'bar' : 'line',
                        data: {
                            labels: res.labels,
                            datasets: [{
                                label: metrica === 'ventas' ? 'Ventas ($)' :
                                    metrica === 'clases' ? 'Clases' : 'Clientes',
                                data: res.data,
                                borderColor: '#435ebe',
                                backgroundColor: rango === 'dia' ? '#435ebe' : 'rgba(67, 94, 190, 0.2)',
                                borderWidth: 2,
                                fill: rango !== 'dia',
                                tension: rango !== 'dia' ? 0.3 : 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, ticks: { precision: 0 } }
                            }
                        }
                    });
                },
                error: function () {
                    console.error('Error al cargar datos del gráfico');
                }
            });
        }

        function loadResumenHoy() {
            const hoy = new Date().toISOString().split('T')[0];

            // Clases hoy
            $.ajax({
                url: '<?= base_url("barre/clase/proximas") ?>',
                method: 'GET',
                data: {
                    draw: 1,
                    start: 0,
                    length: 1,
                    search: { value: hoy }
                },
                dataType: 'json',
                success: function (res) {
                    $('#total-clases-hoy').text(res.recordsFiltered);
                }
            });

            // Clientes hoy
            $.ajax({
                url: '<?= base_url("admin/clientes/hoy") ?>', // ← necesitas crear este endpoint
                method: 'GET',
                success: function (res) {
                    if (res.status) $('#clientes-hoy').text(res.cantidad);
                }
            });

            // Ventas hoy
            $.ajax({
                url: '<?= base_url("caja/reportes/cierreCaja") ?>',
                method: 'POST',
                data: { fecha: hoy },
                dataType: 'json',
                success: function (res) {
                    if (res.status) {
                        const total = res.resumen.reduce((sum, m) => sum + (m.total || 0), 0);
                        $('#ventas-hoy').text('$' + total.toFixed(0));
                    }
                }
            });
        }

        function initCalendariosAdmin() {
            // Variables para controlar si los calendarios ya fueron inicializados
            let barreCalendarInitialized = false;
            let salonCalendarInitialized = false;

            // Escuchar cuando se muestre la pestaña de Barre
            $('#barre-tab').on('shown.bs.tab', function () {
                if (!barreCalendarInitialized) {
                    initCalendarBarre();
                    barreCalendarInitialized = true;
                } else if (window.calendarBarre) {
                    // Si ya está inicializado, forzar updateSize
                    setTimeout(() => {
                        window.calendarBarre.updateSize();
                    }, 100);
                }
            });

            // Escuchar cuando se muestre la pestaña de Salón
            $('#salon-tab').on('shown.bs.tab', function () {
                if (!salonCalendarInitialized) {
                    initCalendarSalon();
                    salonCalendarInitialized = true;
                } else if (window.calendarSalon) {
                    // Si ya está inicializado, forzar updateSize
                    setTimeout(() => {
                        window.calendarSalon.updateSize();
                    }, 100);
                }
            });

            // Inicializar el calendario activo al inicio (Barre está activo por defecto)
            initCalendarBarre();
            barreCalendarInitialized = true;
        }

        function initCalendarBarre() {
            const calendarBarreEl = document.getElementById('calendar-barre');
            if (calendarBarreEl) {
                const calendarBarre = new FullCalendar.Calendar(calendarBarreEl, {
                    initialView: 'dayGridMonth',
                    slotMinTime: "08:00:00",
                    slotMaxTime: "23:59:59",
                    weekends: true,
                    locale: 'es',
                    height: 'auto',
                    expandRows: true,
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: {
                        url: '<?= base_url("barre/clase/calendarioAdmin") ?>',
                        method: 'GET',
                        failure: function () {
                            console.error('Error al cargar clases de barre');
                        }
                    },
                    eventDidMount: function (info) {
                        const props = info.event.extendedProps;
                        const cupo = `${props.asistentes_count || 0}/${props.capacity || 10}`;
                        const tooltipHtml = `
                    <strong>${info.event.title}</strong><br>
                    Instructor: ${props.instructor || 'N/A'}<br>
                    Capacidad: ${cupo}
                `;

                        $(info.el).attr('data-bs-toggle', 'tooltip')
                            .attr('data-bs-placement', 'top')
                            .attr('data-bs-html', 'true')
                            .attr('title', tooltipHtml)
                            .tooltip();
                    },
                    eventClick: function (info) {
                        mostrarDetallesBarre(info.event);
                    }
                });

                calendarBarre.render();
                window.calendarBarre = calendarBarre;
            }
        }

        function initCalendarSalon() {
            const calendarSalonEl = document.getElementById('calendar-salon');
            if (calendarSalonEl) {
                const calendarSalon = new FullCalendar.Calendar(calendarSalonEl, {
                    initialView: 'dayGridMonth',
                    slotMinTime: "08:00:00",
                    slotMaxTime: "23:59:59",
                    weekends: true,
                    locale: 'es',
                    height: 'auto',
                    expandRows: true,
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: {
                        url: '<?= base_url("salon/reservas/calendario") ?>',
                        method: 'GET',
                        success: function (events) {
                            return events;
                        },
                        failure: function () {
                            console.error('Error al cargar reservas de salón');
                        }
                    },
                    eventDidMount: function (info) {
                        const status = info.event.extendedProps.status;

                        // Aplicar estilos según el estado
                        if (status === 'cancelado') {
                            info.el.style.backgroundColor = '#6c757d';
                            info.el.style.borderColor = '#6c757d';
                            info.el.style.color = '#ffffff';
                            info.el.style.textDecoration = 'line-through';
                        } else if (status === 'pendiente') {
                            info.el.style.backgroundColor = '#ffc107';
                            info.el.style.borderColor = '#ffc107';
                            info.el.style.color = '#000000';
                        } else {
                            info.el.style.backgroundColor = '#20c997';
                            info.el.style.borderColor = '#20c997';
                            info.el.style.color = '#ffffff';
                        }

                        const props = info.event.extendedProps;
                        const tooltipHtml = `
                    <strong>${info.event.title}</strong><br>
                    Cliente: ${props.client_name}<br>
                    Servicio: ${props.service_name || 'N/A'}<br>
                    Estado: <span class="badge bg-${props.status === 'confirmado' ? 'success' : props.status === 'pendiente' ? 'warning' : 'secondary'}">
                        ${props.status}
                    </span>
                `;

                        $(info.el).attr('data-bs-toggle', 'tooltip')
                            .attr('data-bs-placement', 'top')
                            .attr('data-bs-html', 'true')
                            .attr('title', tooltipHtml)
                            .tooltip();
                    },
                    eventClick: function (info) {
                        mostrarDetallesSalon(info.event);
                    }
                });

                calendarSalon.render();
                window.calendarSalon = calendarSalon;

                // Forzar updateSize después de renderizar
                setTimeout(() => {
                    calendarSalon.updateSize();
                }, 200);
            }
        }

        function mostrarDetallesBarre(event) {
            const props = event.extendedProps;

            $('#modalTituloEvento').html(`<i class="bi bi-person-workspace"></i> Clase de Barre`);

            let cupoHtml = '';
            if (props.capacity) {
                const porcentaje = ((props.asistentes_count || 0) / props.capacity) * 100;
                cupoHtml = `
            <div class="row mb-3">
                <div class="col-4"><strong>Capacidad:</strong></div>
                <div class="col-8">
                    <div class="progress" style="height: 25px; border-radius: 12px;">
                        <div class="progress-bar ${props.asistentes_count >= props.capacity ? 'bg-danger' : 'bg-success'}" 
                             role="progressbar" 
                             style="width: ${porcentaje}%">
                            ${props.asistentes_count || 0} / ${props.capacity} asistentes
                        </div>
                    </div>
                </div>
            </div>
        `;
            }

            const html = `
        <div class="row mb-3">
            <div class="col-4"><strong>Clase:</strong></div>
            <div class="col-8"><strong>${props.class_name || event.title}</strong></div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Instructor:</strong></div>
            <div class="col-8">${props.instructor || 'N/A'}</div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Fecha:</strong></div>
            <div class="col-8">
                ${new Date(event.start).toLocaleDateString('es-ES', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            })}
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Hora:</strong></div>
            <div class="col-8">${event.start.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })} - ${event.end.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</div>
        </div>
        ${cupoHtml}
        <button class="btn btn-primary w-100 mb-2" id="btnVerAsistentes" 
                data-class-id="${props.schedule_id || props.class_id}"
                data-class-name="${props.class_name || event.title}"
                data-class-date="${event.start.toISOString().split('T')[0]}"
                data-class-time="${event.start.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })} - ${event.end.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}">
            <i class="bi bi-people"></i> Ver Asistentes (${props.asistentes_count || 0})
        </button>
    `;

            $('#modalContenidoEvento').html(html);
            $('#btnCancelarAdmin').addClass('d-none');

            const modal = new bootstrap.Modal(document.getElementById('modalDetallesEvento'));
            modal.show();

            // Vincular botón
            $('#btnVerAsistentes').off('click').on('click', function () {
                const classId = $(this).data('class-id');
                const className = $(this).data('class-name');
                const classDate = $(this).data('class-date');
                const classTime = $(this).data('class-time');

                modal.hide();
                setTimeout(() => {
                    cargarAsistentesClase(classId, className, classDate, classTime);
                }, 300);
            });
        }

        function mostrarDetallesSalon(event) {
            const props = event.extendedProps;

            $('#modalTituloEvento').html(`<i class="bi bi-building"></i> Reserva de Salón`);

            const html = `
        <div class="row mb-3">
            <div class="col-4"><strong>Cliente:</strong></div>
            <div class="col-8"><strong>${props.client_name}</strong></div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Servicio:</strong></div>
            <div class="col-8">${props.service_name}</div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Fecha:</strong></div>
            <div class="col-8">
                ${new Date(event.start).toLocaleDateString('es-ES', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            })}
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Hora:</strong></div>
            <div class="col-8">${event.start.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })} - ${event.end.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Estado:</strong></div>
            <div class="col-8">
                <span class="badge ${props.status === 'confirmado' ? 'bg-success' : props.status === 'pendiente' ? 'bg-warning' : 'bg-secondary'}">
                    ${props.status}
                </span>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Teléfono:</strong></div>
            <div class="col-8">${props.phone || 'N/A'}</div>
        </div>
        <div class="row mb-3">
            <div class="col-4"><strong>Email:</strong></div>
            <div class="col-8">${props.email || 'N/A'}</div>
        </div>
    `;

            $('#modalContenidoEvento').html(html);

            if (props.status !== 'cancelado') {
                $('#btnCancelarAdmin')
                    .removeClass('d-none')
                    .data('booking-id', props.reserva_id)
                    .data('client-name', props.client_name)
                    .off('click').on('click', function () {
                        const bookingId = $(this).data('booking-id');
                        const clientName = $(this).data('client-name');
                        const modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalDetallesEvento'));
                        modalInstance.hide();
                        setTimeout(() => {
                            cancelarReservaAdmin(bookingId, clientName);
                        }, 300);
                    });
            } else {
                $('#btnCancelarAdmin').addClass('d-none');
            }

            const modal = new bootstrap.Modal(document.getElementById('modalDetallesEvento'));
            modal.show();
        }

        function loadClientDashboard() {
            const userToken = window.currentUser?.user_token;

            if (!userToken) {
                alert('No se pudo cargar tu información. Por favor, inicia sesión nuevamente.');
                return;
            }

            // 1. Cargar saldo de clases
            $.ajax({
                url: '<?= base_url("billetera/clases-disponibles") ?>',
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.status) {
                        $('#saldo-clases').text(res.clases);
                    }
                }
            });

            // 2. Cargar clases disponibles (compradas/usadas)
            $.ajax({
                url: '<?= base_url("billetera/clases-disponibles") ?>',
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.status) {
                        $('#clases-compradas').text(res.compradas);
                        $('#clases-usadas').text(res.usadas);
                    }
                }
            });

            // 3. Historial de redenciones
            $.ajax({
                url: '<?= base_url("billetera/historial-redenciones") ?>',
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    const $tbody = $('#historial-redenciones');
                    if (res.status && res.data.length > 0) {
                        let rows = '';
                        res.data.forEach(r => {
                            const fecha = r.booking_date ? new Date(r.booking_date).toLocaleDateString('es-ES') : '—';
                            rows += `<tr>
                        <td>${esc(r.service_name || '—')}</td>
                        <td>${fecha}</td>
                        <td>${esc(r.start_time || '—')}</td>
                    </tr>`;
                        });
                        $tbody.html(rows);
                    } else {
                        $tbody.html('<tr><td colspan="3" class="text-center">Sin clases tomadas.</td></tr>');
                    }
                },
                error: function () {
                    $('#historial-redenciones').html('<tr><td colspan="3" class="text-center text-danger">Error al cargar.</td></tr>');
                }
            });

            // 4. Próximas clases (reservas)
            $.ajax({
                url: '<?= base_url("barre/clase/proximas") ?>',
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    const $tbody = $('#proximas-clases');
                    if (res.status && res.data.length > 0) {
                        let rows = '';
                        res.data.forEach(c => {
                            if (c.reservado) { // Solo mostrar las que ya reservó
                                const fecha = new Date(c.fecha).toLocaleDateString('es-ES');
                                rows += `<tr>
                        <td>${esc(c.class_name)}</td>
                        <td>${esc(c.instructor)}</td>
                        <td>${fecha}</td>
                        <td>${esc(c.start_time)} - ${esc(c.end_time)}</td>
                    </tr>`;
                            }
                        });
                        if (rows === '') {
                            $tbody.html('<tr><td colspan="4" class="text-center">No tienes clases reservadas en los próximos 4 días.</td></tr>');
                        } else {
                            $tbody.html(rows);
                        }
                    } else {
                        $tbody.html('<tr><td colspan="4" class="text-center">No tienes clases reservadas próximamente.</td></tr>');
                    }
                },
                error: function () {
                    $('#proximas-clases').html('<tr><td colspan="4" class="text-center text-danger">Error al cargar.</td></tr>');
                }
            });
        }

        function loadInstructorClasses() {
            $.ajax({
                url: '<?= base_url("barre/instructor/misClases") ?>',
                method: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    $('#instructor-clases tbody').html('<tr><td colspan="6" class="text-center">Cargando...</td></tr>');
                },
                success: function (res) {
                    if (res.status && res.data.length > 0) {
                        let rows = '';
                        res.data.forEach(clase => {
                            rows += `
                                <tr>
                                    <td>${esc(clase.class_name)}</td>
                                    <td>${esc(clase.fecha_format)}</td>
                                    <td>${esc(clase.start_time)} - ${esc(clase.end_time)}</td>
                                    <td>${esc(clase.capacidad)}</td>                                    
                                </tr>
                            `;
                        });
                        $('#instructor-clases tbody').html(rows);

                        // Añadir evento a botones
                        $('.ver-asistentes').on('click', function () {
                            const id = $(this).data('id');
                            const fecha = $(this).data('fecha');
                            const nombre = $(this).data('nombre');
                            showAttendees(id, fecha, nombre);
                        });

                    } else {
                        $('#instructor-clases tbody').html('<tr><td colspan="6" class="text-center">No hay clases programadas en los próximos 7 días.</td></tr>');
                    }
                },
                error: function () {
                    $('#instructor-clases tbody').html('<tr><td colspan="6" class="text-center text-danger">Error al cargar clases.</td></tr>');
                }
            });
        }

        function showAttendees(scheduleId, fecha, className = 'Clase') {
            const $modal = $('#modalAsistentes');
            const $tbody = $modal.find('#tablaAsistentes tbody');
            const $title = $modal.find('#modalClaseNombre');

            // Actualizar título (opcional: podrías pasarlo desde la tabla)
            $title.text(className);

            // Mostrar mensaje de carga
            $tbody.html('<tr><td colspan="3" class="text-center">Cargando...</td></tr>');

            // Abrir modal
            const modal = new bootstrap.Modal($modal[0]);
            modal.show();

            // Cargar asistentes
            $.ajax({
                url: '<?= base_url("barre/instructor/asistentes") ?>',
                method: 'GET',
                data: {
                    schedule_id: scheduleId,
                    fecha: fecha
                },
                dataType: 'json',
                success: function (res) {
                    if (res.status && Array.isArray(res.data) && res.data.length > 0) {
                        let rows = '';
                        res.data.forEach(asistente => {
                            const estado = asistente.status === 'confirmada' ?
                                '<span class="badge bg-success">Confirmada</span>' :
                                '<span class="badge bg-warning text-dark">Pendiente</span>';
                            rows += `
                        <tr>
                            <td>${esc(asistente.full_name)}</td>
                            <td>${esc(asistente.phone)}</td>
                            <td>${estado}</td>
                        </tr>
                    `;
                        });
                        $tbody.html(rows);
                    } else {
                        $tbody.html('<tr><td colspan="3" class="text-center">No hay asistentes registrados.</td></tr>');
                    }
                },
                error: function () {
                    $tbody.html('<tr><td colspan="3" class="text-center text-danger">Error al cargar asistentes.</td></tr>');
                }
            });
        }

        // Función de escape simple para evitar XSS en el frontend
        function esc(str) {
            return String(str).replace(/[&<>"']/g, function (tag) {
                const tagsToReplace = {
                    '&': '&amp;',
                    '<': '<',
                    '>': '>',
                    '"': '&quot;',
                    "'": '&#39;'
                };
                return tagsToReplace[tag] || tag;
            });
        }
    }

    if (document.body.dataset.page === 'gestionar_servicios_barre') {
        function initTablaServicios() {
            if ($.fn.DataTable.isDataTable('#tablaServicios')) {
                $('#tablaServicios').DataTable().destroy();
            }
            $('#tablaServicios').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('barre/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "name" },
                    { "data": "description" },
                    { "data": "base_price" },
                    { "data": "class_quota" },
                    {
                        "data": "service_id",
                        "render": function (data, type, row) {
                            return `
                                <div class="dropdown table-action">
                                    <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-editar" href="#" 
                                        data-token="${row.service_id}"
                                        data-name="${row.name}"
                                        data-description="${row.description}"
                                        data-base_price="${row.base_price}"
                                        data-class_quota="${row.class_quota}">
                                            <i class="ti ti-edit text-blue"></i> Editar
                                        </a>
                                        <a class="dropdown-item text-danger btn-eliminar" href="#" data-token="${row.service_id}">
                                            <i class="ti ti-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay servicios registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaServicios();
            // Abrir modal de creación
            $('#btnCrearServicio').on('click', function () {
                $('#tituloModalServicio').text('Crear Servicio');
                $('#formServicio')[0].reset();
                $('#service_id').val('');
                $('#offcanvasServicio').offcanvas('show');
            });

            // === EDITAR (delegado) ===
            $('#tablaServicios').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const btn = $(this);
                $('#tituloModalServicio').text('Editar Servicio');
                $('#service_id').val(btn.data('token'));
                $('input[name="name"]').val(btn.data('name'));
                $('textarea[name="description"]').val(btn.data('description'));
                $('input[name="base_price"]').val(btn.data('base_price'));
                $('input[name="class_quota"]').val(btn.data('class_quota'));
                $('#offcanvasServicio').offcanvas('show');
            });

            // === ELIMINAR (delegado) ===
            $('#tablaServicios').on('click', '.btn-eliminar', function (e) {
                e.preventDefault();
                const servicioId = $(this).data('token');
                $('#eliminar_servicio_id').val(servicioId);
                $('#modalEliminarServicio').modal('show');
            });

            // Guardar cliente (crear o actualizar)
            $('#formServicio').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    url: '<?= base_url('barre/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasServicio').offcanvas('hide');
                            $('#tablaServicios').DataTable().ajax.reload(); // recargar tabla
                        } else {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Corrige los siguientes errores:',
                                html: errorList,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });


            // Confirmar eliminación
            $('#btnConfirmarEliminar').on('click', function () {
                const serviceId = $('#eliminar_servicio_id').val();
                $.ajax({
                    url: '<?= base_url('barre/eliminar') ?>',
                    type: 'POST',
                    data: { service_id: serviceId },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'El servicio ha sido desactivado.', 'success');
                            $('#modalEliminarServicio').modal('hide');
                            $('#tablaServicios').DataTable().ajax.reload();
                        } else {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Corrige los siguientes errores:',
                                html: errorList,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTabla() {
            $('#tablaServicios').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'gestionar_instructores') {
        function initTablaInstructor() {
            if ($.fn.DataTable.isDataTable('#tablaInstructor')) {
                $('#tablaInstructor').DataTable().destroy();
            }
            $('#tablaInstructor').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('instructor/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "full_name" },
                    { "data": "phone" },
                    { "data": "email" },
                    { "data": "user" },
                    {
                        "data": "horarios",
                        "render": function (data) {
                            return data || '<span class="text-muted">N/A</span>';
                        }
                    },
                    {
                        "data": "user_token",
                        "render": function (data, type, row) {
                            return `
                                <div class="dropdown table-action">
                                    <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-editar" href="#" 
                                        data-token="${row.user_token}"
                                        data-full_name="${row.full_name}"
                                        data-user="${row.user}"
                                        data-phone="${row.phone}"
                                        data-email="${row.email}">
                                            <i class="ti ti-edit text-blue"></i> Editar
                                        </a>
                                        <a class="dropdown-item text-danger btn-eliminar" href="#" data-token="${row.user_token}">
                                            <i class="ti ti-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre, email, teléfono...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay instructores registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaInstructor();
            // Abrir modal de creación
            $('#btnCrearInstructor').on('click', function () {
                $('#tituloModalInstructor').text('Crear Instructor');
                $('#formInstructor')[0].reset();
                $('#user_token').val('');
                $('#offcanvasInstructor').offcanvas('show');
            });

            // === EDITAR (delegado) ===
            $('#tablaInstructor').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const btn = $(this);
                const userToken = btn.data('token');

                // Establecer contexto global
                currentInstructorToken = userToken;

                // Llenar formulario
                $('#tituloModalInstructor').text('Editar Instructor');
                $('#user_token').val(userToken);
                $('input[name="full_name"]').val(btn.data('full_name'));
                $('input[name="user"]').val(btn.data('user'));
                $('input[name="phone"]').val(btn.data('phone'));
                $('input[name="email"]').val(btn.data('email'));

                // Mostrar offcanvas
                const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasInstructor'));
                offcanvas.show();
            });

            // === ELIMINAR (delegado) ===
            $('#tablaInstructor').on('click', '.btn-eliminar', function (e) {
                e.preventDefault();
                const userToken = $(this).data('token');
                $('#eliminar_user_token').val(userToken);
                $('#modalEliminarInstructor').modal('show');
            });

            // Guardar instructor (crear o actualizar)
            $('#formInstructor').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    url: '<?= base_url('instructor/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasInstructor').offcanvas('hide');
                            $('#tablaInstructor').DataTable().ajax.reload(); // recargar tabla
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo guardar el instructor',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });


            // Confirmar eliminación
            $('#btnConfirmarEliminar').on('click', function () {
                const userToken = $('#eliminar_user_token').val();
                $.ajax({
                    url: '<?= base_url('instructor/eliminar') ?>',
                    type: 'POST',
                    data: { user_token: userToken },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'El instructor ha sido desactivado.', 'success');
                            $('#modalEliminarCliente').modal('hide');
                            $('#tablaInstructor').DataTable().ajax.reload();
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo eliminar el instructor',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTabla() {
            $('#tablaInstructor').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'gestionar_cliente') {
        function initTablaClientes() {
            if ($.fn.DataTable.isDataTable('#tablaClientes')) {
                $('#tablaClientes').DataTable().destroy();
            }
            $('#tablaClientes').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('clientes/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "full_name" },
                    { "data": "user" },
                    { "data": "phone" },
                    {
                        "data": "eps",
                        "render": function (data) {
                            return data || '<span class="text-muted">N/A</span>';
                        }
                    },
                    { "data": "fecha_nacimiento" },
                    {
                        "data": "is_active",
                        "render": function (data) {
                            const status = data ? 'Activo' : 'Inactivo';
                            const cls = data ? 'bg-success' : 'bg-danger';
                            return `<span class="badge badge-pill ${cls}">${status}</span>`;
                        }
                    },
                    {
                        "data": "user_token",
                        "render": function (data, type, row) {
                            return `
                                <div class="dropdown table-action">
                                    <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-editar" href="#" 
                                        data-token="${row.user_token}"
                                        data-full_name="${row.full_name}"
                                        data-user="${row.user}"
                                        data-phone="${row.phone}"
                                        data-email="${row.email}"
                                        data-fecha_nacimiento="${row.fecha_nacimiento}"
                                        data-eps="${row.eps || ''}">
                                            <i class="ti ti-edit text-blue"></i> Editar
                                        </a>
                                        <a class="dropdown-item text-danger btn-eliminar" href="#" data-token="${row.user_token}">
                                            <i class="ti ti-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre, email, teléfono...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay clientes registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaClientes();
            // Abrir modal de creación
            $('#btnCrearCliente').on('click', function () {
                $('#tituloModalCliente').text('Crear Cliente');
                $('#formCliente')[0].reset();
                $('#user_token').val('');
                $('#offcanvasCliente').offcanvas('show');
            });

            // === EDITAR (delegado) ===
            $('#tablaClientes').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const btn = $(this);
                $('#tituloModalCliente').text('Editar Cliente');
                $('#user_token').val(btn.data('token'));
                $('input[name="full_name"]').val(btn.data('full_name'));
                $('input[name="user"]').val(btn.data('user'));
                $('input[name="phone"]').val(btn.data('phone'));
                $('input[name="email"]').val(btn.data('email'));
                $('input[name="eps"]').val(btn.data('eps'));
                $('input[name="fecha_nacimiento"]').val(btn.data('fecha_nacimiento'));
                $('#offcanvasCliente').offcanvas('show');
            });

            // === ELIMINAR (delegado) ===
            $('#tablaClientes').on('click', '.btn-eliminar', function (e) {
                e.preventDefault();
                const userToken = $(this).data('token');
                $('#eliminar_user_token').val(userToken);
                $('#modalEliminarCliente').modal('show');
            });

            // Guardar cliente (crear o actualizar)
            $('#formCliente').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    url: '<?= base_url('clientes/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasCliente').offcanvas('hide');
                            $('#tablaClientes').DataTable().ajax.reload(); // recargar tabla
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo guardar el cliente',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });


            // Confirmar eliminación
            $('#btnConfirmarEliminar').on('click', function () {
                const userToken = $('#eliminar_user_token').val();
                $.ajax({
                    url: '<?= base_url('clientes/eliminar') ?>',
                    type: 'POST',
                    data: { user_token: userToken },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'El cliente ha sido desactivado.', 'success');
                            $('#modalEliminarCliente').modal('hide');
                            $('#tablaClientes').DataTable().ajax.reload();
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo eliminar el cliente',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTabla() {
            $('#tablaClientes').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'gestionar_usuario') {
        function initTablaUsuario() {
            if ($.fn.DataTable.isDataTable('#tablaUsuario')) {
                $('#tablaUsuario').DataTable().destroy();
            }
            $('#tablaUsuario').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('admin/usuario/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "full_name" },
                    { "data": "user" },
                    { "data": "phone" },
                    {
                        "data": "rol",
                        "render": function (data) {
                            return data || '<span class="text-muted">N/A</span>';
                        }
                    },
                    {
                        "data": "is_active",
                        "render": function (data) {
                            const status = data ? 'Activo' : 'Inactivo';
                            const cls = data ? 'bg-success' : 'bg-danger';
                            return `<span class="badge badge-pill ${cls}">${status}</span>`;
                        }
                    },
                    {
                        "data": "user_token",
                        "render": function (data, type, row) {
                            return `
                                <div class="dropdown table-action">
                                    <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-editar" href="#" 
                                        data-token="${row.user_token}"
                                        data-full_name="${row.full_name}"
                                        data-user="${row.rol}"
                                        data-phone="${row.phone}"
                                        data-email="${row.email}"
                                        data-role_id="${row.role_id || ''}">
                                            <i class="ti ti-edit text-blue"></i> Editar
                                        </a>
                                        <a class="dropdown-item text-danger btn-eliminar" id="btnConfirmarEliminar" data-token="${row.user_token}">
                                            <i class="ti ti-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre, email, teléfono...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay clientes registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        function cargarRolesSelect(callback = null) {
            $.ajax({
                url: '<?= base_url('admin/usuario/roles-disponibles') ?>',
                type: 'POST',
                dataType: 'json',
                success: function (res) {
                    const $select = $('#role_id');
                    $select.empty().append('<option value="">Seleccionar rol</option>');
                    if (res.status && Array.isArray(res.roles)) {
                        res.roles.forEach(rol => {
                            $select.append(`<option value="${rol.role_id}">${rol.name}</option>`);
                        });
                    }
                    if (typeof callback === 'function') {
                        callback();
                    }
                },
                error: function () {
                    Swal.fire('Error', 'No se pudieron cargar los roles.', 'error');
                }
            });
        }

        $(document).ready(function () {
            initTablaUsuario();
            // Abrir modal de creación
            $('#btnCrearUsuario').on('click', function () {
                $('#tituloModalUsuario').text('Crear Usuario');
                $('#formUsuario')[0].reset();
                $('#user_token').val('');
                // Cargar roles y luego mostrar modal
                cargarRolesSelect(() => {
                    $('#offcanvasUsuario').offcanvas('show');
                });
            });

            // === EDITAR (delegado) ===
            $('#tablaUsuario').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const btn = $(this);
                cargarRolesSelect(() => {
                    $('#tituloModalUsuario').text('Editar Usuario');
                    $('#user_token').val(btn.data('token'));
                    $('input[name="full_name"]').val(btn.data('full_name'));
                    $('input[name="user"]').val(btn.data('user'));
                    $('input[name="phone"]').val(btn.data('phone'));
                    $('input[name="email"]').val(btn.data('email'));
                    $('#role_id').val(btn.data('role_id')); // ← selecciona el rol actual
                    $('#offcanvasUsuario').offcanvas('show');
                });
            });

            // === ELIMINAR (delegado) ===
            $('#tablaUsuario').on('click', '.btn-eliminar', function (e) {
                e.preventDefault();
                const userToken = $(this).data('token');
                $('#eliminar_user_token').val(userToken);
                $('#modalEliminarUsuario').modal('show');
            });

            // Guardar Usuario (crear o actualizar)
            $('#formUsuario').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    url: '<?= base_url('admin/usuario/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasUsuario').offcanvas('hide');
                            $('#tablaUsuario').DataTable().ajax.reload(); // recargar tabla
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo guardar el cliente',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });


            // Confirmar eliminación
            $('#btnConfirmarEliminar').on('click', function () {
                const userToken = $('#eliminar_user_token').val();
                $.ajax({
                    url: '<?= base_url('admin/usuario/eliminar') ?>',
                    type: 'POST',
                    data: { user_token: userToken },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'El usuario ha sido desactivado.', 'success');
                            $('#modalEliminarUsuario').modal('hide');
                            $('#tablaUsuario').DataTable().ajax.reload();
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo eliminar el usuario',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTabla() {
            $('#tablaUsuario').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'recargar_billetera_cliente') {
        function initTablaRecargarClientes() {
            if ($.fn.DataTable.isDataTable('#tablaClientesVenta')) {
                $('#tablaClientesVenta').DataTable().destroy();
            }
            $('#tablaClientesVenta').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('venta/listado-clientes') ?>", // ← Endpoint de venta
                    "type": "POST"
                },
                "columns": [
                    { "data": "full_name" },
                    { "data": "user" },
                    { "data": "clases_disponibles" }, // ← Cambiado
                    { "data": "ultima_compra" },      // ← Cambiado
                    {
                        "data": "user_token",
                        "render": function (data, type, row) {
                            return `
                            <button class="btn btn-sm btn-primary btn-recargar" 
                                    data-token="${row.user_token}" 
                                    data-name="${row.full_name}">
                                Vender Clase 
                            </button>
                            <button class="btn btn-sm btn-outline-secondary btn-historial ms-1"
                                    data-token="${row.user_token}" data-bs-toggle="modal" data-bs-target="#modalHistorialCompras">
                                <i class="ti ti-history"></i> Compras 
                            </button>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay clientes registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaRecargarClientes();

            // === VALIDAR CUPÓN EN TIEMPO REAL ===
            let appliedCoupon = null; // almacenar datos del cupón aplicado

            $('#btnAplicarCupon').on('click', function () {
                const couponCode = $('#couponInput').val().trim();
                const serviceId = $('#service_id').val();

                if (!couponCode) {
                    Swal.fire('Atención', 'Por favor ingresa un código de cupón.', 'warning');
                    return;
                }

                if (!serviceId) {
                    Swal.fire('Error', 'Debes seleccionar un paquete primero.', 'error');
                    return;
                }

                $.ajax({
                    url: '<?= base_url("campana/cupones/validar") ?>',
                    type: 'POST',
                    data: { code: couponCode, service_id: serviceId },
                    success: function (res) {
                        const resultado = $('#cuponResultado');
                        if (res.status) {
                            appliedCoupon = res;

                            // Formatear montos en formato colombiano
                            const original = parseFloat(res.original_amount).toLocaleString('es-CO', { minimumFractionDigits: 0 });
                            const final = parseFloat(res.final_amount).toLocaleString('es-CO', { minimumFractionDigits: 0 });
                            const discount = parseFloat(res.discount_amount).toLocaleString('es-CO', { minimumFractionDigits: 0 });

                            let descuentoTexto = '';
                            if (res.discount_type === 'percentage') {
                                descuentoTexto = `${res.discount_value}% de descuento`;
                            } else {
                                descuentoTexto = `$${discount} de descuento`;
                            }

                            resultado.html(`
                                <span class="badge bg-success">✓ Cupón aplicado</span><br>
                                <small class="text-muted">
                                    Precio original: <del>$${original}</del><br>
                                    Descuento: - $${discount}<br>
                                    <strong>Total a pagar: $${final}</strong>
                                </small>
                            `).show();

                            $('#appliedCouponId').val(res.coupon_id);

                            // Deshabilitar input
                            $('#couponInput').prop('disabled', true);
                            $('#btnAplicarCupon').prop('disabled', true);

                        } else {
                            appliedCoupon = null;
                            $('#appliedCouponId').val('');
                            resultado.html(`
                                <span class="badge bg-danger">✗ ${res.message || 'Cupón no válido'}</span>
                            `).show();
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo validar el cupón. Intenta nuevamente.', 'error');
                    }
                });
            });

            // Resetear cupón si cambia de paquete
            $('#servicesGrid').on('click', '.service-card', function () {
                // Si ya había un cupón aplicado, resetearlo
                if (appliedCoupon) {
                    appliedCoupon = null;
                    $('#appliedCouponId').val('');
                    $('#couponInput').val('').prop('disabled', false);
                    $('#btnAplicarCupon').prop('disabled', false);
                    $('#cuponResultado').hide();
                }
            });

            // === Vender Clase ===
            $('#tablaClientesVenta').on('click', '.btn-recargar', function () {
                const token = $(this).data('token');
                const name = $(this).data('name');

                $('#user_token').val(token);
                $('#full_name').val(name);
                $('#offcanvasVenderClase').offcanvas('show');
            });

            // Cargar métodos de pago (solo presenciales)
            $('#offcanvasVenderClase').on('show.bs.offcanvas', function () {
                // 1. Métodos de pago (fijos)
                const paymentSelect = $('select[name="payment_method_id"]');
                paymentSelect.empty().append('<option value="">Seleccionar</option>');
                paymentSelect.append('<option value="1">Efectivo</option>');
                paymentSelect.append('<option value="4">Datáfono</option>');
                paymentSelect.append('<option value="2">Bancolombia Barre</option>');
                paymentSelect.append('<option value="5">Cortesia</option>');
                paymentSelect.append('<option value="6">Tarjeta Regalo</option>');

                // 2. Cargar SERVICIOS
                const serviceSelect = $('select[name="service_id"]');
                serviceSelect.empty().append('<option value="">Cargando...</option>');

                $.get('<?= base_url('venta/listar-servicios') ?>', function (res) {
                    serviceSelect.empty().append('<option value="">Seleccionar</option>');
                    if (res.status && res.data) {
                        res.data.forEach(service => {
                            serviceSelect.append(`<option value="${service.service_id}">${service.name} - $${parseInt(service.base_price).toLocaleString('es-CO')}</option>`);
                        });
                    }
                }).fail(function () {
                    serviceSelect.empty().append('<option value="">Error al cargar servicios</option>');
                });
            });

            // Abrir modal de historial de COMPRAS
            $('#tablaClientesVenta').on('click', '.btn-historial', function () {
                const userToken = $(this).data('token');
                const nombre = $(this).closest('tr').find('td:eq(0)').text();

                $('#nombreClienteHistorial').text(nombre);
                $('#tablaHistorial tbody').html('<tr><td colspan="4" class="text-center">Cargando...</td></tr>');

                $.get('<?= base_url('venta/historial-compras') ?>', { user_token: userToken }, function (res) {
                    if (res.status) {
                        const tbody = $('#tablaHistorial tbody');
                        if (res.data.length === 0) {
                            tbody.html('<tr><td colspan="4" class="text-center">Sin compras</td></tr>');
                        } else {
                            let rows = '';
                            res.data.forEach(item => {
                                rows += `
                                <tr>
                                    <td>${item.created_at}</td>
                                    <td>${item.service_name}</td> 
                                    <td>${item.method_name}</td>
                                    <td>${item.staff_name || 'Sistema'}</td>
                                </tr>`;
                            });
                            tbody.html(rows);
                        }
                    } else {
                        Swal.fire('Error', res.message || 'No se pudo cargar el historial.', 'error');
                    }
                });
            });

            // Vender clase
            $('#formVenderClase').on('submit', function (e) {
                e.preventDefault();

                // Obtener caja activa desde localStorage
                const caja = localStorage.getItem('cajaActiva');
                let registerId = null;

                if (caja) {
                    try {
                        const cajaData = JSON.parse(caja);
                        registerId = cajaData.id;
                    } catch (e) {
                        console.error('Error al parsear cajaActiva', e);
                    }
                }

                if (!registerId) {
                    Swal.fire('Error', 'Debes seleccionar una caja antes de vender.', 'error');
                    return;
                }

                // Actualizar el campo oculto
                $('#register_id').val(registerId);

                const formData = new FormData(this);

                $.ajax({
                    url: '<?= base_url('venta/vender-clase') ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasVenderClase').offcanvas('hide');
                            $('#tablaClientesVenta').DataTable().ajax.reload();
                        } else {
                            let errorMessage = '';

                            if (res.errors) {
                                // Errores de validación (CodeIgniter)
                                errorMessage = '<ul class="text-start">';
                                $.each(res.errors, function (field, message) {
                                    errorMessage += `<li>${message}</li>`;
                                });
                                errorMessage += '</ul>';
                            } else if (res.message) {
                                // Mensaje de error personalizado (ej: caja cerrada)
                                errorMessage = `<p class="text-start">${res.message}</p>`;
                            } else {
                                errorMessage = '<p class="text-start">Ocurrió un error desconocido.</p>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudo completar la venta',
                                html: errorMessage,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }
                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTabla() {
            $('#tablaClientesVenta').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'billetera_virtual') {
        $(document).ready(function () {
            cargarClasesDisponibles();
            cargarHistorialRedenciones();
            cargarPaquetesDisponibles();

            // Mostrar/ocultar comprobante
            $('select[name="payment_method_id"]').on('change', function () {
                const show = $(this).val() === '2';
                $('#comprobanteField').toggle(show);
                if (show) {
                    $('input[name="comprobante"]').prop('required', true);
                } else {
                    $('input[name="comprobante"]').prop('required', false);
                }
            });

            window.openRecargarModal = function () {
                $('#formRecargaCliente')[0].reset();
                $('#selectedServiceDisplay').text('Ninguno');
                $('#comprobanteField').hide();
                const offcanvas = new bootstrap.Offcanvas('#offcanvasRecargarBilletera');
                offcanvas.show();
            };

            // Seleccionar paquete
            window.selectService = function (id, name, price) {
                $('#selectedServiceId').val(id);
                $('#selectedServiceDisplay').text(`${name} - $${parseInt(price).toLocaleString('es-CO')}`);
            };

            // === VALIDAR CUPÓN EN TIEMPO REAL ===
            let appliedCoupon = null; // almacenar datos del cupón aplicado

            $('#btnAplicarCupon').on('click', function () {
                const couponCode = $('#couponInput').val().trim();
                const serviceId = $('#selectedServiceId').val();

                if (!couponCode) {
                    Swal.fire('Atención', 'Por favor ingresa un código de cupón.', 'warning');
                    return;
                }

                if (!serviceId) {
                    Swal.fire('Error', 'Debes seleccionar un paquete primero.', 'error');
                    return;
                }

                $.ajax({
                    url: '<?= base_url("campana/cupones/validar") ?>',
                    type: 'POST',
                    data: { code: couponCode, service_id: serviceId },
                    success: function (res) {
                        const resultado = $('#cuponResultado');
                        if (res.status) {
                            appliedCoupon = res;

                            // Formatear montos en formato colombiano
                            const original = parseFloat(res.original_amount).toLocaleString('es-CO', { minimumFractionDigits: 0 });
                            const final = parseFloat(res.final_amount).toLocaleString('es-CO', { minimumFractionDigits: 0 });
                            const discount = parseFloat(res.discount_amount).toLocaleString('es-CO', { minimumFractionDigits: 0 });

                            let descuentoTexto = '';
                            if (res.discount_type === 'percentage') {
                                descuentoTexto = `${res.discount_value}% de descuento`;
                            } else {
                                descuentoTexto = `$${discount} de descuento`;
                            }

                            resultado.html(`
                                <span class="badge bg-success">✓ Cupón aplicado</span><br>
                                <small class="text-muted">
                                    Precio original: <del>$${original}</del><br>
                                    Descuento: - $${discount}<br>
                                    <strong>Total a pagar: $${final}</strong>
                                </small>
                            `).show();

                            $('#appliedCouponId').val(res.coupon_id);

                            // Deshabilitar input
                            $('#couponInput').prop('disabled', true);
                            $('#btnAplicarCupon').prop('disabled', true);

                        } else {
                            appliedCoupon = null;
                            $('#appliedCouponId').val('');
                            resultado.html(`
                                <span class="badge bg-danger">✗ ${res.message || 'Cupón no válido'}</span>
                            `).show();
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo validar el cupón. Intenta nuevamente.', 'error');
                    }
                });
            });

            // Resetear cupón si cambia de paquete
            $('#servicesGrid').on('click', '.service-card', function () {
                // Si ya había un cupón aplicado, resetearlo
                if (appliedCoupon) {
                    appliedCoupon = null;
                    $('#appliedCouponId').val('');
                    $('#couponInput').val('').prop('disabled', false);
                    $('#btnAplicarCupon').prop('disabled', false);
                    $('#cuponResultado').hide();
                }
            });

            // Comprar
            $('#formRecargaCliente').on('submit', function (e) {
                e.preventDefault();
                const serviceId = $('#selectedServiceId').val();
                const methodId = $('select[name="payment_method_id"]').val();

                if (!serviceId || !methodId) {
                    Swal.fire('Error', 'Selecciona un paquete y método de pago.', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('service_id', serviceId);
                formData.append('payment_method_id', methodId);
                const couponId = $('#appliedCouponId').val();
                if (couponId) {
                    formData.append('coupon_id', couponId);
                }

                if (methodId === '2') {
                    const file = $('input[name="comprobante"]')[0].files[0];
                    if (!file) {
                        Swal.fire('Error', 'Sube el comprobante.', 'error');
                        return;
                    }
                    formData.append('comprobante', file);
                }

                $.ajax({
                    url: '<?= base_url('billetera/comprar-clase') ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            if (res.redirect) {
                                // ✅ Abrir en NUEVA PESTAÑA
                                window.open(res.redirect, '_blank');

                                // Mostrar mensaje en la pestaña actual
                                Swal.fire({
                                    title: 'Redirigiendo a Mercado Pago',
                                    text: 'Completa tu pago en la nueva pestaña. Esta página se actualizará automáticamente cuando finalices.',
                                    icon: 'info',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    showConfirmButton: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                            } else {
                                Swal.fire('Éxito', res.message, 'success');
                                $('#offcanvasRecargarBilletera').offcanvas('hide');
                                cargarClasesDisponibles();
                                cargarHistorialRedenciones();
                            }
                        } else {
                            Swal.fire('Error', res.message || 'No se pudo completar la compra.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
                    }
                });
            });

            window.seleccionarYComprar = function (id, name, price) {
                // Llenar campos ocultos
                document.getElementById('selectedServiceId').value = id;
                document.getElementById('selectedServiceDisplay').innerText = `${name} - $${parseInt(price).toLocaleString('es-CO')}`;

                // Abrir modal inmediatamente
                const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasRecargarBilletera'));
                offcanvas.show();
            };

            // === Funciones de carga ===
            function cargarClasesDisponibles() {
                $.get('<?= base_url('billetera/clases-disponibles') ?>', function (res) {
                    if (res.status) {
                        $('#clasesDisponibles').text(res.clases || 0);
                    }
                });
            }

            function cargarHistorialRedenciones() {
                $.get('<?= base_url('billetera/historial-redenciones') ?>', function (res) {
                    if (res.status) {
                        const list = $('#transactionsList');
                        if (res.data.length === 0) {
                            list.html('<p class="text-muted">No has redimido clases aún.</p>');
                        } else {
                            list.html(res.data.map(item => `
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-icon expense">🎫</div>
                                    <div class="transaction-details">
                                        <h4>${item.service_name}</h4>
                                        <p>${item.booking_date} a las ${item.start_time}</p>
                                    </div>
                                </div>
                                <div class="transaction-amount expense">Clase usada</div>
                            </div>
                        `).join(''));
                        }
                    }
                });
            }

            function cargarPaquetesDisponibles() {
                $.get('<?= base_url('billetera/paquetes-disponibles') ?>', function (res) {
                    if (res.status) {
                        const grid = $('#servicesGrid');
                        if (res.data.length === 0) {
                            grid.html('<p class="text-muted">No hay paquetes disponibles.</p>');
                        } else {
                            grid.html(res.data.map(s => `
                                <div class="service-card" onclick="seleccionarYComprar('${s.id}', '${s.name.replace(/'/g, "\\'")}', ${s.price})">
                                    <div class="service-name">${s.name}</div>
                                    <div class="service-price">$${parseInt(s.price).toLocaleString('es-CO')}</div>
                                    <div class="service-desc">${s.desc || 'Clases de barré'}</div>
                                </div>
                            `).join(''));
                        }
                    }
                });
            }
        });
    }

    if (document.body.dataset.page === 'mis_clases_barre') {
        function cargarProximasClases() {
            $.ajax({
                url: '<?= base_url('barre/clase/misClases') ?>',
                method: 'GET',
                success: function (res) {
                    if (res.status) {
                        const contenedor = $('#contenedorClases');
                        if (res.data.length === 0) {
                            contenedor.html('<div class="col-12"><div class="alert alert-info">No hay clases agendadas.</div></div>');
                            return;
                        }

                        let html = '';
                        res.data.forEach(clase => {
                            const fechaFormat = (() => {
                                const [year, month, day] = clase.fecha.split('-').map(Number);
                                const d = new Date(year, month - 1, day); // ¡Mes en JS es 0-11!
                                return d.toLocaleDateString('es-ES', {
                                    weekday: 'long',
                                    day: 'numeric',
                                    month: 'short'
                                });
                            })();
                            const cupo = `${clase.ocupados}/${clase.capacidad}`;
                            const btnDisabled = !clase.disponible || clase.reservado ? '' : '';
                            const btnText = clase.reservado ? 'Cancelar' : (clase.disponible ? 'Reservar' : 'Llena');
                            const btnClass = clase.reservado ? 'btn-danger' : (clase.disponible ? 'btn-primary' : 'btn-secondary');

                            html += `
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title mb-1">${clase.class_name}</h6>
                                <p class="text-muted small mb-2">${clase.instructor}</p>
                                <p class="mb-1"><strong>${fechaFormat}</strong></p>
                                <p class="mb-2">${clase.start_time} - ${clase.end_time}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <small class="text-muted">${cupo} cupos</small>
                                    <button class="btn ${btnClass} btn-sm ${clase.reservado ? 'cancelar-btn' : 'reservar-btn'}"
                                            ${clase.reservado
                                    ? `data-booking-id="${clase.booking_id}" data-fecha="${clase.fecha}" data-hora="${clase.start_time}"`
                                    : `data-schedule="${clase.schedule_id}" data-fecha="${clase.fecha}"`
                                }
                                            ${btnDisabled}>
                                        ${btnText}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                        });
                        contenedor.html(html);

                        // Vincular evento de cancelación
                        $('.cancelar-btn').off('click').on('click', function () {
                            const bookingId = $(this).data('booking-id');
                            const fecha = $(this).data('fecha');
                            const hora = $(this).data('hora');
                            cancelarClase(bookingId, fecha, hora);
                        });
                    }
                }
            });
        }

        function cancelarClase(bookingId, fechaClaseStr, horaClaseStr) {
            // Convertir a Date
            const fechaClase = new Date(fechaClaseStr + 'T' + horaClaseStr);
            const ahora = new Date();

            // Si ya pasó
            if (ahora > fechaClase) {
                Swal.fire('Clase finalizada', 'No puedes cancelar una clase que ya ha ocurrido.', 'info');
                return;
            }

            // Determinar deadline
            const horaClase = fechaClase.getHours();
            let deadline;
            if (horaClase < 12) {
                const diaAnterior = new Date(fechaClase);
                diaAnterior.setDate(fechaClase.getDate() - 1);
                diaAnterior.setHours(19, 0, 0, 0);
                deadline = diaAnterior;
            } else {
                deadline = new Date(fechaClase.getTime() - 4 * 60 * 60 * 1000);
            }

            const puedeCancelarA_tiempo = ahora <= deadline;
            const mensaje = puedeCancelarA_tiempo
                ? '<small class="text-success">✅ Cancelación a tiempo: recuperarás 1 clase.</small>'
                : '<small class="text-danger">⚠️ Cancelación tardía: no se recupera la clase.</small>';

            Swal.fire({
                title: '¿Cancelar esta clase?',
                html: `
            <strong>Clase: ${fechaClaseStr}</strong><br>
            ${fechaClase.toLocaleDateString('es-ES', {
                    weekday: 'long', day: 'numeric', month: 'short'
                })}<br>
            ${fechaClase.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
            ${mensaje}
        `,
                input: 'text',
                inputLabel: 'Motivo (opcional)',
                inputPlaceholder: 'Ej: imprevisto, enfermedad...',
                showCancelButton: true,
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'Cerrar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('barre/clase/cancelarReserva') ?>',
                        type: 'POST',
                        data: {
                            booking_id: bookingId,
                            reason: result.value || ''
                        },
                        success: function (res) {
                            if (res.status) {
                                Swal.fire('Éxito', res.message, 'success');
                                cargarProximasClases();
                                if (window.calendar) {
                                    window.calendar.refetchEvents();
                                }
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'No se pudo cancelar.', 'error');
                        }
                    });
                }
            });
        }

        // Cargar al inicio
        if (document.body.dataset.page === 'mis_clases_barre') {
            document.addEventListener('DOMContentLoaded', function () {
                cargarProximasClases();
            });
        }
    }

    if (document.body.dataset.page === 'cliente_clases') {
        function iniciarCalendario() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                slotMinTime: "08:00:00",
                slotMaxTime: "21:00:00",
                weekends: true,
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: {
                    url: '<?= base_url('barre/clase/disponibles') ?>',
                    method: 'GET',
                    extraParams: {
                        // JWT se envía en headers (asegúrate de que tu filtro Auth lo inyecte)
                    }
                },
                eventClick: function (info) {
                    const event = info.event;
                    const props = event.extendedProps;

                    // Si el usuario ya reservó esta clase
                    if (props.isReserved && props.booking_id) {
                        const ahora = new Date();
                        const fechaClase = new Date(event.start);

                        // Si ya pasó, solo informar
                        if (ahora > fechaClase) {
                            Swal.fire('Clase finalizada', 'Esta clase ya ha ocurrido.', 'info');
                            return;
                        }

                        // Determinar deadline de cancelación
                        const horaClase = fechaClase.getHours();
                        let deadline;
                        if (horaClase < 12) {
                            // Clase mañana: límite = 7 PM día anterior
                            const diaAnterior = new Date(fechaClase);
                            diaAnterior.setDate(fechaClase.getDate() - 1);
                            diaAnterior.setHours(19, 0, 0, 0);
                            deadline = diaAnterior;
                        } else {
                            // Clase tarde: límite = 4 horas antes
                            deadline = new Date(fechaClase.getTime() - 4 * 60 * 60 * 1000);
                        }

                        const puedeCancelarA_tiempo = ahora <= deadline;
                        const mensaje = puedeCancelarA_tiempo
                            ? '<small class="text-success">✅ Cancelación a tiempo: recuperarás 1 clase.</small>'
                            : '<small class="text-danger">⚠️ Cancelación tardía: no se recupera la clase.</small>';

                        Swal.fire({
                            title: '¿Cancelar esta clase?',
                            html: `
                <strong>${event.title}</strong><br>
                ${fechaClase.toLocaleDateString('es-ES', {
                                weekday: 'long', day: 'numeric', month: 'short'
                            })}<br>
                ${fechaClase.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
                ${mensaje}
            `,
                            input: 'text',
                            inputLabel: 'Motivo (opcional)',
                            inputPlaceholder: 'Ej: imprevisto, enfermedad...',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, cancelar',
                            cancelButtonText: 'Cerrar',
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: '<?= base_url('barre/clase/cancelarReserva') ?>',
                                    type: 'POST',
                                    data: {
                                        booking_id: props.booking_id,
                                        reason: result.value || ''
                                    },
                                    success: function (res) {
                                        if (res.status) {
                                            Swal.fire('Éxito', res.message, 'success');
                                            calendar.refetchEvents();
                                            if (typeof cargarProximasClases === 'function') {
                                                cargarProximasClases();
                                            }
                                        } else {
                                            Swal.fire('Error', res.message, 'error');
                                        }
                                    },
                                    error: function () {
                                        Swal.fire('Error', 'No se pudo cancelar.', 'error');
                                    }
                                });
                            }
                        });
                        return;
                    }

                    // Si NO está reservada → flujo de reserva normal
                    if (props.isFull) {
                        Swal.fire('Clase llena', 'No hay cupos disponibles.', 'warning');
                        return;
                    }

                    Swal.fire({
                        title: '¿Reservar esta clase?',
                        html: `
            <strong>${event.title}</strong><br>
            ${event.start.toLocaleDateString('es-ES', {
                            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
                        })}<br>
            ${event.start.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
            – 
            ${event.end.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, reservar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '<?= base_url('barre/clase/reservar') ?>',
                                type: 'POST',
                                data: {
                                    schedule_id: event.id,
                                    booking_date: event.start.toISOString().split('T')[0]
                                },
                                success: function (res) {
                                    if (res.status) {
                                        Swal.fire('¡Reservado!', res.message, 'success');
                                        calendar.refetchEvents();
                                        if (typeof cargarProximasClases === 'function') {
                                            cargarProximasClases();
                                        }
                                    } else {
                                        Swal.fire('Error', res.message, 'error');
                                    }
                                },
                                error: function () {
                                    Swal.fire('Error', 'No se pudo conectar.', 'error');
                                }
                            });
                        }
                    });
                },
                dateClick: function (info) {
                    // No hacer nada (o mostrar mensaje: "Selecciona una clase disponible")
                },
                // Mejorar accesibilidad en móviles
                height: 'auto',
                expandRows: true
            });

            calendar.render();
            window.calendar = calendar; // para poder refrescar desde fuera
        }

        function cargarProximasClases() {
            $.ajax({
                url: '<?= base_url('barre/clase/proximas') ?>',
                method: 'GET',
                success: function (res) {
                    if (res.status) {
                        const contenedor = $('#contenedorClases');
                        if (res.data.length === 0) {
                            contenedor.html('<div class="col-12"><div class="alert alert-info">No hay clases disponibles en los próximos 7 días.</div></div>');
                            return;
                        }

                        let html = '';
                        res.data.forEach(clase => {
                            const fechaFormat = (() => {
                                const [year, month, day] = clase.fecha.split('-').map(Number);
                                const d = new Date(year, month - 1, day); // ¡Mes en JS es 0-11!
                                return d.toLocaleDateString('es-ES', {
                                    weekday: 'long',
                                    day: 'numeric',
                                    month: 'short'
                                });
                            })();
                            const cupo = `${clase.ocupados}/${clase.capacidad}`;
                            const btnDisabled = !clase.disponible || clase.reservado ? '' : '';
                            const btnText = clase.reservado ? 'Cancelar' : (clase.disponible ? 'Reservar' : 'Llena');
                            const btnClass = clase.reservado ? 'btn-danger' : (clase.disponible ? 'btn-primary' : 'btn-secondary');

                            html += `
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title mb-1">${clase.class_name}</h6>
                                <p class="text-muted small mb-2">${clase.instructor}</p>
                                <p class="mb-1"><strong>${fechaFormat}</strong></p>
                                <p class="mb-2">${clase.start_time} - ${clase.end_time}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <small class="text-muted">${cupo} cupos</small>
                                    <button class="btn ${btnClass} btn-sm ${clase.reservado ? 'cancelar-btn' : 'reservar-btn'}"
                                            ${clase.reservado
                                    ? `data-booking-id="${clase.booking_id}" data-fecha="${clase.fecha}" data-hora="${clase.start_time}"`
                                    : `data-schedule="${clase.schedule_id}" data-fecha="${clase.fecha}"`
                                }
                                            ${btnDisabled}>
                                        ${btnText}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                        });
                        contenedor.html(html);

                        // Vincular evento de reserva
                        $('.reservar-btn:not([disabled])').off('click').on('click', function () {
                            const scheduleId = $(this).data('schedule');
                            const fecha = $(this).data('fecha');
                            reservarClase(scheduleId, fecha);
                        });

                        // Vincular evento de cancelación
                        $('.cancelar-btn').off('click').on('click', function () {
                            const bookingId = $(this).data('booking-id');
                            const fecha = $(this).data('fecha');
                            const hora = $(this).data('hora');
                            cancelarClase(bookingId, fecha, hora);
                        });
                    }
                }
            });
        }

        function cancelarClase(bookingId, fechaClaseStr, horaClaseStr) {
            // Convertir a Date
            const fechaClase = new Date(fechaClaseStr + 'T' + horaClaseStr);
            const ahora = new Date();

            // Si ya pasó
            if (ahora > fechaClase) {
                Swal.fire('Clase finalizada', 'No puedes cancelar una clase que ya ha ocurrido.', 'info');
                return;
            }

            // Determinar deadline
            const horaClase = fechaClase.getHours();
            let deadline;
            if (horaClase < 12) {
                const diaAnterior = new Date(fechaClase);
                diaAnterior.setDate(fechaClase.getDate() - 1);
                diaAnterior.setHours(19, 0, 0, 0);
                deadline = diaAnterior;
            } else {
                deadline = new Date(fechaClase.getTime() - 4 * 60 * 60 * 1000);
            }

            const puedeCancelarA_tiempo = ahora <= deadline;
            const mensaje = puedeCancelarA_tiempo
                ? '<small class="text-success">✅ Cancelación a tiempo: recuperarás 1 clase.</small>'
                : '<small class="text-danger">⚠️ Cancelación tardía: no se recupera la clase.</small>';

            Swal.fire({
                title: '¿Cancelar esta clase?',
                html: `
            <strong>Clase: ${fechaClaseStr}</strong><br>
            ${fechaClase.toLocaleDateString('es-ES', {
                    weekday: 'long', day: 'numeric', month: 'short'
                })}<br>
            ${fechaClase.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
            ${mensaje}
        `,
                input: 'text',
                inputLabel: 'Motivo (opcional)',
                inputPlaceholder: 'Ej: imprevisto, enfermedad...',
                showCancelButton: true,
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'Cerrar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('barre/clase/cancelarReserva') ?>',
                        type: 'POST',
                        data: {
                            booking_id: bookingId,
                            reason: result.value || ''
                        },
                        success: function (res) {
                            if (res.status) {
                                Swal.fire('Éxito', res.message, 'success');
                                cargarProximasClases();
                                if (window.calendar) {
                                    window.calendar.refetchEvents();
                                }
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'No se pudo cancelar.', 'error');
                        }
                    });
                }
            });
        }

        function reservarClase(scheduleId, fecha) {
            Swal.fire({
                title: '¿Confirmar reserva?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, reservar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('barre/clase/reservar') ?>',
                        type: 'POST',
                        data: {
                            schedule_id: scheduleId,
                            booking_date: fecha
                        },
                        success: function (res) {
                            if (res.status) {
                                Swal.fire('¡Reservado!', res.message, 'success');
                                cargarProximasClases(); // Actualizar lista
                                // Opcional: actualizar calendario si está abierto
                                if (window.calendar) {
                                    window.calendar.refetchEvents();
                                }
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'No se pudo conectar.', 'error');
                        }
                    });
                }
            });
        }

        // Cargar al inicio
        if (document.body.dataset.page === 'cliente_clases') {
            document.addEventListener('DOMContentLoaded', function () {
                cargarProximasClases();

                // Tu código de FullCalendar (solo se inicializa si se abre la pestaña)
                let calendarIniciado = false;
                $('#calendario-tab').on('shown.bs.tab', function () {
                    if (!calendarIniciado) {
                        iniciarCalendario();
                        calendarIniciado = true;
                    }
                });
            });
        }
    }

    if (document.body.dataset.page === 'gestionar_caja') {
        $(document).ready(function () {
            let cajaActiva = null;

            // Cargar datos iniciales
            cargarCajaSeleccionada();
            cargarResumenDia();
            cargarHistorialMovimientos();
            cargarHistorialCompleto();
            cargarHistorialVentasHoy();

            // === Botón: Seleccionar Caja ===
            $('#btnSeleccionarCaja').on('click', function () {
                cargarListaCajas();
                $('#modalSeleccionarCaja').modal('show');
            });

            // === Abrir Caja ===
            $('#btnAbrirCaja').on('click', function () {
                if (!cajaActiva) {
                    Swal.fire('Error', 'Selecciona una caja primero.', 'error');
                    return;
                }
                $('#modalAbrirCaja').modal('show');
            });

            $('#formAbrirCaja').on('submit', function (e) {
                e.preventDefault();
                const initialAmount = $('input[name="initial_amount"]').val();
                if (!initialAmount || parseFloat(initialAmount) < 0) {
                    Swal.fire('Error', 'Ingresa un monto válido.', 'error');
                    return;
                }

                $.ajax({
                    url: '<?= base_url('caja/abrir') ?>',
                    type: 'POST',
                    data: {
                        register_id: cajaActiva.id,
                        initial_amount: initialAmount,
                        observations: $('textarea[name="observations"]').val()
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#modalAbrirCaja').modal('hide');
                            $('#formAbrirCaja')[0].reset();
                            cargarResumenDia();
                            cargarHistorialMovimientos();
                            cargarHistorialCompleto();
                        } else {
                            Swal.fire('Error', res.message || 'No se pudo abrir la caja.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
                    }
                });
            });

            // === Entregar Caja ===
            $('#btnEntregarCaja').on('click', function () {
                if (!cajaActiva) {
                    Swal.fire('Error', 'Selecciona una caja primero.', 'error');
                    return;
                }
                $('#tituloModalEntrega').text('Entregar Caja');
                $('#btnConfirmarEntrega').removeClass('btn-danger').addClass('btn-warning').text('Entregar');
                $('#modalEntregarCaja').modal('show');
            });

            // === Cerrar Caja ===
            $('#btnCerrarCaja').on('click', function () {
                if (!cajaActiva) {
                    Swal.fire('Error', 'Selecciona una caja primero.', 'error');
                    return;
                }
                $('#tituloModalEntrega').text('Cerrar Caja');
                $('#btnConfirmarEntrega').removeClass('btn-warning').addClass('btn-danger').text('Cerrar');
                $('#modalEntregarCaja').modal('show');
            });

            $('#formEntregarCaja').on('submit', function (e) {
                e.preventDefault();
                const currentBalance = $('input[name="current_balance"]').val();
                const isCierre = $('#btnConfirmarEntrega').hasClass('btn-danger');

                if (!currentBalance || parseFloat(currentBalance) < 0) {
                    Swal.fire('Error', 'Ingresa un monto válido.', 'error');
                    return;
                }

                const url = isCierre ? '<?= base_url('caja/cerrar') ?>' : '<?= base_url('caja/entregar') ?>';

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        register_id: cajaActiva.id,
                        current_balance: currentBalance,
                        observations: $('textarea[name="observations"]').val()
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#modalEntregarCaja').modal('hide');
                            $('#formEntregarCaja')[0].reset();
                            cargarResumenDia();
                            cargarHistorialMovimientos();
                            cargarHistorialCompleto();
                        } else {
                            Swal.fire('Error', res.message || 'No se pudo completar la acción.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
                    }
                });
            });

            // === Funciones auxiliares ===
            function cargarCajaSeleccionada() {
                const caja = localStorage.getItem('cajaActiva');
                if (caja) {
                    cajaActiva = JSON.parse(caja);
                    actualizarCajaActiva(cajaActiva.nombre, cajaActiva.ubicacion);
                    habilitarBotones(true);
                } else {
                    habilitarBotones(false);
                }
            }

            function actualizarCajaActiva(nombre, ubicacion) {
                let ubicacionHtml = ubicacion ? `<br><small>Ubicación: ${ubicacion}</small>` : '';
                $('#cajaActivaInfo').html(`<strong>${nombre}</strong>${ubicacionHtml}`);
            }

            function habilitarBotones(habilitar) {
                $('#btnAbrirCaja, #btnEntregarCaja, #btnCerrarCaja').prop('disabled', !habilitar);
            }

            function cargarListaCajas() {
                $.get('<?= base_url('caja/listar-cajas') ?>', function (res) {
                    if (res.status && res.data) {
                        const list = $('#listaCajas');
                        if (res.data.length === 0) {
                            list.html('<div class="list-group-item text-muted">No hay cajas disponibles.</div>');
                        } else {
                            list.html(res.data.map(caja => `
                            <a href="#" class="list-group-item list-group-item-action"
                               onclick="seleccionarCaja(${caja.register_id}, '${caja.name.replace(/'/g, "\\'")}', '${(caja.location || '').replace(/'/g, "\\'")}')">
                                ${caja.name}
                                ${caja.location ? `<br><small class="text-muted">${caja.location}</small>` : ''}
                            </a>
                        `).join(''));
                        }
                    }
                });
            }

            function cargarResumenDia() {
                $.get('<?= base_url('caja/resumen-dia') ?>', function (res) {
                    if (res.status && res.data) {
                        // Total ventas
                        $('#totalVentas').text(res.data.total_ventas || 0);

                        // Función auxiliar para formatear montos
                        const formatearMonto = (monto) => {
                            return monto > 0
                                ? '$' + parseFloat(monto).toLocaleString('es-CO', { minimumFractionDigits: 0 })
                                : '$0';
                        };

                        // Actualizar todos los montos
                        $('#totalEfectivo').text(formatearMonto(res.data.efectivo));
                        $('#totalMercadoPago').text(formatearMonto(res.data.mercado_pago));
                        $('#totalDatafono').text(formatearMonto(res.data.datafono));
                        $('#totalBancolombiaMumeBarre').text(formatearMonto(res.data.bancolombia_mumebarre));
                        $('#totalBancolombiaCasaMume').text(formatearMonto(res.data.bancolombia_casamume));
                        $('#totalCortesia').text(formatearMonto(res.data.cortesia));
                        $('#totalTarjetaRegalo').text(formatearMonto(res.data.tarjeta_regalo));
                    }
                });
            }

            function cargarHistorialMovimientos() {
                $.get('<?= base_url('caja/historial-movimientos') ?>', function (res) {
                    if (res.status && res.data) {
                        const list = $('#listaMovimientos');
                        if (res.data.length === 0) {
                            list.html('<li class="list-group-item text-muted">Sin movimientos hoy.</li>');
                        } else {
                            list.html(res.data.map(m => `
                            <li class="list-group-item">
                                <strong>${m.movement_type}</strong> por ${m.staff_name}
                                <br><small>${new Date(m.created_at).toLocaleTimeString()}</small>
                            </li>
                        `).join(''));
                        }
                    }
                });
            }

            function cargarHistorialCompleto() {
                $.get('<?= base_url('caja/historial-completo') ?>', function (res) {
                    if (res.status && res.data) {
                        const tbody = $('#tablaHistorialCaja tbody');
                        if (res.data.length === 0) {
                            tbody.html('<tr><td colspan="6" class="text-center">Sin movimientos hoy.</td></tr>');
                        } else {
                            tbody.html(res.data.map(m => `
                            <tr>
                                <td>${new Date(m.created_at).toLocaleTimeString()}</td>
                                <td>${m.movement_type}</td>
                                <td>${m.staff_name}</td>
                                <td>$${parseFloat(m.previous_balance).toLocaleString('es-CO')}</td>
                                <td>$${parseFloat(m.current_balance).toLocaleString('es-CO')}</td>
                                <td>${m.observations || '-'}</td>
                            </tr>
                        `).join(''));
                        }
                    }
                });
            }

            function cargarHistorialVentasHoy() {
                $.get('<?= base_url('caja/historial-ventas-hoy') ?>', function (res) {
                    if (res.status && res.data) {
                        const tbody = $('#tablaVentasHoy tbody');
                        if (res.data.length === 0) {
                            tbody.html('<tr><td colspan="5" class="text-center">Sin ventas hoy.</td></tr>');
                        } else {
                            tbody.html(res.data.map(v => `
                    <tr>
                        <td>${new Date(v.created_at).toLocaleTimeString()}</td>
                        <td>#${v.sale_id}</td>
                        <td>${v.seller_name}</td>
                        <td><span class="badge bg-secondary">${v.payment_method}</span></td>
                        <td>$${parseFloat(v.amount).toLocaleString('es-CO')}</td>
                    </tr>
                `).join(''));
                        }
                    }
                });
            }

            // Exponer función global para seleccionar caja
            window.seleccionarCaja = function (id, nombre, ubicacion) {
                cajaActiva = { id, nombre, ubicacion };
                localStorage.setItem('cajaActiva', JSON.stringify(cajaActiva));
                actualizarCajaActiva(nombre, ubicacion);
                habilitarBotones(true);
                $('#modalSeleccionarCaja').modal('hide');
            };
        });
    }

    if (document.body.dataset.page === 'clases_instructores') {
        // Cargar al inicio (en la vista del instructor)
        document.addEventListener('DOMContentLoaded', function () {
            cargarClasesInstructor();
        });

        function cargarClasesInstructor() {
            $.ajax({
                url: '<?= base_url('barre/instructor/misClases') ?>',
                method: 'GET',
                success: function (res) {
                    const contenedor = $('#contenedorClasesInstructor');
                    if (!res.status || res.data.length === 0) {
                        contenedor.html('<div class="col-12"><div class="alert alert-info">No tienes clases programadas en los próximos 7 días.</div></div>');
                        return;
                    }

                    let html = '';
                    res.data.forEach(clase => {
                        const cupo = `${clase.asistentes_count}/${clase.capacidad}`;
                        const bgColor = clase.asistentes_count === 0 ? 'bg-light' : 'bg-success text-white';

                        html += `
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm ${bgColor}">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-1">${clase.class_name}</h6>
                            <p class="mb-1"><strong>${clase.fecha_format}</strong></p>
                            <p class="mb-2">${clase.start_time} - ${clase.end_time}</p>
                        </div>
                    </div>
                </div>`;
                    });
                    contenedor.html(html);

                }
            });
        }


    }

    if (document.body.dataset.page === 'agendar_clases_barre') {
        $('#btnBuscarCliente').on('click', function () {
            const query = $('#buscadorCliente').val().trim();
            if (!query) return;

            $.post('<?= base_url('barre/reservas/buscarCliente') ?>', { query }, function (res) {
                if (res.status) {
                    $('#nombreCliente').text(res.cliente.full_name);
                    $('#saldoClases').text(res.saldo);
                    $('#panelCliente').show();

                    if (res.saldo > 0) {
                        // Mostrar clases disponibles
                        $('#accionesCliente').html('');
                        $('#contenedorClasesVendedor').show();
                        cargarClasesParaCliente(res.cliente.user_token);
                    } else {
                        // Mostrar botón para vender
                        $('#accionesCliente').html(`
                    <a href="<?= base_url('billetera/recargar-cliente') ?>" 
                       class="btn btn-primary">Vender paquete</a>
                `);
                        $('#contenedorClasesVendedor').hide().html('');
                    }
                } else {
                    Swal.fire('No encontrado', res.message, 'warning');
                    $('#panelCliente, #contenedorClasesVendedor').hide();
                }
            });
        });

        function cargarClasesParaCliente(clienteToken) {
            $.ajax({
                url: '<?= base_url('barre/clase/proximas') ?>',
                method: 'GET',
                data: { cliente_token: clienteToken }, // ← clave
                success: function (res) {
                    const contenedor = $('#contenedorClasesVendedor');
                    if (!res.status || res.data.length === 0) {
                        contenedor.html('<div class="col-12"><div class="alert alert-info">No hay clases disponibles en los próximos 7 días.</div></div>');
                        return;
                    }

                    let html = '';
                    res.data.forEach(clase => {
                        // Parsear manualmente para evitar interpretación UTC
                        const [year, month, day] = clase.fecha.split('-').map(Number);
                        const fechaLocal = new Date(year, month - 1, day); // Meses en JS: 0 = enero
                        const fechaFormat = fechaLocal.toLocaleDateString('es-ES', {
                            weekday: 'long',
                            day: 'numeric',
                            month: 'short'
                        });
                        const cupo = `${clase.ocupados}/${clase.capacidad}`;
                        const btnDisabled = !clase.disponible ? 'disabled' : '';
                        const btnText = clase.disponible ? 'Agendar' : 'Llena';
                        const btnClass = clase.disponible ? 'btn-success' : 'btn-secondary';

                        html += `
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-1">${clase.class_name}</h6>
                            <p class="text-muted small mb-2">${clase.instructor}</p>
                            <p class="mb-1"><strong>${fechaFormat}</strong></p>
                            <p class="mb-2">${clase.start_time} - ${clase.end_time}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <small class="text-muted">${cupo} cupos</small>
                                <button class="btn ${btnClass} btn-sm agendar-btn" 
                                        data-schedule="${clase.schedule_id}" 
                                        data-fecha="${clase.fecha}"
                                        data-cliente="${clienteToken}"
                                        ${btnDisabled}>
                                    ${btnText}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;
                    });
                    contenedor.html(html);

                    // Evento de agendamiento
                    $('.agendar-btn:not([disabled])').off('click').on('click', function () {
                        const scheduleId = $(this).data('schedule');
                        const fecha = $(this).data('fecha');
                        const clienteToken = $(this).data('cliente');
                        agendarParaCliente(scheduleId, fecha, clienteToken);
                    });
                }
            });
        }

        function agendarParaCliente(scheduleId, fecha, clienteToken) {
            Swal.fire({
                title: '¿Confirmar agendamiento?',
                text: 'La clase se reservará en nombre del cliente.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, agendar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('barre/clase/reservar') ?>',
                        type: 'POST',
                        data: {
                            schedule_id: scheduleId,
                            booking_date: fecha,
                            cliente_token: clienteToken // ← el vendedor agenda para otro
                        },
                        success: function (res) {
                            if (res.status) {
                                Swal.fire('¡Agendado!', 'Clase reservada exitosamente.', 'success');
                                // Recargar las clases para actualizar cupos
                                cargarClasesParaCliente(clienteToken);
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error', 'No se pudo conectar.', 'error');
                        }
                    });
                }
            });
        }
    }

    if (document.body.dataset.page === 'transferencias_pendientes') {
        $(document).ready(function () {
            if ($.fn.DataTable.isDataTable('#tablaTransferencias')) {
                $('#tablaTransferencias').DataTable().destroy();
            }
            $('#tablaTransferencias').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?= base_url('billetera/transferencias/listado') ?>',
                    type: 'POST'
                },
                columns: [
                    { data: 'full_name' },
                    { data: 'service_name' },
                    { data: 'amount' },
                    { data: 'payment_date' },
                    {
                        data: 'file_path',
                        render: function (data) {
                            const ext = data.split('.').pop().toLowerCase();
                            if (['jpg', 'jpeg', 'png'].includes(ext)) {
                                return `<button class="btn btn-sm btn-outline-primary ver-comprobante" data-path="<?= base_url('/') ?>${data}">
                                <i class="ti ti-eye"></i> Ver imagen
                            </button>`;
                            } else if (ext === 'pdf') {
                                return `<button class="btn btn-sm btn-outline-primary ver-comprobante" data-path="<?= base_url('/') ?>${data}">
                                <i class="ti ti-file-text"></i> Ver PDF
                            </button>`;
                            }
                            return 'N/A';
                        }
                    },
                    {
                        data: 'payment_id',
                        render: function (data) {
                            return `
            <button class="btn btn-success btn-sm aprobar-transferencia" data-id="${data}">
                <i class="ti ti-check"></i> Aprobar
            </button>
            <button class="btn btn-danger btn-sm rechazar-transferencia" data-id="${data}">
                <i class="ti ti-x"></i> Rechazar
            </button>
        `;
                        }
                    }
                ],
                language: {
                    // ... tus textos en español ...
                }
            });

            // Ver comprobante
            $('#tablaTransferencias').on('click', '.ver-comprobante', function () {
                const path = $(this).data('path');
                const ext = path.split('.').pop().toLowerCase();
                const $img = $('#imgComprobante');
                const $pdf = $('#pdfComprobante');

                if (['jpg', 'jpeg', 'png'].includes(ext)) {
                    $img.attr('src', path).show();
                    $pdf.hide();
                } else if (ext === 'pdf') {
                    $pdf.attr('src', path).show();
                    $img.hide();
                }
                $('#modalComprobante').modal('show');
            });

            // Rechazar transferencia
            $('#tablaTransferencias').on('click', '.rechazar-transferencia', function () {
                const paymentId = $(this).data('id');
                Swal.fire({
                    title: '¿Rechazar pago?',
                    text: 'El usuario NO recibirá el paquete.',
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, rechazar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#d33'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('billetera/transferencias/rechazar') ?>',
                            type: 'POST',
                            data: { payment_id: paymentId },
                            dataType: 'json',
                            success: function (res) {
                                if (res.status) {
                                    Swal.fire('Rechazado', res.message, 'success');
                                    $('#tablaTransferencias').DataTable().ajax.reload();
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
                            }
                        });
                    }
                });
            });

            // Aprobar transferencia
            $('#tablaTransferencias').on('click', '.aprobar-transferencia', function () {
                const paymentId = $(this).data('id');
                const caja = localStorage.getItem('cajaActiva');
                let cajaId = null;

                if (caja) {
                    try {
                        const cajaObj = JSON.parse(caja);
                        cajaId = cajaObj.id || null;
                    } catch (e) {
                        console.warn('Error al parsear cajaActiva', e);
                    }
                }

                if (!cajaId) {
                    Swal.fire('Atención', 'No hay una caja activa seleccionada. Seleccione una caja primero.', 'warning');
                    return;
                }
                Swal.fire({
                    title: '¿Aprobar pago?',
                    text: 'Una vez aprobado, se asignará el paquete al usuario.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, aprobar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('billetera/transferencias/aprobar') ?>',
                            type: 'POST',
                            data: { payment_id: paymentId, caja_id: cajaId },
                            dataType: 'json',
                            success: function (res) {
                                if (res.status) {
                                    Swal.fire('¡Aprobado!', res.message, 'success');
                                    $('#tablaTransferencias').DataTable().ajax.reload();
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }
                            },
                            error: function () {
                                Swal.fire('Error', 'No se pudo conectar al servidor.', 'error');
                            }
                        });
                    }
                });
            });

            // === Funciones auxiliares ===
            function cargarCajaSeleccionada() {
                const caja = localStorage.getItem('cajaActiva');
                if (caja) {
                    cajaActiva = JSON.parse(caja);
                    actualizarCajaActiva(cajaActiva.nombre, cajaActiva.ubicacion);
                    habilitarBotones(true);
                } else {
                    habilitarBotones(false);
                }
            }
        });
    }

    if (document.body.dataset.page === 'gestionar_clases') {
        $(document).ready(function () {
            let cajaActiva = null;
            // Inicializar DataTable
            if ($.fn.DataTable.isDataTable('#tablaClases')) {
                $('#tablaClases').DataTable().destroy();
            }
            $('#tablaClases').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?= base_url('clases/listado') ?>',
                    type: 'POST'
                },
                columns: [
                    {
                        data: 'class_name',
                        render: function (data, type, row) {  // ← Añadir los 3 parámetros
                            let badge = '';
                            if (row.is_private) {
                                badge = '<span class="badge bg-warning ms-2">Privada</span>';
                            }
                            return data + badge;
                        }
                    },
                    {
                        data: 'class_date',
                        render: function (data) {
                            if (!data) return '';
                            // Asumimos que 'data' es "YYYY-MM-DD"
                            const [year, month, day] = data.split('-').map(Number);
                            const d = new Date(year, month - 1, day); // ¡Meses en JS van de 0 a 11!
                            return d.toLocaleDateString('es-ES', {
                                day: 'numeric',
                                month: 'short',
                                year: 'numeric'
                            }).replace('.', '');
                        }
                    },
                    {
                        data: null,
                        render: function (data, type, row) {
                            return `${row.start_time} - ${row.end_time}`;
                        }
                    },
                    {
                        data: null,
                        render: function (data, type, row) {
                            return `${row.ocupados} / ${row.capacidad}`;
                        }
                    },
                    {
                        data: 'schedule_id',
                        render: function (data, type, row) {
                            let buttons = `
                                <button class="btn btn-sm btn-outline-primary btn-editar" data-id="${data}">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-eliminar" data-id="${data}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            `;

                            // Botón para ver cliente asignado si es privada
                            if (row.is_private) {
                                buttons += `
                                    <button class="btn btn-sm btn-outline-info btn-ver-cliente" data-id="${data}" title="Ver cliente asignado">
                                        <i class="ti ti-user"></i>
                                    </button>
                                `;
                            }

                            return buttons;
                        }
                    }
                ],
                language: {
                    search: "Buscar:",
                    searchPlaceholder: "Clase, instructor...",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    paginate: {
                        previous: '<i class="ti ti-chevron-left"></i>',
                        next: '<i class="ti ti-chevron-right"></i>'
                    },
                    emptyTable: "No hay clases programadas",
                    processing: "Cargando..."
                }
            });

            // Cargar caja al iniciar
            cargarCajaSeleccionada();

            // Usar delegación para garantizar que funcione siempre
            $(document).on('click', '#btnCrearClases', function () {
                // Resetear formulario
                $('#formClase')[0].reset();
                $('#schedule_id').val('');
                $('#tituloModal').text('Crear Clase');

                // Cargar instructores y luego abrir
                cargarInstructores(null, () => {
                    const offcanvasEl = document.getElementById('offcanvasClase');
                    if (offcanvasEl) {
                        const offcanvas = new bootstrap.Offcanvas(offcanvasEl);
                        offcanvas.show();
                    } else {
                        console.error('Offcanvas #offcanvasClase no encontrado');
                    }
                });
            });

            // Toggle campos privados
            $('#is_private').on('change', function () {
                const isPrivate = $(this).is(':checked');

                if (isPrivate) {
                    // Recargar caja desde localStorage
                    const cajaStorage = localStorage.getItem('cajaActiva');
                    if (cajaStorage) {
                        try {
                            cajaActiva = JSON.parse(cajaStorage);
                        } catch (e) {
                            cajaActiva = null;
                        }
                    }

                    // Validar que haya caja activa
                    if (!cajaActiva) {
                        Swal.fire('Atención', 'No hay una caja activa seleccionada. Por favor, seleccione una caja primero para crear una clase privada.', 'warning');
                        $(this).prop('checked', false);
                        return;
                    }

                    // Forzar capacidad = 1 para privadas
                    $('input[name="capacity"]').val('1').prop('readonly', true);
                    $('.privada-section').show();

                    // Cargar lista de clientes
                    cargarClientes();
                    // Cargar cajas (aunque ya está seleccionada una)
                    cargarCajasAbiertas(cajaActiva.id);
                } else {
                    $('input[name="capacity"]').val('14').prop('readonly', false);
                    $('.privada-section').hide();
                }
            });

            // Editar
            $('#tablaClases').on('click', '.btn-editar', function () {
                const id = $(this).data('id');
                $.ajax({
                    url: `<?= base_url('clases/detalle/') ?>${id}`,
                    type: 'GET',
                    success: function (res) {
                        if (res.status && res.data) {
                            const c = res.data;
                            $('#schedule_id').val(c.schedule_id);
                            $('input[name="class_name"]').val(c.class_name);
                            $('input[name="class_date"]').val(c.class_date);
                            $('input[name="start_time"]').val(c.start_time);
                            $('input[name="end_time"]').val(c.end_time);
                            $('select[name="instructor_id"]').val(c.instructor_id || '');

                            // Manejar campos privados
                            const isPrivate = c.is_private == 1;
                            $('#is_private').prop('checked', isPrivate);

                            if (isPrivate) {
                                $('input[name="capacity"]').val('1').prop('readonly', true);
                                $('.privada-section').show();
                                $('input[name="price"]').val(c.price || '');

                                cargarCajasAbiertas();

                                // Cargar clientes y seleccionar el actual
                                cargarClientes(c.assigned_client_token, () => {
                                    $('#tituloModal').text('Editar Clase Privada');
                                    $('#offcanvasClase').offcanvas('show');
                                });
                            } else {
                                $('input[name="capacity"]').val(c.capacity || '14').prop('readonly', false);
                                $('.privada-section').hide();
                                $('#tituloModal').text('Editar Clase');
                                $('#offcanvasClase').offcanvas('show');
                            }

                            cargarInstructores(c.instructor_id);
                        } else {
                            Swal.fire('Error', res.message || 'No se pudo cargar la clase', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Error de conexión al cargar la clase', 'error');
                    }
                });
            });

            // Eliminar
            $('#tablaClases').on('click', '.btn-eliminar', function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: '¿Eliminar clase?',
                    text: "Esta acción no se puede deshacer.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('clases/eliminar') ?>',
                            type: 'POST',
                            data: { schedule_id: id },
                            success: function (res) {
                                if (res.status) {
                                    Swal.fire('¡Eliminada!', res.message, 'success');
                                    $('#tablaClases').DataTable().ajax.reload();
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }
                            }
                        });
                    }
                });
            });

            // Guardar - Detectar si es privada y enviar al endpoint adecuado
            $('#formClase').on('submit', function (e) {
                e.preventDefault();

                const isPrivate = $('#is_private').is(':checked');
                const scheduleId = $('#schedule_id').val();

                // Validar caja activa para clases privadas
                if (isPrivate) {
                    // Recargar caja desde localStorage (por si cambió)
                    const cajaStorage = localStorage.getItem('cajaActiva');
                    if (cajaStorage) {
                        try {
                            cajaActiva = JSON.parse(cajaStorage);
                        } catch (e) {
                            cajaActiva = null;
                        }
                    }

                    if (!cajaActiva) {
                        Swal.fire('Atención', 'No hay una caja activa seleccionada. Por favor, seleccione una caja primero para crear una clase privada.', 'warning');
                        return;
                    }
                }

                let url, formData;

                if (isPrivate) {
                    // Clase privada → endpoint específico
                    url = '<?= base_url('clases/crear-clase-privada') ?>';
                    formData = {
                        class_name: $('input[name="class_name"]').val(),
                        class_date: $('input[name="class_date"]').val(),
                        start_time: $('input[name="start_time"]').val(),
                        end_time: $('input[name="end_time"]').val(),
                        instructor_id: $('select[name="instructor_id"]').val(),
                        assigned_client_token: $('#assigned_client_token').val(),
                        price: $('input[name="price"]').val(),
                        payment_method_id: $('select[name="payment_method_id"]').val(),
                        register_id: cajaActiva.id
                    };
                } else {
                    // Clase normal → endpoint guardar
                    url = '<?= base_url('clases/guardar') ?>';
                    formData = $(this).serialize();
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('¡Éxito!', res.message, 'success');
                            $('#offcanvasClase').offcanvas('hide');
                            $('#tablaClases').DataTable().ajax.reload();
                        } else {
                            let msg = '';
                            if (res.errors) {
                                msg = '<ul>';
                                $.each(res.errors, function (k, v) {
                                    msg += `<li>${v}</li>`;
                                });
                                msg += '</ul>';
                            } else {
                                msg = res.message;
                            }
                            Swal.fire('Error', msg, 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'Error de conexión al guardar', 'error');
                    }
                });
            });

            // Ver cliente asignado
            $('#tablaClases').on('click', '.btn-ver-cliente', function () {
                const id = $(this).data('id');
                $.ajax({
                    url: `<?= base_url('clases/detalle/') ?>${id}`,
                    type: 'GET',
                    success: function (res) {
                        if (res.status && res.data) {
                            const c = res.data;
                            if (c.assigned_client_token) {
                                // Obtener datos del cliente
                                $.ajax({
                                    url: `<?= base_url('clientes/detalle/') ?>${c.assigned_client_token}`,
                                    type: 'GET',
                                    success: function (clientRes) {
                                        if (clientRes.status) {
                                            const cliente = clientRes.data;
                                            Swal.fire({
                                                title: 'Cliente Asignado',
                                                html: `
                                        <div style="text-align: left;">
                                            <p><strong>Nombre:</strong> ${cliente.full_name}</p>
                                            <p><strong>Email:</strong> ${cliente.email}</p>
                                            <p><strong>Teléfono:</strong> ${cliente.phone || 'No registrado'}</p>
                                            <p><strong>Precio:</strong> $${c.price}</p>
                                            <p><strong>Estado pago:</strong> ${c.is_paid ? 'Pagado' : 'Pendiente'}</p>
                                        </div>
                                    `,
                                                icon: 'info'
                                            });
                                        }
                                    }
                                });
                            }
                        }
                    }
                });
            });

            // Auto-calcular end_time al cambiar start_time
            $('input[name="start_time"]').on('change', function () {
                const startTime = $(this).val();
                if (!startTime) return;

                // Convertir a minutos desde medianoche
                const [hours, minutes] = startTime.split(':').map(Number);
                let totalMinutes = hours * 60 + minutes + 60; // +60 minutos = 1 hora

                // Manejar día siguiente (opcional, pero raro en clases)
                if (totalMinutes >= 24 * 60) {
                    totalMinutes = 23 * 60 + 59; // máximo 23:59
                }

                // Formatear de vuelta a HH:mm
                const newHours = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
                const newMinutes = String(totalMinutes % 60).padStart(2, '0');
                const endTime = `${newHours}:${newMinutes}`;

                $('input[name="end_time"]').val(endTime);
            });

            function cargarCajaSeleccionada() {
                const caja = localStorage.getItem('cajaActiva');
                if (caja) {
                    try {
                        cajaActiva = JSON.parse(caja);
                        console.log('Caja activa cargada:', cajaActiva);
                    } catch (e) {
                        console.warn('Error al parsear cajaActiva', e);
                        cajaActiva = null;
                    }
                } else {
                    console.log('No hay caja activa seleccionada');
                    cajaActiva = null;
                }
            }

            // Cargar instructores
            function cargarInstructores(selectedId = null, callback) {
                $.ajax({
                    url: '<?= base_url('clases/instructores') ?>',
                    type: 'POST',
                    success: function (res) {
                        if (res.status) {
                            const $select = $('select[name="instructor_id"]');
                            $select.empty().append('<option value="">Seleccionar...</option>');
                            res.instructores.forEach(i => {
                                const selected = (i.staff_id == selectedId) ? 'selected' : '';
                                $select.append(`<option value="${i.staff_id}" ${selected}>${i.full_name}</option>`);
                            });
                            if (callback) callback();
                        }
                    }
                });
            }

            // Variable global para el select de clientes
            let tomSelectClientes = null;

            // Función para cargar clientes
            function cargarClientes(selectedToken = null) {
                $.ajax({
                    url: '<?= base_url('clientes/listado-select') ?>',  // ← Endpoint nuevo
                    type: 'POST',
                    beforeSend: function () {
                        // Mostrar loading si quieres
                    },
                    success: function (res) {
                        if (res.status) {
                            // Formatear para Tom Select
                            const options = res.clientes.map(cliente => ({
                                value: cliente.user_token,
                                text: `${cliente.full_name}`,
                                email: cliente.email,
                                phone: cliente.phone
                            }));

                            // Si ya existe, destruirlo
                            if (tomSelectClientes) {
                                tomSelectClientes.destroy();
                            }

                            // Crear Tom Select
                            tomSelectClientes = new TomSelect('#assigned_client_token', {
                                valueField: 'value',
                                labelField: 'text',
                                searchField: ['text', 'phone'],
                                placeholder: 'Buscar cliente por nombre o teléfono...',
                                options: options,
                                create: false,
                                sortField: {
                                    field: 'text',
                                    direction: 'asc'
                                },
                                render: {
                                    option: function (item, escape) {
                                        return `<div class="py-1 px-2">
                                <strong>${escape(item.text)}</strong>
                                <div class="small text-muted">${escape(item.email)}</div>
                                ${item.phone ? `<div class="small text-muted">📱 ${escape(item.phone)}</div>` : ''}
                            </div>`;
                                    },
                                    item: function (item, escape) {
                                        return `<div>${escape(item.text)}</div>`;
                                    },
                                    no_results: function (data, escape) {
                                        return `<div class="text-center py-2 text-muted">
                                <i class="ti ti-search-off fs-4 d-block mb-1"></i>
                                No se encontraron clientes
                            </div>`;
                                    }
                                },
                                plugins: {
                                    dropdown_input: {}  // Permite buscar al hacer clic
                                }
                            });

                            // Seleccionar valor si existe
                            if (selectedToken) {
                                tomSelectClientes.setValue(selectedToken);
                            }
                        } else {
                            Swal.fire('Error', res.message || 'No se pudieron cargar los clientes', 'error');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error cargando clientes:', error);
                        Swal.fire('Error', 'Error de conexión al cargar los clientes', 'error');
                    }
                });
            }

            function cargarCajasAbiertas(selectedId = null) {
                $.ajax({
                    url: '<?= base_url('caja/cajas-abiertas') ?>',
                    type: 'POST',
                    success: function (res) {
                        if (res.status) {
                            const $select = $('select[name="register_id"]');
                            $select.empty();
                            // Si hay cajas abiertas, mostrarlas
                            if (res.cajas_abiertas && res.cajas_abiertas.length > 0) {
                                res.cajas_abiertas.forEach(caja => {
                                    const selected = (caja.register_id == selectedId) ? 'selected' : '';
                                    $select.append(`<option value="${caja.register_id}" ${selected}>${caja.name} - ${caja.location}</option>`);
                                });
                            } else {
                                $select.append('<option value="">No hay cajas abiertas hoy</option>');

                                if (res.todas_cajas && res.todas_cajas.length > 0) {
                                    $select.append('<optgroup label="Cajas disponibles">');
                                    res.todas_cajas.forEach(caja => {
                                        $select.append(`<option value="${caja.register_id}">${caja.name} - ${caja.location}</option>`);
                                    });
                                    $select.append('</optgroup>');
                                }
                            }
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire('Error', 'Error de conexión al cargar las cajas abiertas', 'error');
                    }
                })
            }
        });
    }

    if (document.body.dataset.page === 'salon_gestionar_productos') {
        function initTablaProductos() {
            if ($.fn.DataTable.isDataTable('#tablaProductos')) {
                $('#tablaProductos').DataTable().destroy();
            }
            $('#tablaProductos').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('salon/productos/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "name" },
                    { "data": "brand" },
                    {
                        "data": "price_per_unit",
                        "render": function (data) {
                            return parseFloat(data).toLocaleString('es-CO', { minimumFractionDigits: 2 });
                        }
                    },
                    { "data": "current_stock" },
                    { "data": "min_stock_alert" },
                    {
                        "data": "is_active",
                        "render": function (data) {
                            return data ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>';
                        }
                    },
                    {
                        "data": "product_id",
                        "render": function (data, type, row) {
                            return `
                            <div class="dropdown table-action">
                                <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                    <i class="ti ti-dots-vertical"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item btn-editar" href="#" 
                                        data-token="${row.product_id}"
                                        data-name="${row.name}"
                                        data-brand="${row.brand ?? ''}"
                                        data-price_per_unit="${row.price_per_unit}"
                                        data-min_stock_alert="${row.min_stock_alert}"
                                        data-is_active="${row.is_active ? '1' : '0'}">
                                        <i class="ti ti-edit text-blue"></i> Editar
                                    </a>
                                    <a class="dropdown-item text-danger btn-eliminar" href="#" data-token="${row.product_id}">
                                        <i class="ti ti-trash"></i> Eliminar
                                    </a>
                                </div>
                            </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre o marca...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay productos registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaProductos();

            // Abrir offcanvas para crear
            $('#btnCrearProducto').on('click', function () {
                $('#tituloModalProducto').text('Crear Producto');
                $('#formProducto')[0].reset();
                $('#product_id').val('');
                $('select[name="is_active"]').val('1');
                $('.initial-stock-field').show(); // ← mostrar stock inicial
                $('#offcanvasProducto').offcanvas('show');
            });

            // Editar (delegado)
            $('#tablaProductos').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const btn = $(this);
                $('#tituloModalProducto').text('Editar Producto');
                $('#product_id').val(btn.data('token'));
                $('input[name="name"]').val(btn.data('name'));
                $('input[name="brand"]').val(btn.data('brand'));
                $('input[name="price_per_unit"]').val(btn.data('price_per_unit'));
                $('input[name="min_stock_alert"]').val(btn.data('min_stock_alert'));
                $('select[name="is_active"]').val(btn.data('is_active'));
                $('.initial-stock-field').hide(); // ← ocultar stock inicial
                $('#offcanvasProducto').offcanvas('show');
            });

            // Eliminar (delegado)
            $('#tablaProductos').on('click', '.btn-eliminar', function (e) {
                e.preventDefault();
                const productoId = $(this).data('token');
                $('#eliminar_producto_id').val(productoId);
                $('#modalEliminarProducto').modal('show');
            });

            // Guardar producto (crear o actualizar)
            $('#formProducto').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: '<?= base_url('salon/productos/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasProducto').offcanvas('hide');
                            $('#tablaProductos').DataTable().ajax.reload();
                        } else {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Corrige los siguientes errores:',
                                html: errorList,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }
                        Swal.fire('Error', message, 'error');
                    }
                });
            });

            // Confirmar eliminación
            $('#btnConfirmarEliminarProducto').on('click', function () {
                const productId = $('#eliminar_producto_id').val();
                $.ajax({
                    url: '<?= base_url('salon/productos/eliminar') ?>',
                    type: 'POST',
                    data: { product_id: productId },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'El producto ha sido desactivado.', 'success');
                            $('#modalEliminarProducto').modal('hide');
                            $('#tablaProductos').DataTable().ajax.reload();
                        } else {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Corrige los siguientes errores:',
                                html: errorList,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }
                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTablaProductos() {
            $('#tablaProductos').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'salon_inventario_entrada') {
        $('#formEntradaInventario').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: '<?= base_url('salon/inventario/guardarEntrada') ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (res) {
                    if (res.status) {
                        Swal.fire('Éxito', res.message, 'success').then(() => {
                            $('#formEntradaInventario')[0].reset();
                        });
                    } else {
                        let msg = res.message || 'Corrige los errores:';
                        if (res.errors) {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';
                            Swal.fire({ icon: 'error', title: msg, html: errorList });
                        } else {
                            Swal.fire('Error', msg, 'error');
                        }
                    }
                },
                error: function (xhr) {
                    let message = 'Error de conexión.';
                    if (xhr.status === 401) {
                        message = 'Sesión expirada.';
                        setTimeout(() => window.location.href = '<?= base_url('login') ?>', 2000);
                    }
                    Swal.fire('Error', message, 'error');
                }
            });
        });
    }

    if (document.body.dataset.page === 'gestionar_servicios_salon') {
        function initTablaServicios() {
            if ($.fn.DataTable.isDataTable('#tablaServicios')) {
                $('#tablaServicios').DataTable().destroy();
            }
            $('#tablaServicios').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('salon/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "name" },
                    { "data": "description" },
                    { "data": "base_price" },
                    { "data": "duration_minutes" },
                    {
                        "data": "service_id",
                        "render": function (data, type, row) {
                            return `
                                <div class="dropdown table-action">
                                    <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-editar" href="#" 
                                        data-token="${row.service_id}"
                                        data-name="${row.name}"
                                        data-description="${row.description}"
                                        data-base_price="${row.base_price}"
                                        data-duration_minutes="${row.duration_minutes}">
                                            <i class="ti ti-edit text-blue"></i> Editar
                                        </a>
                                        <a class="dropdown-item text-danger btn-eliminar" href="#" data-token="${row.service_id}">
                                            <i class="ti ti-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay servicios registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaServicios();
            let especialidadesDisponibles = [];

            function renderizarEspecialidades(especialidadesSeleccionadas = []) {
                let html = '';
                especialidadesDisponibles.forEach(espec => {
                    // Asegúrate de que ambos lados sean del mismo tipo (número)
                    const checked = especialidadesSeleccionadas.includes(espec.specialty_id) ? 'checked' : '';
                    html += `
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input specialty-checkbox" 
                                type="checkbox" 
                                name="specialties[]" 
                                value="${espec.specialty_id}" 
                                id="spec_${espec.specialty_id}" 
                                ${checked}>
                            <label class="form-check-label" for="spec_${espec.specialty_id}">
                                ${espec.name}
                            </label>
                        </div>
                    </div>`;
                });
                $('#listaEspecialidades').html(html);
            }

            // Abrir modal de creación
            $('#btnCrearServicio').on('click', function () {
                $('#tituloModalServicio').text('Crear Servicio');
                $('#formServicio')[0].reset();
                $('#service_id').val('');
                // Cargar especialidades
                $.get('<?= base_url('salon/especialidades') ?>', function (res) {
                    if (res.status) {
                        especialidadesDisponibles = res.data;
                        renderizarEspecialidades([]); // ninguna seleccionada
                        $('#offcanvasServicio').offcanvas('show');
                    }
                });
            });

            // === EDITAR (delegado) ===
            $('#tablaServicios').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const btn = $(this);
                $('#tituloModalServicio').text('Editar Servicio');
                $('#service_id').val(btn.data('token'));
                $('input[name="name"]').val(btn.data('name'));
                $('textarea[name="description"]').val(btn.data('description'));
                $('input[name="base_price"]').val(btn.data('base_price'));
                $('input[name="duration_minutes"]').val(btn.data('duration_minutes'));

                // Cargar especialidades DISPONIBLES (todas)
                $.get('<?= base_url('salon/especialidades') ?>', function (res1) {
                    if (res1.status) {
                        especialidadesDisponibles = res1.data;

                        // Luego cargar especialidades del servicio
                        $.get('<?= base_url('salon/servicios-especialidades') ?>/' + btn.data('token'), function (res2) {
                            if (res2.status) {
                                const ids = res2.data.map(s => s.specialty_id); // ← IMPORTANTE: convertir a número
                                renderizarEspecialidades(ids);
                                $('#offcanvasServicio').offcanvas('show');
                            }
                        });
                    }
                });
            });

            // === ELIMINAR (delegado) ===
            $('#tablaServicios').on('click', '.btn-eliminar', function (e) {
                e.preventDefault();
                const servicioId = $(this).data('token');
                $('#eliminar_servicio_id').val(servicioId);
                $('#modalEliminarServicio').modal('show');
            });

            // Guardar cliente (crear o actualizar)
            $('#formServicio').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    url: '<?= base_url('salon/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasServicio').offcanvas('hide');
                            $('#tablaServicios').DataTable().ajax.reload(); // recargar tabla
                        } else {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Corrige los siguientes errores:',
                                html: errorList,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });


            // Confirmar eliminación
            $('#btnConfirmarEliminar').on('click', function () {
                const serviceId = $('#eliminar_servicio_id').val();
                $.ajax({
                    url: '<?= base_url('salon/eliminar') ?>',
                    type: 'POST',
                    data: { service_id: serviceId },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'El servicio ha sido desactivado.', 'success');
                            $('#modalEliminarServicio').modal('hide');
                            $('#tablaServicios').DataTable().ajax.reload();
                        } else {
                            let errorList = '<ul class="text-start">';
                            $.each(res.errors, function (field, message) {
                                errorList += `<li>${message}</li>`;
                            });
                            errorList += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Corrige los siguientes errores:',
                                html: errorList,
                                confirmButtonText: 'Entendido'
                            });
                        }
                    },
                    error: function (xhr) {
                        // Manejo de errores del servidor (401, 500, etc.)
                        let message = 'No se pudo conectar al servidor.';
                        if (xhr.status === 401) {
                            message = 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.';
                            setTimeout(() => {
                                window.location.href = '<?= base_url('login') ?>';
                            }, 2000);
                        } else if (xhr.status === 500) {
                            message = 'Error interno del servidor. Contacta al administrador.';
                        }

                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        });

        function recargarTabla() {
            $('#tablaServicios').DataTable().ajax.reload();
        }
    }

    if (document.body.dataset.page === 'salon_agendar_cita') {
        let clienteSeleccionado = null;
        let servicioSeleccionado = null;

        $(document).ready(function () {
            // === 1. Buscar cliente ===
            $('#btnBuscarCliente').on('click', function () {
                const query = $('#buscadorCliente').val().trim();
                if (!query) return;

                $.post('<?= base_url('salon/bookings/buscarCliente') ?>', { query }, function (res) {
                    if (res.status) {
                        clienteSeleccionado = res.cliente;
                        $('#nombreCliente').text(res.cliente.full_name);
                        $('#panelCliente').show();

                        // Cargar servicios
                        cargarServicios();
                    } else {
                        Swal.fire('No encontrado', res.message, 'warning');
                        $('#panelCliente, #contenedorServicios').hide();
                    }
                });
            });

            // === 2. Cargar servicios ===
            function cargarServicios() {
                $.get('<?= base_url('salon/bookings/serviciosDisponibles') ?>', function (res) {
                    if (res.status) {
                        let html = '<div class="col-12"><h5>Selecciona un servicio</h5></div>';
                        res.data.forEach(s => {
                            html += `
                        <div class="col-md-6 col-xl-4">
                            <div class "card h-100">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="mb-1">${s.name}</h6>
                                    <p class="text-muted small">Duración: ${s.duration_minutes} min</p>
                                    <p class="fw-bold mb-2">$${parseFloat(s.base_price).toLocaleString('es-CO')}</p>
                                    <button class="btn btn-primary btn-sm mt-auto seleccionar-servicio" 
                                        data-service='${JSON.stringify(s)}'>
                                        Seleccionar
                                    </button>
                                </div>
                            </div>
                        </div>`;
                        });
                        $('#contenedorServicios').html(html).show();
                    }
                });
            }

            // === 3. Seleccionar servicio y abrir offcanvas ===
            $(document).on('click', '.seleccionar-servicio', function () {
                servicioSeleccionado = JSON.parse($(this).attr('data-service'));
                $('#offcanvasTitulo').text(`Agendar: ${servicioSeleccionado.name}`);
                $('#offcanvasServiceId').val(servicioSeleccionado.service_id);

                // Cargar profesionales
                cargarProfesionales();
                $('#offcanvasAgendarCita').offcanvas('show');
            });

            // === 4. Cargar profesionales para el servicio ===
            function cargarProfesionales() {
                $.post('<?= base_url('salon/bookings/profesionalesDisponibles') ?>', {
                    service_id: servicioSeleccionado.service_id
                }, function (res) {
                    let html = '<option value="">Selecciona un profesional</option>';
                    if (res.status) {
                        res.data.forEach(p => {
                            html += `<option value="${p.staff_id}">${p.full_name}</option>`;
                        });
                    }
                    $('#offcanvasStaffId').html(html);
                });
            }

            // === 5. Al cambiar fecha o profesional, cargar horas disponibles ===
            $('#offcanvasStaffId, #offcanvasFecha').on('change', function () {
                const staffId = $('#offcanvasStaffId').val();
                const fecha = $('#offcanvasFecha').val();

                if (staffId && fecha && servicioSeleccionado) {
                    cargarHorasDisponibles(staffId, fecha, servicioSeleccionado.duration_minutes);
                } else {
                    $('#offcanvasHora').html('<option value="">Selecciona profesional y fecha</option>');
                }
            });

            // === 6. Cargar horas disponibles (¡la clave!) ===
            function cargarHorasDisponibles(staffId, fecha, duration) {
                $.ajax({
                    url: '<?= base_url('salon/bookings/horariosDisponibles') ?>',
                    type: 'POST',
                    data: { staff_id: staffId, fecha: fecha, duration_minutes: duration },
                    dataType: 'json',
                    success: function (res) {
                        let html = '<option value="">Selecciona una hora</option>';
                        if (res.status && res.data && res.data.length > 0) {
                            res.data.forEach(hora => {
                                html += `<option value="${hora}">${hora}</option>`;
                            });
                        } else {
                            html = '<option value="">No hay horarios disponibles</option>';
                        }
                        $('#offcanvasHora').html(html);
                    }
                });
            }

            // === 7. Agendar cita ===
            $('#formAgendarCita').on('submit', function (e) {
                e.preventDefault();
                if (!clienteSeleccionado || !servicioSeleccionado) return;

                let formData = $(this).serialize();
                formData += '&cliente_token=' + clienteSeleccionado.user_token;

                $.post('<?= base_url('salon/bookings/reservarCita') ?>', formData, function (res) {
                    if (res.status) {
                        Swal.fire('¡Agendado!', res.message, 'success');
                        $('#offcanvasAgendarCita').offcanvas('hide');
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                });
            });
        });
    }

    if (document.body.dataset.page === 'salon_gestionar_profesionales') {
        function initTablaProfesional() {
            if ($.fn.DataTable.isDataTable('#tablaProfesionales')) {
                $('#tablaProfesionales').DataTable().destroy();
            }
            $('#tablaProfesionales').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('salon/staff/listado') ?>",
                    "type": "POST"
                },
                "columns": [
                    { "data": "full_name" },
                    { "data": "phone" },
                    { "data": "email" },
                    { "data": "user" },
                    {
                        "data": "specialties",
                        "render": function (data) {
                            return data || '<span class="text-muted">—</span>';
                        }
                    },
                    {
                        "data": "is_active",
                        "render": function (data) {
                            return data
                                ? '<span class="badge bg-success">Activo</span>'
                                : '<span class="badge bg-secondary">Inactivo</span>';
                        }
                    },
                    {
                        "data": "user_token",
                        "render": function (data, type, row) {
                            return `
                        <div class="dropdown table-action">
                            <a href="#" class="action-icon btn btn-xs shadow btn-icon btn-outline-light" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item btn-editar" href="#" 
                                    data-user-token="${row.user_token}"
                                    data-full-name="${row.full_name}"
                                    data-user="${row.user}"
                                    data-phone="${row.phone}"
                                    data-email="${row.email}"
                                    data-is-active="${row.is_active}">
                                    <i class="ti ti-edit text-blue"></i> Editar
                                </a>
                                <a class="dropdown-item text-danger btn-eliminar" href="#" data-user-token="${row.user_token}">
                                    <i class="ti ti-trash"></i> Eliminar
                                </a>
                            </div>
                        </div>`;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Nombre, email, teléfono...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No hay profesionales registrados",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });
        }

        $(document).ready(function () {
            initTablaProfesional();
            let especialidadesDisponibles = [];

            // Cargar especialidades al abrir el offcanvas
            function cargarEspecialidades() {
                $.get('<?= base_url('salon/especialidades') ?>', function (res) {
                    if (res.status) {
                        especialidadesDisponibles = res.data;
                        renderizarEspecialidadesProfesional([]);
                    }
                });
            }

            function renderizarEspecialidadesProfesional(especialidadesSeleccionadas = []) {
                let html = '';
                especialidadesDisponibles.forEach(espec => {
                    const checked = especialidadesSeleccionadas.includes(espec.specialty_id) ? 'checked' : '';
                    html += `
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" 
                                type="checkbox" 
                                name="specialties[]" 
                                value="${espec.specialty_id}" 
                                id="spec_prof_${espec.specialty_id}" 
                                ${checked}>
                            <label class="form-check-label" for="spec_prof_${espec.specialty_id}">
                                ${espec.name}
                            </label>
                        </div>
                    </div>`;
                });
                $('#listaEspecialidadesProfesional').html(html);
            }

            // === Crear profesional ===
            $('#btnCrearProfesional').on('click', function () {
                $('#tituloModalProfesional').text('Crear Profesional');
                $('#formProfesional')[0].reset();
                $('#user_token').val('');
                $('select[name="is_active"]').val('1');
                $('#profesionalTabs a:first').tab('show'); // Mostrar pestaña "Datos"
                cargarEspecialidades();
                $('#offcanvasProfesional').offcanvas('show');
            });

            // === Editar profesional ===
            $('#tablaProfesionales').on('click', '.btn-editar', function (e) {
                e.preventDefault();
                const row = $(this).closest('tr');
                const userToken = row.data('user-token');

                // Rellenar datos básicos
                $('#tituloModalProfesional').text('Editar Profesional');
                $('#user_token').val(userToken);
                $('input[name="full_name"]').val(row.data('full-name'));
                $('input[name="user"]').val(row.data('user'));
                $('input[name="phone"]').val(row.data('phone'));
                $('input[name="email"]').val(row.data('email'));
                $('select[name="is_active"]').val(row.data('is-active') ? '1' : '0');

                // Cargar especialidades
                cargarEspecialidades();
                $.get('<?= base_url('salon/staff-especialidades') ?>/' + userToken, function (res) {
                    if (res.status) {
                        const ids = res.data.map(s => s.specialty_id);
                        renderizarEspecialidadesProfesional(ids);
                    }
                });

                $('#profesionalTabs a:first').tab('show');
                $('#offcanvasProfesional').offcanvas('show');
            });

            // === Guardar profesional ===
            $('#btnGuardarProfesional').on('click', function () {
                const formData = $('#formProfesional').serialize();

                // Validar al menos una especialidad
                const specialties = $('input[name="specialties[]"]:checked');
                if (specialties.length === 0) {
                    Swal.fire('Advertencia', 'El profesional debe tener al menos una especialidad.', 'warning');
                    $('#profesionalTabs a:last').tab('show'); // Ir a pestaña de especialidades
                    return;
                }

                $.ajax({
                    url: '<?= base_url('salon/staff/guardar') ?>',
                    type: 'POST',
                    data: formData + '&' + $('input[name="specialties[]"]:checked').serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Éxito', res.message, 'success');
                            $('#offcanvasProfesional').offcanvas('hide');
                            $('#tablaProfesionales').DataTable().ajax.reload();
                        } else {
                            Swal.fire('Error', res.message || 'Corrige los errores', 'error');
                        }
                    }
                });
            });

            // === Eliminar profesional ===
            $('#tablaProfesionales').on('click', '.btn-eliminar', function () {
                const userToken = $(this).data('user-token');
                $('#eliminar_user_token').val(userToken);
                $('#modalEliminarProfesional').modal('show');
            });

            $('#btnConfirmarEliminar').on('click', function () {
                const userToken = $('#eliminar_user_token').val();
                $.ajax({
                    url: '<?= base_url('salon/staff/eliminar') ?>',
                    type: 'POST',
                    data: { user_token: userToken },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('Eliminado', 'Profesional desactivado.', 'success');
                            $('#modalEliminarProfesional').modal('hide');
                            $('#tablaProfesionales').DataTable().ajax.reload();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }
                });
            });
        });
    }

    if (document.body.dataset.page === 'salon_agendar_cliente') {
        function cargarServiciosCliente() {
            $.get('<?= base_url('salon/bookings/serviciosDisponibles') ?>', function (res) {
                if (res.status) {
                    let html = '';
                    res.data.forEach(s => {
                        html += `
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <h6 class="mb-1">${s.name}</h6>
                                <p class="text-muted small">Duración: ${s.duration_minutes} min</p>
                                <p class="fw-bold mb-2">$${parseFloat(s.base_price).toLocaleString('es-CO')}</p>
                                <button class="btn btn-outline-primary btn-sm mt-auto btn-seleccionar-servicio"
                                    data-service='${JSON.stringify(s)}'>
                                    Seleccionar
                                </button>
                            </div>
                        </div>
                    </div>`;
                    });
                    $('#contenedorServiciosCliente').html(html);
                }
            });
        }

        function cargarProfesionalesCliente(serviceId) {
            $.post('<?= base_url('salon/bookings/profesionalesDisponibles') ?>', {
                service_id: serviceId
            }, function (res) {
                let html = '<option value="">Selecciona un profesional</option>';
                if (res.status && res.data) {
                    res.data.forEach(p => {
                        html += `<option value="${p.staff_id}">${p.full_name}</option>`;
                    });
                }
                $('#clienteStaffId').html(html);
            });
        }

        function cargarHorasDisponiblesCliente(staffId, fecha, duration) {
            $.post('<?= base_url('salon/bookings/horariosDisponibles') ?>', {
                staff_id: staffId,
                fecha: fecha,
                duration_minutes: duration
            }, function (res) {
                let html = '<option value="">Selecciona una hora</option>';
                if (res.status && res.data) {
                    res.data.forEach(hora => {
                        html += `<option value="${hora}">${hora}</option>`;
                    });
                } else {
                    html = '<option value="">No hay horarios disponibles</option>';
                }
                $('#clienteHora').html(html);
            });
        }
        let servicioSeleccionado = null;

        $(document).ready(function () {
            // Cargar servicios al inicio
            cargarServiciosCliente();

            // Al seleccionar un servicio
            $(document).on('click', '.btn-seleccionar-servicio', function () {
                servicioSeleccionado = JSON.parse($(this).attr('data-service'));
                $('#clienteServiceId').val(servicioSeleccionado.service_id);
                cargarProfesionalesCliente(servicioSeleccionado.service_id);
                $('#panelAgendamiento').show();
                $('html, body').animate({ scrollTop: $('#panelAgendamiento').offset().top - 100 }, 500);
            });

            // Al cambiar profesional o fecha, cargar horas
            $('#clienteStaffId, #clienteFecha').on('change', function () {
                const staffId = $('#clienteStaffId').val();
                const fecha = $('#clienteFecha').val();
                if (staffId && fecha) {
                    cargarHorasDisponiblesCliente(staffId, fecha, servicioSeleccionado.duration_minutes);
                }
            });

            // Guardar cita
            $('#formAgendarCliente').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '<?= base_url('salon/bookings/reservarCita') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('¡Agendado!', 'Tu cita ha sido reservada exitosamente.', 'success');
                            setTimeout(() => window.location.reload(), 2000);
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }
                });
            });
        });
    }

    if (document.body.dataset.page === 'salon_mis_citas') {
        let esProfesional = false;
        let userToken = '';

        $(document).ready(function () {
            // Obtener rol desde el layout (asumiendo que lo pasas en la vista)
            let roleIds = <?= json_encode($role_ids ?? []) ?>;
            let rolesVerTodas = [1, 6, 7, 11];
            let puedeVerTodas = roleIds.some(r => rolesVerTodas.includes(r));
            let esProfesional = roleIds.includes(8);
            userToken = '<?= $user_token ?>';

            if (puedeVerTodas) {
                $('#subtituloCitas').text('Todas las citas');
                $('#filtrosProfesional').show();
            } else if (esProfesional) {
                $('#subtituloCitas').text('Tus citas asignadas');
                $('#filtrosProfesional').show();
            } else {
                $('#subtituloCitas').text('Tus próximas citas');
            }

            initTablaCitas();

            // Filtrar (solo profesional)
            $('#btnFiltrar').on('click', function () {
                $('#tablaCitas').DataTable().ajax.reload();
            });

            // Cancelar cita
            $(document).on('click', '#btnCancelarCita', function () {
                const bookingId = $(this).data('booking-id');
                Swal.fire({
                    title: '¿Cancelar cita?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, cancelar',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed) {
                        cancelarCita(bookingId);
                    }
                });
            });
        });

        function initTablaCitas() {
            if ($.fn.DataTable.isDataTable('#tablaCitas')) {
                $('#tablaCitas').DataTable().destroy();
            }

            $('#tablaCitas').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?= base_url('salon/bookings/misCitas') ?>",
                    "type": "POST",
                    function(d) {
                        if (puedeVerTodas || esProfesional) {
                            d.fecha = $('#filtroFecha').val();
                            d.estado = $('#filtroEstado').val();
                        }
                    }
                },
                "columns": [
                    {
                        "data": null,
                        "render": function (data) {
                            return `${data.booking_date} ${data.start_time}`;
                        }
                    },
                    { "data": "service_name" },
                    { "data": "staff_name" },
                    { "data": "client_name" },
                    {
                        "data": "status",
                        "render": function (data) {
                            const badges = {
                                'pendiente': '<span class="badge bg-warning">Pendiente</span>',
                                'confirmada': '<span class="badge bg-info">Confirmada</span>',
                                'completada': '<span class="badge bg-success">Completada</span>',
                                'cancelada': '<span class="badge bg-secondary">Cancelada</span>'
                            };
                            return badges[data] || data;
                        }
                    },
                    {
                        "data": "booking_id",
                        "render": function (data, type, row) {
                            return `
                            <button class="btn btn-sm btn-outline-primary btn-ver-detalle" 
                                data-booking-id="${data}">
                                Ver
                            </button>
                            ${row.status === 'pendiente' ?
                                    `<button class="btn btn-sm btn-outline-danger btn-cancelar" 
                                    data-booking-id="${data}">Cancelar</button>` : ''}
                        `;
                        }
                    }
                ],
                "language": {
                    "search": "Buscar:",
                    "searchPlaceholder": "Servicio, cliente...",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ citas",
                    "paginate": {
                        "previous": '<i class="ti ti-chevron-left"></i>',
                        "next": '<i class="ti ti-chevron-right"></i>'
                    },
                    "emptyTable": "No tienes citas programadas.",
                    "processing": "Cargando..."
                },
                "pageLength": 10,
                "order": [[0, 'asc']]
            });

            // Eventos delegados
            $('#tablaCitas').on('click', '.btn-ver-detalle', function () {
                verDetalleCita($(this).data('booking-id'));
            });

            $('#tablaCitas').on('click', '.btn-cancelar', function () {
                const bookingId = $(this).data('booking-id');
                Swal.fire({
                    title: '¿Cancelar cita?',
                    text: '¿Estás seguro de que deseas cancelar esta cita?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, cancelar',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed) {
                        cancelarCita(bookingId);
                    }
                });
            });
        }

        function verDetalleCita(bookingId) {
            $.get('<?= base_url('salon/bookings/detalleCita') ?>/' + bookingId, function (res) {
                if (res.status) {
                    let html = `
                    <p><strong>Servicio:</strong> ${res.data.service_name}</p>
                    <p><strong>Profesional:</strong> ${res.data.staff_name}</p>
                    <p><strong>Cliente:</strong> ${res.data.client_name}</p>
                    <p><strong>Fecha y hora:</strong> ${res.data.booking_date} ${res.data.start_time}</p>
                    <p><strong>duración:</strong> ${res.data.duration_minutes} minutos</p>
                    <p><strong>Estado:</strong> ${res.data.status}</p>
                    ${res.data.notes ? `<p><strong>Notas:</strong> ${res.data.notes}</p>` : ''}
                `;
                    $('#detalleCitaContenido').html(html);
                    $('#btnCancelarCita').toggle(res.data.status === 'pendiente').data('booking-id', bookingId);
                    $('#modalDetalleCita').modal('show');
                }
            });
        }

        function cancelarCita(bookingId) {
            $.post('<?= base_url('salon/bookings/cancelarCita') ?>', { booking_id: bookingId }, function (res) {
                if (res.status) {
                    Swal.fire('Cancelada', 'La cita ha sido cancelada.', 'success');
                    $('#tablaCitas').DataTable().ajax.reload();
                    $('#modalDetalleCita').modal('hide');
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            });
        }
    }

    if (document.body.dataset.page === 'salon_caja_ventas') {
        let clienteSeleccionado = null;
        let carrito = [];

        $(document).ready(function () {
            cargarProductosYServicios();
            // === CUPONES ===
            let appliedCouponCaja = null;

            function procesarVenta() {
                if (!clienteSeleccionado) {
                    Swal.fire('Error', 'Selecciona un cliente.', 'error');
                    return;
                }
                if (carrito.length === 0) {
                    Swal.fire('Error', 'Agrega ítems al carrito.', 'error');
                    return;
                }

                // Obtener caja activa desde localStorage
                const caja = localStorage.getItem('cajaActiva');
                let registerId = null;

                if (caja) {
                    try {
                        const cajaData = JSON.parse(caja);
                        registerId = cajaData.id;
                    } catch (e) {
                        console.error('Error al parsear cajaActiva', e);
                    }
                }

                if (!registerId) {
                    Swal.fire('Error', 'Debes seleccionar una caja antes de vender.', 'error');
                    return;
                }

                // Separar booking_id y otros ítems
                let bookingId = null;
                const items = [];

                carrito.forEach(item => {
                    if (item.type === 'booking') {
                        bookingId = item.bookingId; // usar el ID real de la cita
                    } else {
                        items.push({
                            type: item.type,
                            id: item.id,
                            quantity: item.quantity
                        });
                    }
                });


                // Preparar datos
                const data = {
                    cliente_token: clienteSeleccionado.user_token,
                    register_id: registerId,
                    payment_method_id: $('#metodoPago').val(),
                    items: items
                };

                // Solo incluir booking_id si existe
                if (bookingId) {
                    data.booking_id = bookingId;
                }

                // Agregar cupón si está aplicado
                if (appliedCouponCaja) {
                    data.coupon_id = appliedCouponCaja.coupon_id;
                }

                $.ajax({
                    url: '<?= base_url('salon/sales/vender') ?>',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('¡Venta exitosa!', res.message, 'success');
                            // Limpiar todo
                            carrito = [];
                            citaPendienteSeleccionada = null;
                            renderizarCarrito();
                            $('#panelClienteCaja, #panelCitaPendiente').hide();
                            $('#buscadorClienteCaja').val('');
                            clienteSeleccionado = null;
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function (xhr) {
                        Swal.fire('Error', 'Error de conexión.', 'error');
                    }
                });
            }
            // Aplicar cupón
            $('#btnAplicarCuponCaja').on('click', function () {
                const couponCode = $('#couponInputCaja').val().trim();
                if (!couponCode) {
                    Swal.fire('Atención', 'Ingresa un código de cupón.', 'warning');
                    return;
                }

                // Validar contenido del carrito
                const hasProducts = carrito.some(item => item.type === 'product');
                if (hasProducts) {
                    Swal.fire('No aplicable', 'Los cupones no aplican a compras con productos.', 'info');
                    return;
                }

                const serviceItems = carrito.filter(item => item.type === 'service' || item.type === 'booking');
                if (serviceItems.length === 0) {
                    Swal.fire('Atención', 'Agrega al menos un servicio para usar un cupón.', 'warning');
                    return;
                }

                // Preparar servicios para el cupón: incluir cantidad
                const servicesForCoupon = serviceItems.map(item => ({
                    id: item.id,
                    price: item.price * item.quantity
                }));

                // Validar cupón (todo en un solo endpoint)
                $.ajax({
                    url: '<?= base_url("campana/cupones/validarCuponCarrito") ?>',
                    type: 'POST',
                    data: {
                        code: couponCode,
                        services: servicesForCoupon
                    },
                    success: function (res) {
                        const resultado = $('#cuponResultadoCaja');
                        if (res.status) {
                            appliedCouponCaja = res;
                            const original = parseFloat(res.original_amount).toLocaleString('es-CO');
                            const final = parseFloat(res.final_amount).toLocaleString('es-CO');
                            const discount = parseFloat(res.discount_amount).toLocaleString('es-CO');

                            resultado.html(`
                    <span class="badge bg-success">✓ Cupón aplicado</span><br>
                    <small class="text-muted">
                        Precio original: <del>$${original}</del><br>
                        Descuento: - $${discount}<br>
                        <strong>Total con cupón: $${final}</strong>
                    </small>
                `).show();

                            $('#appliedCouponIdCaja').val(res.coupon_id);
                            $('#couponInputCaja').prop('disabled', true);
                            $('#btnAplicarCuponCaja').prop('disabled', true);

                            // Actualizar total visual
                            const totalConCupon = parseFloat(res.final_amount);
                            $('#totalVenta').text(totalConCupon.toLocaleString('es-CO'));

                        } else {
                            appliedCouponCaja = null;
                            $('#appliedCouponIdCaja').val('');
                            resultado.html(`<span class="badge bg-danger">✗ ${res.message || 'Cupón no válido'}</span>`).show();
                        }
                    },
                    error: function () {
                        Swal.fire('Error', 'No se pudo validar el cupón.', 'error');
                    }
                });
            });

            // Resetear cupón
            function resetCouponCaja() {
                if (appliedCouponCaja) {
                    appliedCouponCaja = null;
                    $('#appliedCouponIdCaja').val('');
                    $('#couponInputCaja').val('').prop('disabled', false);
                    $('#btnAplicarCuponCaja').prop('disabled', false);
                    $('#cuponResultadoCaja').hide();
                    // Restaurar total original
                    const totalOriginal = carrito.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                    $('#totalVenta').text(totalOriginal.toLocaleString('es-CO'));
                }
            }

            // Llamar a reset cada vez que cambie el carrito
            const originalRenderizarCarrito = renderizarCarrito;
            renderizarCarrito = function () {
                originalRenderizarCarrito();
                resetCouponCaja(); // reset cuando se modifica el carrito
            };

            $('#btnBuscarClienteCaja').on('click', buscarClienteCaja);
            $('#btnProcesarVenta').on('click', procesarVenta);
        });

        function cargarProductosYServicios() {
            // Productos
            $.get('<?= base_url('salon/sales/productos') ?>', function (res) {
                if (res.status) {
                    let html = '';
                    res.data.forEach(p => {
                        html += `<div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <strong>${p.name}</strong><br>
                            <small class="text-muted">Stock: ${p.current_stock}</small>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-outline-primary btn-agregar-producto" 
                                data-id="${p.product_id}" 
                                data-name="${p.name}"
                                data-price="${p.sale_price}"
                                data-stock="${p.current_stock}">
                                Agregar
                            </button>
                        </div>
                    </div>`;
                    });
                    $('#listaProductosCaja').html(html);
                }
            });

            // Servicios
            $.get('<?= base_url('salon/sales/servicios') ?>', function (res) {
                if (res.status) {
                    let html = '';
                    res.data.forEach(s => {
                        html += `<div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <strong>${s.name}</strong><br>
                            <small class="text-muted">${s.duration_minutes} min</small>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-outline-primary btn-agregar-servicio" 
                                data-id="${s.service_id}" 
                                data-name="${s.name}"
                                data-price="${s.base_price}">
                                Agregar
                            </button>
                        </div>
                    </div>`;
                    });
                    $('#listaServiciosCaja').html(html);
                }
            });
        }

        // Eventos para agregar al carrito
        $(document).on('click', '.btn-agregar-producto', function () {
            if (!clienteSeleccionado) {
                Swal.fire('Advertencia', 'Primero selecciona un cliente.', 'warning');
                return;
            }
            const id = $(this).data('id');
            const name = $(this).data('name');
            const price = parseFloat($(this).data('price'));
            const stock = parseFloat($(this).data('stock'));
            agregarAlCarrito('product', id, name, price, stock);
        });

        $(document).on('click', '.btn-agregar-servicio', function () {
            if (!clienteSeleccionado) {
                Swal.fire('Advertencia', 'Primero selecciona un cliente.', 'warning');
                return;
            }
            const id = $(this).data('id');
            const name = $(this).data('name');
            const price = parseFloat($(this).data('price'));
            agregarAlCarrito('service', id, name, price, null);
        });

        function agregarAlCarrito(type, id, name, price, stock = null, bookingId = null) {
            // Para citas, usamos un identificador único: `booking_${bookingId}`
            const itemId = type === 'booking' ? `booking_${bookingId}` : id;

            const existing = carrito.find(item => {
                if (type === 'booking') {
                    return item.type === 'booking' && item.bookingId === bookingId;
                }
                return item.type === type && item.id === id;
            });

            if (existing) {
                existing.quantity++;
            } else {
                const newItem = { type, id, name, price, quantity: 1, stock };
                if (type === 'booking') {
                    newItem.bookingId = bookingId; // guardar el ID real de la cita
                }
                carrito.push(newItem);
            }
            renderizarCarrito();
        }

        function renderizarCarrito() {
            $('#contadorCarrito').text(carrito.reduce((sum, item) => sum + item.quantity, 0));
            let total = 0;
            let html = '';
            carrito.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                let tipoTexto = 'Producto';
                if (item.type === 'service') tipoTexto = 'Servicio';
                if (item.type === 'booking') tipoTexto = 'Cita pendiente';

                html += `
        <tr>
            <td>${item.name} (${tipoTexto})</td>
            <td>${item.quantity}</td>
            <td>$${item.price.toLocaleString('es-CO')}</td>
            <td>$${itemTotal.toLocaleString('es-CO')}</td>
            <td>
                <button class="btn btn-sm btn-danger btn-eliminar-item" data-index="${index}">x</button>
            </td>
        </tr>`;
            });
            $('#carritoItems').html(html);
            $('#totalVenta').text(total.toLocaleString('es-CO'));
            $('#btnProcesarVenta').prop('disabled', carrito.length === 0);
        }

        $(document).on('click', '.btn-eliminar-item', function () {
            const index = $(this).data('index');
            carrito.splice(index, 1);
            renderizarCarrito();
        });

        $(document).on('click', '.btn-agregar-cita', function () {
            const bookingId = $(this).data('booking-id');
            const serviceName = $(this).data('service-name');
            const staffName = $(this).data('staff-name');
            const bookingDate = $(this).data('booking-date');
            const startTime = $(this).data('start-time');
            const servicePrice = parseFloat($(this).data('service-price'));

            const name = `Cita: ${serviceName} con ${staffName} (${bookingDate} ${startTime})`;
            agregarAlCarrito('booking', bookingId, name, servicePrice, null, bookingId);
            Swal.fire('Agregada', 'La cita se incluyó en el carrito con su valor.', 'success');
        });

        function buscarClienteCaja() {
            const query = $('#buscadorClienteCaja').val().trim();
            if (!query) return;

            $.post('<?= base_url('salon/bookings/buscarCliente') ?>', { query }, function (res) {
                if (res.status) {
                    clienteSeleccionado = res.cliente;
                    $('#nombreClienteCaja').text(res.cliente.full_name);
                    $('#clienteTokenCaja').val(res.cliente.user_token);
                    $('#panelClienteCaja').show();

                    verificarCitasPendientes(res.cliente.user_token);
                } else {
                    Swal.fire('No encontrado', 'Cliente no existe.', 'info');
                }
            });
        }

        function verificarCitasPendientes(clienteToken) {
            $.get('<?= base_url('salon/bookings/citasPendientes') ?>/' + clienteToken, function (res) {
                $('#panelCitaPendiente').remove();

                if (res.status && res.data.length > 0) {
                    let html = '<div id="panelCitaPendiente" class="alert alert-info mt-3"><strong>Citas pendientes:</strong><ul class="mb-0">';
                    res.data.forEach(cita => {
                        // Formatear precio
                        const precioFormateado = parseFloat(cita.service_price).toLocaleString('es-CO');
                        html += `<li>
                    ${cita.service_name} con ${cita.staff_name} 
                    el ${cita.booking_date} a las ${cita.start_time}
                    <span class="badge bg-primary ms-2">$${precioFormateado}</span>
                    <button class="btn btn-sm btn-primary ms-2 btn-agregar-cita" 
                        data-booking-id="${cita.booking_id}"
                        data-service-name="${cita.service_name}"
                        data-staff-name="${cita.staff_name}"
                        data-booking-date="${cita.booking_date}"
                        data-start-time="${cita.start_time}"
                        data-service-price="${cita.service_price}">
                        Agregar
                    </button>
                </li>`;
                    });
                    html += '</ul></div>';
                    $('#panelClienteCaja').after(html);
                }
            });
        }
    }

    if (document.body.dataset.page === 'gestionar_cupones') {
        $(document).ready(function () {
            // Inicializar DataTable
            if ($.fn.DataTable.isDataTable('#tablaCupones')) {
                $('#tablaCupones').DataTable().destroy();
            }
            const tabla = $('#tablaCupones').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?= base_url('campana/cupones/listado') ?>',
                    type: 'POST'
                },
                columns: [
                    { data: 'code' },
                    {
                        data: 'discount_type',
                        render: function (type) {
                            return type === 'percentage' ? 'Porcentaje' : 'Monto fijo';
                        }
                    },
                    {
                        data: null,
                        render: function (row) {
                            if (row.discount_type === 'percentage') {
                                return row.discount_value + '%';
                            } else {
                                return '$' + parseFloat(row.discount_value).toLocaleString('es-CO', { minimumFractionDigits: 2 });
                            }
                        }
                    },
                    {
                        data: 'applies_to',
                        render: function (val) {
                            if (val === 'all') return 'Todos';
                            if (val === 'salon') return 'Salón';
                            if (val === 'barre') return 'Barre (Pilates)';
                            return val;
                        }
                    },
                    {
                        data: 'valid_from',
                        render: function (data) {
                            return moment(data).format('DD/MM/YYYY HH:mm');
                        }
                    },
                    {
                        data: 'valid_until',
                        render: function (data) {
                            return moment(data).format('DD/MM/YYYY HH:mm');
                        }
                    },
                    {
                        data: null,
                        render: function (row) {
                            if (row.max_uses) {
                                return `${row.used_count} / ${row.max_uses}`;
                            }
                            return 'Ilimitado';
                        }
                    },
                    {
                        data: 'is_active',
                        render: function (activo) {
                            return activo ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>';
                        }
                    },
                    {
                        data: 'id',
                        render: function (id) {
                            return `
                            <button class="btn btn-sm btn-outline-primary btn-editar" data-id="${id}">
                                <i class="ti ti-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger btn-eliminar" data-id="${id}">
                                <i class="ti ti-trash"></i>
                            </button>
                        `;
                        }
                    }
                ],
                language: {
                    search: "Buscar:",
                    searchPlaceholder: "Código, descripción...",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    paginate: {
                        previous: '<i class="ti ti-chevron-left"></i>',
                        next: '<i class="ti ti-chevron-right"></i>'
                    },
                    emptyTable: "No hay cupones registrados",
                    processing: "Cargando..."
                }
            });

            // Abrir modal de creación
            $('#btnCrearCupon').on('click', function () {
                $('#formCupon')[0].reset();
                $('#coupon_id').val('');
                $('#is_active').prop('checked', true);
                $('#tituloModalCupon').text('Crear Cupón');
                $('#offcanvasCupon').offcanvas('show');
            });

            // Editar
            $('#tablaCupones').on('click', '.btn-editar', function () {
                const id = $(this).data('id');
                $.ajax({
                    url: '<?= base_url('campana/cupones/detalle') ?>',
                    type: 'POST',
                    data: { id: id },
                    success: function (res) {
                        if (res.status && res.cupon) {
                            const c = res.cupon;
                            $('#coupon_id').val(c.id);
                            $('input[name="code"]').val(c.code);
                            $('textarea[name="description"]').val(c.description || '');
                            $('select[name="discount_type"]').val(c.discount_type);
                            $('input[name="discount_value"]').val(c.discount_value);
                            $('select[name="applies_to"]').val(c.applies_to);
                            $('input[name="valid_from"]').val(moment(c.valid_from).format('YYYY-MM-DDTHH:mm'));
                            $('input[name="valid_until"]').val(moment(c.valid_until).format('YYYY-MM-DDTHH:mm'));
                            $('input[name="max_uses"]').val(c.max_uses || '');
                            $('#is_active').prop('checked', c.is_active == 1);
                            $('#tituloModalCupon').text('Editar Cupón');
                            $('#offcanvasCupon').offcanvas('show');
                        } else {
                            Swal.fire('Error', 'No se pudo cargar el cupón.', 'error');
                        }
                    }
                });
            });

            // Eliminar (soft-delete)
            $('#tablaCupones').on('click', '.btn-eliminar', function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: '¿Eliminar cupón?',
                    text: "Esta acción desactivará el cupón y no se podrá usar más.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('campana/cupones/eliminar') ?>',
                            type: 'POST',
                            data: { id: id },
                            success: function (res) {
                                if (res.status) {
                                    Swal.fire('¡Eliminado!', res.message, 'success');
                                    tabla.ajax.reload();
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }
                            }
                        });
                    }
                });
            });

            // Guardar
            $('#formCupon').on('submit', function (e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $.ajax({
                    url: '<?= base_url('campana/cupones/guardar') ?>',
                    type: 'POST',
                    data: formData,
                    success: function (res) {
                        if (res.status) {
                            Swal.fire('¡Éxito!', res.message, 'success');
                            $('#offcanvasCupon').offcanvas('hide');
                            tabla.ajax.reload();
                        } else {
                            let msg = res.message || 'Error al guardar el cupón.';
                            if (res.errors) {
                                msg = '<ul>';
                                $.each(res.errors, function (k, v) {
                                    msg += `<li>${v}</li>`;
                                });
                                msg += '</ul>';
                            }
                            Swal.fire('Error', msg, 'error');
                        }
                    }
                });
            });
        });
    }

</script>

</body>

</html>