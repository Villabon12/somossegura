<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content pb-0">
        
        <!-- Contenedor dinámico -->
        <div id="dashboard-content">
            <!-- Se llenará con JS según el rol -->
        </div>
    </div>

    <!-- Modal para ver asistentes -->
    <div class="modal fade" id="modalAsistentes" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Asistentes - <span id="modalClaseNombre">Clase</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="tablaAsistentes">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center">Cargando asistentes...</td>
                                </tr>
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