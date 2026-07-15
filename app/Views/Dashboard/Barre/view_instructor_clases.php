<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Mis Clases</h4>
            <p class="text-muted">Clases programadas para los próximos 7 días</p>
        </div>

        <div id="contenedorClasesInstructor" class="row g-3">
            <!-- Se llena con AJAX -->
        </div>
    </div>
</div>

<!-- Modal de asistentes -->
<div class="modal fade" id="modalAsistentes" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asistentes - <span id="tituloClaseModal"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="listaAsistentes"></div>
            </div>
        </div>
    </div>
</div>