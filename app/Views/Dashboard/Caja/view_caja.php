<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="mb-4">
            <h4 class="mb-1">Gestión de Caja</h4>
        </div>
        <!-- End Page Header -->

        <!-- Start Content -->
        <div class="row">
            <!-- Panel de Caja Activa -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Caja Activa</h5>
                            <button class="btn btn-outline-primary" id="btnSeleccionarCaja">
                                <i class="ti ti-switch"></i> Cambiar Caja
                            </button>
                        </div>

                        <div id="cajaActivaInfo" class="alert alert-info">
                            <strong>Selecciona una caja para comenzar.</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones de Caja -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <button class="btn btn-success btn-lg px-4" id="btnAbrirCaja" disabled>
                                <i class="ti ti-cash"></i> Abrir Caja
                            </button>
                            <button class="btn btn-warning btn-lg px-4" id="btnEntregarCaja" disabled>
                                <i class="ti ti-hand-click"></i> Entregar Caja
                            </button>
                            <button class="btn btn-danger btn-lg px-4" id="btnCerrarCaja" disabled>
                                <i class="ti ti-lock"></i> Cerrar Caja
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen del Día -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Resumen del Día</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-3">
                                <h3 id="totalVentas">0</h3>
                                <small>Ventas</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalEfectivo">$0</h3>
                                <small>Efectivo</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalBancolombiaMumeBarre">$0</h3>
                                <small>Bancolombia Barre</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalBancolombiaCasaMume">$0</h3>
                                <small>Bancolombia Casa</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalMercadoPago">$0</h3>
                                <small>Mercado Pago</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalDatafono">$0</h3>
                                <small>Datáfono</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalCortesia">$0</h3>
                                <small>Cortesía</small>
                            </div>
                            <div class="col-3">
                                <h3 id="totalTarjetaRegalo">$0</h3>
                                <small>Tarjeta Regalo</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Movimientos de Caja -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Últimos Movimientos</h6>
                    </div>
                    <div class="card-body">
                        <ul id="listaMovimientos" class="list-group list-group-flush">
                            <li class="list-group-item text-muted">Sin movimientos</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Historial de Ventas del Día -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Ventas del Día</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaVentasHoy" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Hora</th>
                                        <th>Venta #</th>
                                        <th>Cliente</th>
                                        <th>Método</th>
                                        <th>Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se llena con AJAX -->
                                </tbody>
                            </table>
                        </div>
                        <small class="text-muted">Solo ventas registradas hoy.</small>
                    </div>
                </div>
            </div>

            <!-- Historial de Caja -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Historial de Caja</h5>
                        <div class="table-responsive">
                            <table id="tablaHistorialCaja" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Hora</th>
                                        <th>Tipo</th>
                                        <th>Vendedor</th>
                                        <th>Efectivo Anterior</th>
                                        <th>Efectivo Actual</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se llena con AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Content -->
    </div>

    <!-- Modal: Seleccionar Caja -->
    <div class="modal fade" id="modalSeleccionarCaja" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Seleccionar Caja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group" id="listaCajas">
                        <!-- Se llena con AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Abrir Caja -->
    <div class="modal fade" id="modalAbrirCaja" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Abrir Caja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formAbrirCaja">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Efectivo Inicial *</label>
                            <input type="number" class="form-control" name="initial_amount" min="0" step="1000"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>Observaciones</label>
                            <textarea class="form-control" name="observations" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Abrir Caja</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Entregar/Cerrar Caja -->
    <div class="modal fade" id="modalEntregarCaja" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalEntrega">Entregar Caja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEntregarCaja">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Efectivo Contado *</label>
                            <input type="number" class="form-control" name="current_balance" min="0" step="1000"
                                required>
                            <small class="text-muted">Total en efectivo al contar la caja.</small>
                        </div>
                        <div class="mb-3">
                            <label>Observaciones</label>
                            <textarea class="form-control" name="observations" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning" id="btnConfirmarEntrega">Entregar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card-header {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .btn-lg {
        font-size: 1.1rem;
    }

    .list-group-item {
        border-left: 0;
        border-right: 0;
    }

    #tablaVentasHoy th,
    #tablaHistorialCaja th {
        font-weight: 600;
    }

    .badge {
        font-size: 0.85em;
        text-transform: capitalize;
    }
</style>