<!-- ========================
            Start Page Content
        ========================= -->

<div class="page-wrapper">

    <!-- Start Content -->
    <div class="content pb-0">

        <!-- Page Header -->
        <div class="mb-4">
            <h4 class="mb-1">Gestión de Productos</h4>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <button type="button" class="btn btn-primary" id="btnCrearProducto">
                            <i class="fa fa-plus-circle me-2"></i> Agregar Producto
                        </button>
                        <a type="button" class="btn btn-secondary" href="<?= base_url('salon/inventario/entrada') ?>">
                            <i class="fa fa-plus-circle me-2"></i> Registrar Inventario
                        </a>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaProductos" class="table table-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Precio</th>
                                        <th>Stock</th>
                                        <th>Alerta Mín.</th>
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

    <!-- Modal Crear/Editar Producto -->
    <div class="offcanvas offcanvas-end offcanvas-large" tabindex="-1" id="offcanvasProducto">
        <div class="offcanvas-header border-bottom">
            <h5 class="fw-semibold" id="tituloModalProducto">Crear Producto</h5>
            <button type="button"
                class="btn-close custom-btn-close border p-1 me-0 d-flex align-items-center justify-content-center rounded-circle"
                data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <form id="formProducto">
                <input type="hidden" id="product_id" name="product_id">

                <!-- Basic Info -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Nombre del producto <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Marca</label>
                            <input type="text" class="form-control" name="brand">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Precio de venta <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="price_per_unit" required>
                        </div>
                    </div>

                    <!-- Solo visible al crear -->
                    <div class="col-md-6 initial-stock-field">
                        <div class="mb-3">
                            <label class="form-label">Stock inicial <span class="text-muted">(solo al
                                    crear)</span></label>
                            <input type="number" step="0.01" class="form-control" name="initial_stock" value="0">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Alerta de stock mínimo</label>
                            <input type="number" step="0.01" class="form-control" name="min_stock_alert" value="0">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select class="form-control" name="is_active">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>

                    <input type="hidden" name="sede_id" value="1">
                </div>

                <div class="d-flex align-items-center justify-content-end mt-4">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="offcanvas">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Eliminar Producto -->
    <div class="modal fade" id="modalEliminarProducto" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm rounded-0">
            <div class="modal-content rounded-0">
                <div class="modal-body p-4 text-center position-relative">
                    <div class="mb-3 position-relative z-1">
                        <span class="avatar avatar-xl badge-soft-danger border-0 text-danger rounded-circle">
                            <i class="ti ti-trash fs-24"></i>
                        </span>
                    </div>
                    <h5 class="mb-1">¿Eliminar producto?</h5>
                    <p class="mb-3">Esta acción desactivará el producto. ¿Estás seguro?</p>
                    <input type="hidden" id="eliminar_producto_id">

                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-light me-2 w-100" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-danger w-100" id="btnConfirmarEliminarProducto">Sí,
                            eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>