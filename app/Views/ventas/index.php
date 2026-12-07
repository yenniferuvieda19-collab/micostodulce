<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<?php if (session()->getFlashdata('mensaje_exito')): ?>
    <div id="flash-mensaje-exito" data-mensaje="<?= session()->getFlashdata('mensaje_exito') ?>" style="display:none;"></div>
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
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Registro de ingresos</span>
                <h1 class="mt-2 mb-2">Mis Ventas</h1>
                <p>Registra los ingresos diarios de tus productos.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('ventas/crear') ?>" class="btn btn-primary btn-nuevo">
                    <i class="fa-solid fa-plus me-2"></i> Nueva Venta
                </a>
            </div>
        </div>
    </div>

    <!-- Tabla de Ventas -->
    <div class="table-container">
        <div class="table-container-header">
            <div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Historial</span>
                <h4 class="mb-0 fw-bold mt-1" style="font-family: 'Playfair Display', serif;">Listado de ventas</h4>
                <small class="text-muted"><?= count($ventas ?? []) ?> registros</small>
            </div>
            <div class="search-box">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" class="form-control" placeholder="Buscar...">
                </div>
            </div>
        </div>

        <!-- Vista PC -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Producto</th>
                        <th class="text-center">Cant.</th>
                        <th class="text-center">Precio Unit.</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Fecha</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($ventas)): ?>
                        <?php foreach ($ventas as $index => $v): ?>
                            <?php
                            $colores = ['rosa', 'beige', 'verde'];
                            $colorClass = $colores[$index % 3];
                            ?>
                            <tr>
                                <td class="ps-4" data-label="Producto">
                                    <div class="d-flex align-items-center">
                                        <div class="insumo-icon <?= $colorClass ?>"><i class="fa-solid fa-utensils"></i></div>
                                        <span class="fw-semibold text-dark"><?= esc($v['nombre_receta']) ?></span>
                                    </div>
                                </td>
                                <td class="text-center" data-label="Cant.">
                                    <span class="badge-presentacion"><?= esc($v['cantidad_vendida']) ?> ud</span>
                                </td>
                                <td class="text-center fw-bold text-muted" data-label="Precio Unit.">
                                    $<?= number_format($v['precio_unitario'], 2, '.', ',') ?>
                                </td>
                                <td class="text-center fw-bold" data-label="Total" style="color: var(--success);">
                                    $<?= number_format($v['precio_venta_total'], 2, '.', ',') ?>
                                </td>
                                <td class="text-center text-muted" data-label="Fecha">
                                    <?= date('d/m/Y', strtotime($v['fecha_venta'])) ?>
                                </td>
                                <td class="text-end pe-4" data-label="Acciones">
                                    <a href="<?= base_url('ventas/detalle/' . $v['Id_venta']) ?>" class="btn-action" title="Ver detalle"><i class="fa-regular fa-eye"></i></a>
                                    <button data-url="<?= base_url('ventas/eliminar/' . $v['Id_venta']) ?>" class="btn-action btn-eliminar" title="Eliminar"><i class="fa-regular fa-trash-can"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No hay ventas registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Vista Móvil -->
        <div class="d-block d-md-none p-3">
            <?php if (!empty($ventas)): ?>
                <?php foreach ($ventas as $index => $v): ?>
                    <?php 
                    $colores = ['rosa', 'beige', 'verde'];
                    $colorClass = $colores[$index % 3];
                    ?>
                    <div class="mobile-card mb-3 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <div class="insumo-icon <?= $colorClass ?>"><i class="fa-solid fa-utensils"></i></div>
                                <span class="fw-bold text-dark"><?= esc($v['nombre_receta']) ?></span>
                            </div>
                            <span class="badge-presentacion"><?= esc($v['cantidad_vendida']) ?> ud</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small fw-bold">Precio Unit.</span>
                            <span class="fw-bold">$<?= number_format($v['precio_unitario'], 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">Total</span>
                            <span class="fw-bold text-success">$<?= number_format($v['precio_venta_total'], 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="text-muted small"><i class="fa-regular fa-calendar me-1"></i><?= date('d/m/Y', strtotime($v['fecha_venta'])) ?></span>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('ventas/detalle/' . $v['Id_venta']) ?>" class="btn btn-light btn-sm border rounded-pill px-3"><i class="fa-regular fa-eye text-primary"></i></a>
                                <button data-url="<?= base_url('ventas/eliminar/' . $v['Id_venta']) ?>" class="btn btn-light btn-sm border rounded-pill px-3 btn-eliminar"><i class="fa-regular fa-trash-can text-danger"></i></button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted">No hay ventas registradas.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/ventas.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/ingredientes.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/ventas.js') ?>"></script>
<?= $this->endSection() ?>