<style>
    .wallet-card {
        background: linear-gradient(135deg, #5a3d28 0%, #72543d 100%);
        border-radius: 15px;
        padding: 30px;
        color: white;
        box-shadow: 0 10px 30px rgba(159, 103, 71, 0.4);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .wallet-card::before {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -100px;
        right: -100px;
    }

    .balance-label {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 10px;
    }

    .balance-amount {
        font-size: 48px;
        font-weight: bold;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .wallet-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .wallet-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
    }

    .actions {
        display: grid;
        grid-template-columns: 1fr;
        gap: 15px;
        margin-bottom: 30px;
    }

    .action-btn {
        background: linear-gradient(135deg, #5a3d28 0%, #72543d 100%);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        font-weight: 600;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin: 25px 0;
    }

    .service-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
        cursor: pointer;
        background: #fff;
    }

    .service-card:hover {
        border-color: #5a3d28;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(90, 61, 40, 0.15);
    }

    .service-card.selected {
        border-color: #5a3d28;
        background-color: #fdf8f5;
    }

    .service-name {
        font-weight: bold;
        font-size: 18px;
        margin: 10px 0 8px;
        color: #333;
    }

    .service-price {
        font-size: 20px;
        color: #5a3d28;
        font-weight: bold;
    }

    .service-desc {
        font-size: 13px;
        color: #6c757d;
        margin-top: 8px;
    }

    .transactions {
        margin-top: 20px;
    }

    .transactions h3 {
        color: #333;
        font-size: 18px;
        margin-bottom: 15px;
    }

    .transaction-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .transaction-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 18px;
    }

    .transaction-icon.income {
        background: #d4edda;
        color: #28a745;
    }

    .transaction-icon.expense {
        background: #f8d7da;
        color: #dc3545;
    }

    .transaction-details h4 {
        color: #333;
        font-size: 14px;
        margin-bottom: 3px;
    }

    .transaction-details p {
        color: #999;
        font-size: 12px;
    }

    .transaction-amount {
        font-size: 16px;
        font-weight: bold;
    }

    .transaction-amount.income {
        color: #28a745;
    }

    .transaction-amount.expense {
        color: #dc3545;
    }
</style>

<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Comprar Clase</h4>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <!-- Clases disponibles -->
                        <div class="wallet-card">
                            <div class="balance-label">Clases Disponibles para Reservar</div>
                            <div class="balance-amount" id="clasesDisponibles">0</div>
                            <div class="wallet-info">
                                <div class="wallet-icon">🧘‍♀️</div>
                            </div>
                        </div>

                        <!-- Servicios para comprar -->
                        <h3 class="mt-4">Paquetes Disponibles</h3>
                        <div class="services-grid" id="servicesGrid">
                            <!-- Se llena con AJAX -->
                        </div>

                        <!-- Historial de redenciones -->
                        <div class="transactions">
                            <h3>Historial de Clases Redimidas</h3>
                            <div id="transactionsList">
                                <!-- Se llena con AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Comprar Clases -->
<div class="offcanvas offcanvas-end offcanvas-large" tabindex="-1" id="offcanvasRecargarBilletera">
    <div class="offcanvas-header border-bottom">
        <h5 class="fw-semibold">Comprar Clases</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form id="formRecargaCliente">
            <input type="hidden" name="service_id" id="selectedServiceId" required>
            <div class="mb-3">
                <label>Paquete seleccionado *</label>
                <div class="form-control" id="selectedServiceDisplay">Ninguno</div>
            </div>

            <div class="mb-3">
                <label>Método de pago *</label>
                <select name="payment_method_id" class="form-control" required>
                    <option value="">Seleccionar</option>
                    <option value="3">Mercado Pago</option>
                    <option value="2">Transferencia Bancaria</option>
                </select>
            </div>

            <div class="mb-3">
                <small class="text-muted">Si quieres realizar pagos en efectivo, puedes ir directamente a la
                    sede</small> <br>
            </div>

            <div id="comprobanteField" class="mb-3" style="display:none;">
                <label>Comprobante de transferencia *</label>
                <input type="file" name="comprobante" class="form-control" accept="image/*,.pdf" required>
                <small class="text-muted">JPG, PNG o PDF</small> <br>
                <small>Solo se aceptarán transferencia a las siguientes cuenta:</small>
                <div class="mt-2">
                    <strong>Cuenta Bancolombia Ahorros</strong><br>
                    Titular: Juan david lopez caballero<br>
                    Num: 29100014801<br>
                    llave: @juanl234<br>
                </div>
            </div>

            <!-- Campo para cupón -->
            <div class="mb-3">
                <label>Cupón de descuento</label>
                <div class="input-group">
                    <input type="text" id="couponInput" class="form-control" placeholder="Ingresa tu código de cupón"
                        maxlength="50">
                    <button class="btn btn-outline-secondary" type="button" id="btnAplicarCupon">
                        Aplicar
                    </button>
                </div>
                <small class="text-muted">Válido solo para este tipo de servicio.</small>
                <div id="cuponResultado" class="mt-2" style="display:none;"></div>
            </div>

            <!-- Campo oculto para enviar el ID del cupón -->
            <input type="hidden" name="coupon_id" id="appliedCouponId">

            <button type="submit" class="btn btn-primary">Confirmar Compra</button>
        </form>
    </div>
</div>