<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Mis Clases</h4>
        </div>

        <!-- Pestañas: Lista (por defecto) / Calendario -->
        <ul class="nav nav-tabs mb-3" id="clasesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="lista-tab" data-bs-toggle="tab" data-bs-target="#lista">Mis Clases</button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Lista de clases (UX principal) -->
            <div class="tab-pane fade show active" id="lista">
                <div id="contenedorClases" class="row g-3">
                    <!-- Se llena con AJAX -->
                </div>
            </div>
        </div>
    </div>
</div>