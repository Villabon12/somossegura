<div class="page-wrapper">
    <div class="content pb-0">
        <div class="mb-4">
            <h4 class="mb-1">Registrar Entrada de Inventario</h4>
            <p class="text-muted">Agrega stock a un producto existente</p>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <form id="formEntradaInventario">
                            <div class="mb-3">
                                <label class="form-label">Producto <span class="text-danger">*</span></label>
                                <select class="form-select" name="product_id" required>
                                    <option value="">Selecciona un producto</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p->product_id ?>"><?= esc($p->name) ?> <?= $p->brand ? " - {$p->brand}" : '' ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Cantidad a ingresar <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="quantity" min="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Notas (opcional)</label>
                                <textarea class="form-control" name="notes" rows="2" placeholder="Ej: Compra a Proveedor X, factura #123"></textarea>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Registrar Entrada</button>
                                <a type="button" href="<?=base_url('salon/productos')?>" class="btn btn-secondary">Cancelar</a>                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
