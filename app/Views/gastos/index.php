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
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Gastos Operativos</span>
                <h1 class="mt-2 mb-2">Costos Indirectos</h1>
                <p>Gestiona traslados, servicios, mano de obra y empaques.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('gastos/crear') ?>" class="btn btn-primary btn-nuevo">
                    <i class="fa-solid fa-plus me-2"></i> Nuevo Gasto
                </a>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="table-container">
        <div class="table-container-header">
            <div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Vista general</span>
                <h4 class="mb-0 fw-bold mt-1" style="font-family: 'Playfair Display', serif;">Listado de gastos</h4>
                <small class="text-muted"><?= count($gastos ?? []) ?> registros</small>
            </div>
            
            <div class="search-box">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" class="form-control" placeholder="Buscar...">
                </div>
            </div>
        </div>

        <!-- 1. VISTA PC: Tabla Tradicional -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Concepto</th>
                        <th class="text-center">Categoría</th>
                        <th class="text-center">Costo Unitario</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($gastos)): ?>
                        <?php foreach ($gastos as $gasto): ?>
                            <?php
                            $nombre = mb_strtolower($gasto['nombre_gasto']);
                            $categoriaClase = 'otro'; $textoBadge = 'Otro'; $icono = 'fa-tag';
                            if (strpos($nombre, 'delivery') !== false || strpos($nombre, 'envio') !== false || strpos($nombre, 'transporte') !== false) {
                                $categoriaClase = 'delivery'; $textoBadge = 'Delivery'; $icono = 'fa-motorcycle';
                            } elseif (strpos($nombre, 'mano') !== false || strpos($nombre, 'obra') !== false || strpos($nombre, 'luz') !== false || strpos($nombre, 'gas') !== false || strpos($nombre, 'servicio') !== false) {
                                $categoriaClase = 'servicios'; $textoBadge = 'Servicios Básicos'; $icono = 'fa-bolt';
                            } elseif (strpos($nombre, 'empaque') !== false || strpos($nombre, 'caja') !== false) {
                                $categoriaClase = 'empaques'; $textoBadge = 'Empaques'; $icono = 'fa-box-open';
                            }
                            ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-dark align-middle"><?= esc($gasto['nombre_gasto']) ?></td>
                                <td class="text-center align-middle">
                                    <span class="badge-categoria <?= $categoriaClase ?>"><i class="fa-solid <?= $icono ?>"></i> <?= esc($textoBadge) ?></span>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fw-bold" style="color: var(--vino);">
                                        <?php if ($gasto['es_fijo'] == 1): ?> $ <?= number_format($gasto['precio_unitario'], 2, '.', ',') ?>
                                        <?php else: ?> <?= number_format($gasto['precio_unitario'], 2, '.', ',') ?> % <?php endif; ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4 align-middle">
                                    <a href="<?= base_url('gastos/editar/' . $gasto['Id_gasto']) ?>" class="btn-action" title="Editar"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <button data-url="<?= base_url('gastos/borrar/' . $gasto['Id_gasto']) ?>" class="btn-action btn-eliminar" title="Eliminar"><i class="fa-regular fa-trash-can"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">No tienes costos indirectos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 2. VISTA MÓVIL: Tarjetas Independientes -->
        <div class="d-block d-md-none p-3 mobile-cards-container">
            <?php if (!empty($gastos)): ?>
                <?php foreach ($gastos as $gasto): ?>
                    <?php
                    // Repetimos la lógica de categorización
                    $nombre = mb_strtolower($gasto['nombre_gasto']);
                    $categoriaClase = 'otro'; $textoBadge = 'Otro'; $icono = 'fa-tag';
                    if (strpos($nombre, 'delivery') !== false) { $categoriaClase = 'delivery'; $textoBadge = 'Delivery'; $icono = 'fa-motorcycle'; }
                    elseif (strpos($nombre, 'mano') !== false || strpos($nombre, 'servicio') !== false) { $categoriaClase = 'servicios'; $textoBadge = 'Servicios Básicos'; $icono = 'fa-bolt'; }
                    elseif (strpos($nombre, 'empaque') !== false) { $categoriaClase = 'empaques'; $textoBadge = 'Empaques'; $icono = 'fa-box-open'; }
                    ?>
                    <div class="mobile-card mb-3 p-3 border rounded-3 bg-white shadow-sm">
                        <!-- Concepto (Destacado arriba) -->
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <span class="fw-bold text-dark fs-6"><?= esc($gasto['nombre_gasto']) ?></span>
                            <span class="badge-categoria <?= $categoriaClase ?>"><i class="fa-solid <?= $icono ?>"></i> <?= esc($textoBadge) ?></span>
                        </div>
                        
                        <!-- Fila Costo -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small fw-bold text-uppercase">Costo Unitario</span>
                            <span class="fw-bold" style="color: var(--vino); font-size: 1.1rem;">
                                <?php if ($gasto['es_fijo'] == 1): ?> $ <?= number_format($gasto['precio_unitario'], 2, '.', ',') ?>
                                <?php else: ?> <?= number_format($gasto['precio_unitario'], 2, '.', ',') ?> % <?php endif; ?>
                            </span>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="<?= base_url('gastos/editar/' . $gasto['Id_gasto']) ?>" class="btn btn-light btn-sm border rounded-pill px-3">
                                <i class="fa-regular fa-pen-to-square me-1 text-primary"></i> Editar
                            </a>
                            <button data-url="<?= base_url('gastos/borrar/' . $gasto['Id_gasto']) ?>" class="btn btn-light btn-sm border rounded-pill px-3 btn-eliminar">
                                <i class="fa-regular fa-trash-can me-1 text-danger"></i> Borrar
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-hand-holding-dollar fa-3x mb-3 opacity-25"></i>
                    <p class="mb-0">No tienes costos indirectos registrados.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/gastos.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/ingredientes.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/gastos.js') ?>"></script>
<?= $this->endSection() ?>