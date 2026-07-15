<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="mb-4">
            <h4 class="mb-1">Venta de Clases</h4>
        </div>
        <!-- End Page Header -->

        <!-- Start Content -->
        <div class="content pb-0">
            <!-- Modal Historial de Compras -->
            <div id="modalHistorialCompras" class="modal fade" tabindex="-1" role="dialog"
                aria-labelledby="historialComprasLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Historial de compras - <span id="nombreClienteHistorial"></span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="tablaHistorial">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Servicio</th>
                                            <th>Método de pago</th>
                                            <th>Vendido por</th>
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

            <!-- Tabla de Clientes -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tablaClientesVenta" class="table table-nowrap datatable">
                                    <thead>
                                        <tr>
                                            <th>Cliente</th>
                                            <th>Usuario</th>
                                            <th>Clases Disponibles</th>
                                            <th>Última Compra</th>
                                            <th>Opciones</th>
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
        </div>
    </div>

    <!-- Modal: Vender Clase -->
    <div class="offcanvas offcanvas-end offcanvas-large" tabindex="-1" id="offcanvasVenderClase">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-semibold">Vender Clase o Paquete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form id="formVenderClase">
                <input type="hidden" id="user_token" name="user_token">
                <input type="hidden" id="register_id" name="register_id">
                <!-- Cliente -->
                <div class="mb-3">
                    <label>Cliente <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="full_name" disabled>
                </div>

                <!-- Servicio -->
                <div class="mb-3">
                    <label>Servicio/Paquete <span class="text-danger">*</span></label>
                    <select name="service_id" class="form-control" id="service_id" required>
                        <option value="">Seleccionar</option>
                        <!-- Se llenará con AJAX -->
                    </select>
                </div>

                <!-- Método de pago -->
                <div class="mb-3">
                    <label>Método de pago <span class="text-danger">*</span></label>
                    <select name="payment_method_id" class="form-control" required>
                        <option value="">Seleccionar</option>
                        <?php foreach ($paymentMethods as $method): ?>
                            <option value="<?= $method->id ?>"><?= esc($method->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Campo para cupón -->
                <div class="mb-3">
                    <label>Cupón de descuento</label>
                    <div class="input-group">
                        <input type="text" id="couponInput" class="form-control"
                            placeholder="Ingresa tu código de cupón" maxlength="50">
                        <button class="btn btn-outline-secondary" type="button" id="btnAplicarCupon">
                            Aplicar
                        </button>
                    </div>
                    <small class="text-muted">Válido solo para este tipo de servicio.</small>
                    <div id="cuponResultado" class="mt-2" style="display:none;"></div>
                </div>

                <!-- Campo oculto para enviar el ID del cupón -->
                <input type="hidden" name="coupon_id" id="appliedCouponId">

                <div class="d-flex align-items-center justify-content-end mt-4">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Confirmar Venta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .table th,
    .table td {
        vertical-align: middle;
    }
</style>