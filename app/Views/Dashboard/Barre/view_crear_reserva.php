<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Agendar Clase</h4>
            <p class="text-muted">Busca un cliente y agenda su clase</p>
        </div>

        <!-- Buscador de cliente -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-8">
                        <input type="text" id="buscadorCliente" class="form-control" placeholder="Ingresa teléfono o nombre...">
                    </div>
                    <div class="col-md-4">
                        <button id="btnBuscarCliente" class="btn btn-primary w-100">Buscar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de cliente -->
        <div id="panelCliente" style="display:none;" class="mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 id="nombreCliente"></h5>
                    <p>Clases disponibles: <strong id="saldoClases">0</strong></p>
                    <div id="accionesCliente"></div>
                </div>
            </div>
        </div>

        <!-- Lista de clases disponibles -->
        <div id="contenedorClasesVendedor" class="row g-3" style="display:none;">
            <!-- Se llena con AJAX -->
        </div>
    </div>
</div>