<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="container-fluid px-0 py-4">

    <!-- Barra superior de acciones -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" style="max-width: 900px; margin: 0 auto;">
        <div>
            <a href="<?= base_url('recetas') ?>" class="btn btn-volver text-decoration-none shadow-sm">
                <i class="fa-solid fa-arrow-left me-2"></i> Volver
            </a>
        </div>

        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-volver shadow-sm">
                <i class="fa-solid fa-print me-2"></i> Imprimir
            </button>
            <a href="<?= base_url('recetas/editar/' . $receta['Id_receta']) ?>" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background-color: var(--vino); border: none;">
                <i class="fa-solid fa-pen me-2"></i> Editar
            </a>
        </div>
    </div>

    <!-- Tarjeta Blanca Principal -->
    <div class="view-recipe-card">
        
        <!-- Encabezado de la receta -->
        <div class="text-center mb-5">
            <h1 class="view-recipe-title"><?= esc($receta['nombre_postre']) ?></h1>
            <span class="badge-porciones">
                <i class="fa-solid fa-chart-pie me-2 text-muted"></i><?= esc($receta['porciones']) ?> Porciones
            </span>
        </div>

        <!-- Lista de Ingredientes -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-7">
                <h5 class="fw-bold mb-3 text-dark border-bottom pb-2" style="font-size: 1.1rem;">
                    <i class="fa-solid fa-basket-shopping me-2 text-muted"></i>Ingredientes
                </h5>
                
                <ul class="ingredient-list">
                    <?php if (!empty($detalles)): ?>
                        <?php foreach ($detalles as $det): ?>
                            <?php
                            $lbl = 'Und';
                            $cant = (float)$det['cantidad_requerida'];
                            switch ($det['Id_unidad_base']) {
                                case 1: $lbl = 'g'; break;
                                case 2: $lbl = 'Kg'; break;
                                case 3: $lbl = 'ml'; break;
                                case 4: $lbl = 'Lt'; break;
                            }
                            ?>
                            <li>
                                <span><?= esc($det['nombre_ingrediente']) ?></span>
                                <span><?= $cant ?> <?= $lbl ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="text-muted justify-content-center">No hay ingredientes registrados en esta receta.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Cajas de Costo y Precio -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-7">
                <div class="row g-4">
                    
                    <!-- Caja Costo de Inversión -->
                    <div class="col-md-6">
                        <div class="price-box costo">
                            <span class="box-label">COSTO DE INVERSIÓN</span>
                            <div class="box-value">$ <?= number_format($receta['costo_ingredientes'], 2, '.', ',') ?></div>
                            <span class="box-subtext">Total Insumos</span>
                        </div>
                    </div>

                    <!-- Caja Precio de Venta -->
                    <div class="col-md-6">
                        <div class="price-box precio">
                            <span class="box-label">PRECIO VENTA</span>
                            <div class="box-value">$ <?= number_format($receta['precio_venta_sug'], 2, '.', ',') ?></div>
                            <span class="box-subtext">Sugerido (Final)</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Notas adicionales -->
        <?php if (!empty($receta['notas'])): ?>
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="p-4 rounded-4 bg-light border mt-4">
                        <h6 class="fw-bold mb-2 text-dark"><i class="fa-solid fa-sticky-note me-2 text-warning"></i>Notas de preparación</h6>
                        <p class="mb-0 text-muted" style="font-size: 0.9rem; line-height: 1.6;"><?= nl2br(esc($receta['notas'])) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/recetas.css') ?>">
<style>
    /* Ocultar botones y ajustar fondo al imprimir */
    @media print {
        .btn, .btn-volver { display: none !important; }
        body { background-color: #FFFFFF !important; background-image: none !important; }
        .view-recipe-card { box-shadow: none !important; border: none !important; padding: 0 !important; }
        .price-box { border: 1px solid #ddd !important; }
    }
</style>
<?= $this->endSection() ?>