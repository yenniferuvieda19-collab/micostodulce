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
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Despensa y compras</span>
                <h1 class="mt-2 mb-2">Insumos</h1>
                <p>Organiza tus ingredientes, presentaciones y costos de compra.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('ingredientes/crear') ?>" class="btn btn-primary btn-nuevo">
                    <i class="fa-solid fa-plus me-2"></i> Nuevo insumo
                </a>
            </div>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card card-hover">
                <div class="stat-icon vino"><i class="fa-solid fa-box"></i></div>
                <div class="stat-info">
                    <h4><?= count($ingredientes ?? []) ?></h4>
                    <small>Insumos registrados</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card card-hover">
                <div class="stat-icon amarillo"><i class="fa-solid fa-list"></i></div>
                <div class="stat-info">
                    <h4>4</h4>
                    <small>Unidades de medida</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card card-hover">
                <div class="stat-icon verde"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="stat-info">
                    <?php 
                        $totalInvertido = 0;
                        if(!empty($ingredientes)) {
                            foreach($ingredientes as $i) {
                                $totalInvertido += ($i['costo_unidad'] * $i['cantidad_paquete']);
                            }
                        }
                    ?>
                    <h4><?= number_format($totalInvertido, 2, ',', '.') ?> $</h4>
                    <small>Valor de compra registrado</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Insumos -->
    <div class="table-container">
        <div class="table-container-header">
            <div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Vista general</span>
                <h4 class="mb-0 fw-bold mt-1" style="font-family: 'Playfair Display', serif;">Listado de insumos</h4>
                <small class="text-muted"><?= count($ingredientes ?? []) ?> registros</small>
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
                        <th class="ps-4">INSUMO</th>
                        <th>PRESENTACIÓN</th>
                        <th>COSTO DE COMPRA</th>
                        <th>COSTO UNITARIO</th>
                        <th class="text-end pe-4">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($ingredientes)): ?>
                        <?php foreach ($ingredientes as $index => $ing): ?>
                            <?php
                            $lbl = 'Und';
                            switch ($ing['Id_unidad_base']) {
                                case 1: $lbl = 'g'; break;
                                case 2: $lbl = 'kg'; break;
                                case 3: $lbl = 'ml'; break;
                                case 4: $lbl = 'l'; break;
                            }
                            $colores = ['beige', 'rosa', 'beige', 'rosa', 'verde'];
                            $colorClass = $colores[$index % 5];
                            ?>
                            <tr>
                                <td class="ps-4" data-label="Insumo">
                                    <div class="d-flex align-items-center">
                                        <div class="insumo-icon <?= $colorClass ?>">
                                            <i class="fa-solid fa-cube"></i>
                                        </div>
                                        <span class="fw-semibold text-dark"><?= esc($ing['nombre_ingrediente']) ?></span>
                                    </div>
                                </td>
                                <td data-label="Presentación">
                                    <span class="badge-presentacion">
                                        <?= floatval($ing['cantidad_paquete']) ?> <?= $lbl ?>
                                    </span>
                                </td>
                                <td class="text-muted" data-label="Costo de compra">
                                    $<?= number_format($ing['costo_unidad'] * $ing['cantidad_paquete'], 2, '.', ',') ?>
                                </td>
                                <td class="fw-bold" data-label="Costo unitario" style="color: var(--vino);">
                                    $<?= number_format($ing['costo_unidad'], 1, '.', ',') ?> / <?= $lbl ?>
                                </td>
                                <td class="text-end pe-4" data-label="Acciones">
                                    <a href="<?= base_url('ingredientes/editar/' . $ing['Id_ingrediente']) ?>" class="btn-action" title="Editar">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <button data-url="<?= base_url('ingredientes/borrar/' . $ing['Id_ingrediente']) ?>" class="btn-action btn-eliminar" title="Eliminar">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open d-block fs-2 mb-3 opacity-25"></i>
                                No hay insumos registrados.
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
<script src="<?= base_url('assets/js/ingredientes.js') ?>"></script>
<?= $this->endSection() ?>