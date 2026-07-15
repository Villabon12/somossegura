<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Transferencias Pendientes</h4>
            <p class="text-muted">Revisa y aprueba los comprobantes de pago por transferencia.</p>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaTransferencias" class="table table-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Servicio</th>
                                        <th>Monto</th>
                                        <th>Fecha</th>
                                        <th>Comprobante</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Comprobante -->
<div class="modal fade" id="modalComprobante" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Comprobante de Pago</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imgComprobante" src="" alt="Comprobante" class="img-fluid"
                    style="max-height: 60vh; object-fit: contain;">
                <iframe id="pdfComprobante" src="" frameborder="0"
                    style="width:100%; height:60vh; display:none;"></iframe>
            </div>
        </div>
    </div>
</div>