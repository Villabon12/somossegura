<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Caja - Nueva Venta</h4>
        </div>

        <!-- Cliente -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-8">
                        <input type="text" id="buscadorClienteCaja" class="form-control"
                            placeholder="Buscar cliente por nombre o teléfono...">
                    </div>
                    <div class="col-md-4">
                        <button id="btnBuscarClienteCaja" class="btn btn-primary w-100">Buscar</button>
                    </div>
                </div>
                <div id="panelClienteCaja" class="mt-3" style="display:none;">
                    <p><strong>Cliente:</strong> <span id="nombreClienteCaja">-</span></p>
                    <input type="hidden" id="clienteTokenCaja" value="">
                </div>
            </div>
        </div>

        <!-- Productos y Servicios -->
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Productos</h5>
                    </div>
                    <div class="card-body">
                        <div id="listaProductosCaja">
                            <!-- Se llena con AJAX -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Servicios</h5>
                    </div>
                    <div class="card-body">
                        <div id="listaServiciosCaja">
                            <!-- Se llena con AJAX -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carrito -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Carrito (<span id="contadorCarrito">0</span> ítems)</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Cant.</th>
                            <th>Precio</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="carritoItems">
                        <!-- Ítems aquí -->
                    </tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <!-- Cupón -->
                    <div class="mb-3">
                        <div class="input-group" style="max-width: 300px;">
                            <input type="text" id="couponInputCaja" class="form-control" placeholder="Cupón"
                                maxlength="50">
                            <button class="btn btn-outline-secondary" type="button" id="btnAplicarCuponCaja">
                                Aplicar
                            </button>
                        </div>
                        <div id="cuponResultadoCaja" class="mt-2" style="display:none;"></div>
                    </div>
                    <input type="hidden" id="appliedCouponIdCaja">
                    <h5>Total: $<span id="totalVenta">0</span></h5>
                    <div>
                        <select id="metodoPago" class="form-select"
                            style="width: auto; display: inline-block; margin-right: 10px;">
                            <option value="1">Efectivo</option>
                            <option value="7">Bancolombia Casamume</option>
                            <option value="4">Datafono</option>
                            <option value="5">Cortesia</option>
                            <option value="6">Tarjeta de regalo</option>
                        </select>
                        <button id="btnProcesarVenta" class="btn btn-success" disabled>Procesar Venta</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>