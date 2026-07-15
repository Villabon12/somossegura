<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Mis Clases</h4>
            <p class="text-muted">Reserva tu clase de esta semana</p>
        </div>

        <!-- Pestañas: Lista (por defecto) / Calendario -->
        <ul class="nav nav-tabs mb-3" id="clasesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="lista-tab" data-bs-toggle="tab" data-bs-target="#lista">Próximas Clases</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="calendario-tab" data-bs-toggle="tab" data-bs-target="#calendario">Calendario</button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Lista de clases (UX principal) -->
            <div class="tab-pane fade show active" id="lista">
                <div id="contenedorClases" class="row g-3">
                    <!-- Se llena con AJAX -->
                </div>
            </div>

            <!-- Calendario (vista alternativa) -->
            <div class="tab-pane fade" id="calendario">
                <div class="card">
                    <div class="card-body">
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>