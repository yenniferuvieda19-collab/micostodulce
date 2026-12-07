<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<!-- Pasamos los datos actuales a JS -->
<script>
    window.INGREDIENTES_DISPONIBLES = <?= json_encode($ingredientes) ?>;
    window.DETALLES_ACTUALES = <?= json_encode($detalles) ?>;
</script>

<div class="container-fluid px-0">

    <!-- Encabezado (Hero) -->
    <div class="page-hero mb-4 bg-white">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="header-icon bg-pastel-rosa text-vino mb-3" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Cuaderno de cocina</span>
                <h1 class="mt-2 mb-2">Editar receta</h1>
                <p>Modifica los ingredientes o el procedimiento de tu receta.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('recetas') ?>" class="btn btn-light rounded-3 px-4 py-2 bg-white border">
                    <i class="fa-solid fa-arrow-left me-2"></i> Volver
                </a>
            </div>
        </div>
    </div>

    <form action="<?= base_url('recetas/actualizar/' . $receta['Id_receta']) ?>" method="POST" id="formReceta">
        <div class="row g-4 mb-5">
            
            <!-- COLUMNA IZQUIERDA -->
            <div class="col-lg-8">
                <!-- Datos Generales -->
                <div class="card border-0 shadow-sm mb-4 p-4">
                    <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Datos de la receta</h5>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold text-muted small">Nombre del postre</label>
                            <input type="text" name="nombre" class="form-control custom-input" value="<?= esc($receta['nombre_postre']) ?>" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold text-muted small">Porciones</label>
                            <input type="number" name="porciones" class="form-control custom-input" value="<?= esc($receta['porciones']) ?>" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold text-success small">Ganancia (%)</label>
                            <div class="input-group">
                                <input type="number" step="1" name="ganancia" class="form-control custom-input" value="<?= esc($receta['porcentaje_ganancia']) ?>" required>
                                <span class="input-group-text bg-success text-white border-success">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ingredientes Dinámicos con Scroll en Móvil -->
                <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold" style="font-family: 'Playfair Display', serif;">
                            <i class="fa-solid fa-blender me-2" style="color: var(--vino);"></i>Ingredientes
                        </h5>
                        <div class="bg-light px-3 py-2 rounded-pill border d-flex align-items-center">
                            <small class="text-muted fw-bold me-2">COSTO TOTAL:</small>
                            <span id="displayTotalCosto" class="fw-bold text-danger fs-5">$ 0.00</span>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <!-- Añadimos table-responsive y min-width -->
                        <div class="table-responsive w-100">
                            <table class="table align-middle mb-0" id="tablaIngredientes" style="min-width: 700px;">
                                <thead class="bg-light">
                                    <tr class="text-secondary small text-uppercase">
                                        <th style="width: 35%;" class="ps-4">Ingrediente</th>
                                        <th style="width: 20%;" class="text-center">Costo Unitario</th>
                                        <th style="width: 25%;">Cantidad a Usar</th>
                                        <th style="width: 15%;" class="text-end">Subtotal</th>
                                        <th style="width: 5%;" class="pe-4"></th>
                                    </tr>
                                </thead>
                                <tbody id="listaIngredientes">
                                    <!-- Las filas se inyectan vía JS -->
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 border-top">
                            <button type="button" class="btn btn-light text-primary fw-bold w-100 border-dashed py-3" onclick="agregarFila()">
                                <i class="fa-solid fa-plus me-2"></i>Agregar nuevo ingrediente
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notas -->
                <div class="card border-0 shadow-sm mb-4 p-4">
                    <label class="form-label fw-bold text-muted small" for="notas">Detalles de la preparación (Opcional)</label>
                    <textarea name="notas" id="notas" class="form-control custom-input" rows="4" style="border-left: 4px solid var(--vino); resize: none;" placeholder="Describe aquí el paso a paso..."><?= isset($receta['notas']) ? esc($receta['notas']) : '' ?></textarea>
                </div>
            </div>

            <!-- COLUMNA DERECHA: Costos Indirectos -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4 p-4">
                    <h5 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif;">
                        <i class="fa-solid fa-hand-holding-dollar me-2" style="color: var(--vino);"></i>Costos Indirectos
                    </h5>
                    <div class="row g-2">
                        <?php if(!empty($gastos)): ?>
                            <?php foreach($gastos as $gasto): ?>
                                <div class="col-12">
                                    <div class="form-check p-3 border rounded bg-light custom-check-card position-relative d-flex align-items-center">
                                        <!-- Aquí se marcan los que ya venían en la BD -->
                                        <input class="form-check-input position-absolute ms-3 check-gasto" type="checkbox" name="gasto_id[]" value="<?= $gasto['Id_gasto'] ?>" data-precio="<?= $gasto['precio_unitario'] ?>" data-fijo="<?= $gasto['es_fijo'] ?>" id="gasto_<?= $gasto['Id_gasto'] ?>" onchange="calcularTotalGeneral()" <?= (isset($gastos_receta) && in_array($gasto['Id_gasto'], $gastos_receta)) ? 'checked' : '' ?> style="transform: scale(1.2);">
                                        
                                        <label class="form-check-label w-100 ps-5 cursor-pointer d-flex justify-content-between align-items-center" for="gasto_<?= $gasto['Id_gasto'] ?>">
                                            <div>
                                                <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;"><?= esc($gasto['nombre_gasto']) ?></span>
                                                <small class="text-muted" style="font-size: 0.7rem;"><?= esc($gasto['categoria']) ?></small>
                                            </div>
                                            <span class="badge bg-white text-dark border <?= $gasto['es_fijo'] ? 'border-success text-success' : 'border-primary text-primary' ?>">
                                                <?= $gasto['es_fijo'] ? '$' : '' ?><?= number_format($gasto['precio_unitario'], 2) ?><?= !$gasto['es_fijo'] ? '%' : '' ?>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-0">
                                    <i class="fa-solid fa-triangle-exclamation me-3 fs-4"></i>
                                    <div>
                                        <strong>No hay costos indirectos.</strong><br>
                                        <a href="<?= base_url('gastos') ?>" class="alert-link">Agrégalos aquí.</a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Botón Guardar -->
                <div class="card border-0 shadow-sm p-4 bg-pastel-rosa">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="eyebrow text-vino">COSTO TOTAL</span>
                        <span id="displayTotalCosto" class="fw-bold text-vino" style="font-family: 'Playfair Display', serif; font-size: 1.8rem;">$ 0.00</span>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg py-3 rounded-3 fw-bold shadow-sm">
                            <i class="fa-solid fa-arrows-rotate me-2"></i>ACTUALIZAR RECETA
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/recetas.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/recetas.js') ?>"></script>
<?= $this->endSection() ?>