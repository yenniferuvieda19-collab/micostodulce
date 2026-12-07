<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<?php if (session()->getFlashdata('mensaje')): ?>
    <div id="flash-mensaje-exito" data-mensaje="<?= session()->getFlashdata('mensaje') ?>" style="display:none;"></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div id="flash-mensaje-error" data-mensaje="<?= session()->getFlashdata('error') ?>" style="display:none;"></div>
<?php endif; ?>

<div class="container-fluid px-0">

    <!-- Encabezado (Hero) -->
    <div class="page-hero mb-4 bg-white">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="header-icon bg-pastel-rosa text-vino mb-3" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-blender"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Inventario activo</span>
                <h1 class="mt-2 mb-2">Control de Producción</h1>
                <p>Conoce el stock disponible y el valor de cada lote elaborado.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('inventario/crear') ?>" class="btn btn-primary btn-nuevo">
                    <i class="fa-solid fa-plus me-2"></i> Nueva producción
                </a>
            </div>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card card-hover">
                <div class="stat-icon vino"><i class="fa-solid fa-layer-group"></i></div>
                <div class="stat-info">
                    <h4><?= count($producciones ?? []) ?></h4>
                    <small>Lotes registrados</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card card-hover">
                <div class="stat-icon verde"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div class="stat-info">
                    <?php 
                        $totalUnidades = 0;
                        if(!empty($producciones)) {
                            foreach($producciones as $p) { $totalUnidades += $p['cantidad_producida']; }
                        }
                    ?>
                    <h4><?= $totalUnidades ?></h4>
                    <small>Unidades disponibles</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card card-hover">
                <div class="stat-icon amarillo"><i class="fa-solid fa-sack-dollar"></i></div>
                <div class="stat-info">
                    <?php 
                        $totalInvertido = 0;
                        if(!empty($producciones)) {
                            foreach($producciones as $p) { $totalInvertido += ($p['costo_unitario'] * $p['cantidad_producida']); }
                        }
                    ?>
                    <h4>$ <?= number_format($totalInvertido, 2, ',', '.') ?></h4>
                    <small>Valor de producción</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Producción -->
    <div class="table-container">
        <div class="table-container-header">
            <div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Vista general</span>
                <h4 class="mb-0 fw-bold mt-1" style="font-family: 'Playfair Display', serif;">Listado de producción</h4>
                <small class="text-muted"><?= count($producciones ?? []) ?> registros</small>
            </div>
            
            <!-- Buscador -->
            <div class="search-box">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" class="form-control" placeholder="Buscar...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Producto / Receta</th>
                        <th class="text-center">Fecha Prod.</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Costo Unit.</th>
                        <th class="text-center">Ganancia Est.</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($producciones)): ?>
                        <?php foreach ($producciones as $index => $prod): ?>
                            <?php
                            $colores = ['rosa', 'beige', 'verde'];
                            $colorClass = $colores[$index % 3];
                            $nombreReceta = $prod['nombre_postre'] ?? $prod['nombre_receta'] ?? 'Sin nombre';
                            
                            // Cálculo de ganancia estimada (Precio venta - Costo)
                            $recetaModel = new \App\Models\RecetaModel();
                            $recetaInfo = $recetaModel->find($prod['Id_receta']);
                            $precioSug = $recetaInfo ? $recetaInfo['precio_venta_sug'] : 0;
                            $gananciaTotal = $precioSug - $prod['costo_unitario']; 
                            ?>
                            <tr>
                                <td class="ps-4" data-label="Producto">
                                    <div class="d-flex align-items-center">
                                        <div class="insumo-icon <?= $colorClass ?>">
                                            <i class="fa-solid fa-cake-candles"></i>
                                        </div>
                                        <span class="fw-semibold text-dark"><?= esc($nombreReceta) ?></span>
                                    </div>
                                </td>
                                <td class="text-center text-muted" data-label="Fecha">
                                    <?= date('d/m/Y', strtotime($prod['fecha_produccion'])) ?>
                                </td>
                                <td class="text-center" data-label="Stock">
                                    <span class="badge-presentacion"><?= esc($prod['cantidad_producida']) ?> und</span>
                                </td>
                                <td class="text-center fw-bold text-muted" data-label="Costo Unit.">
                                    $<?= number_format($prod['costo_unitario'], 2, '.', ',') ?>
                                </td>
                                <td class="text-center fw-bold" data-label="Ganancia" style="color: var(--success);">
                                    $<?= number_format($gananciaTotal, 2, '.', ',') ?>
                                </td>
                                <td class="text-end pe-4" data-label="Acciones">
                                    <a href="<?= base_url('inventario/ver/' . $prod['Id_produccion']) ?>" class="btn-action" title="Ver detalle">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <button data-url="<?= base_url('inventario/eliminar/' . $prod['Id_produccion']) ?>" class="btn-action btn-eliminar" title="Eliminar">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open d-block fs-2 mb-3 opacity-25"></i>
                                No hay producciones activas registradas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/ingredientes.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/inventario.js') ?>"></script>
<?= $this->endSection() ?>