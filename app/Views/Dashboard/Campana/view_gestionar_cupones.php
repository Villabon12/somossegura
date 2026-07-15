<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="mb-4">
            <h4 class="mb-1">Gestionar Cupones</h4>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <button type="button" class="btn btn-primary" id="btnCrearCupon">
                            <i class="fa fa-plus-circle me-2"></i> Crear Cupón
                        </button>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaCupones" class="table table-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Tipo</th>
                                        <th>Valor</th>
                                        <th>Aplica a</th>
                                        <th>Válido desde</th>
                                        <th>Válido hasta</th>
                                        <th>Usos</th>
                                        <th>Estado</th>
                                        <th>Opciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se llena con AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div><!-- end card body -->
                </div><!-- end card -->
            </div><!-- end col -->
        </div>
        <!-- end row -->

    </div>
    <!-- End Content -->

    <!-- Modal Crear/Editar Cupón -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCupon">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-semibold" id="tituloModalCupon">Crear Cupón</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form id="formCupon">
                <input type="hidden" id="coupon_id" name="coupon_id">

                <div class="mb-3">
                    <label class="form-label">Código del cupón <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="code" placeholder="Ej: WELCOME10" maxlength="50" required>
                    <small class="form-text text-muted">Solo letras, números y guiones permitidos.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="description" rows="2"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tipo de descuento <span class="text-danger">*</span></label>
                            <select class="form-select" name="discount_type" required>
                                <option value="percentage">Porcentaje (%)</option>
                                <option value="fixed">Monto fijo ($)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Valor <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="discount_value" min="0.01" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Aplica a <span class="text-danger">*</span></label>
                    <select class="form-select" name="applies_to" required>
                        <option value="all">Todos los servicios</option>
                        <option value="salon">Solo salón</option>
                        <option value="barre">Solo barre (pilates)</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Válido desde <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="valid_from" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Válido hasta <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="valid_until" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Límite de usos (opcional)</label>
                    <input type="number" class="form-control" name="max_uses" min="1" placeholder="Dejar vacío para ilimitado">
                    <small class="form-text text-muted">Si no se especifica, el cupón será ilimitado.</small>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">Activo</label>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>