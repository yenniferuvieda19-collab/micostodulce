<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<!-- Capturamos los mensajes flash del controlador para que el JS los lea -->
<?php if (session()->getFlashdata('mensaje_exito')): ?>
    <div id="flash-mensaje-exito" data-mensaje="<?= session()->getFlashdata('mensaje_exito') ?>" style="display:none;"></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div id="flash-mensaje-error" data-mensaje="<?= session()->getFlashdata('error') ?>" style="display:none;"></div>
<?php endif; ?>

<div class="container-fluid px-0">

    <!-- Encabezado (Hero) con fondo blanco -->
    <div class="page-hero mb-4 bg-white">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="header-icon bg-pastel-rosa text-vino mb-3" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Cuaderno de cocina</span>
                <h1 class="mt-2 mb-2">Mis recetas</h1>
                <p>Define tus costos y precios por porción antes de producir.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('recetas/crear') ?>" class="btn btn-primary btn-nuevo">
                    <i class="fa-solid fa-plus me-2"></i> Nueva receta
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido -->
    <?php if (empty($recetas)): ?>
        <div class="text-center py-5">
            <i class="fa-solid fa-book-open fa-3x text-muted mb-3 opacity-25"></i>
            <h5 class="text-muted">No tienes recetas creadas aún.</h5>
            <p class="text-secondary small">¡Crea la primera para empezar a calcular tus ganancias!</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($recetas as $index => $receta): ?>
                <?php
                $colorClass = 'receta-bg-' . (($index % 3) + 1);
                $numFicha = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                $porciones = ($receta['porciones'] > 0) ? $receta['porciones'] : 1;
                $costoTotal = $receta['costo_ingredientes'];
                $precioVenta = $receta['precio_venta_sug'];
                
                $costoPorcion = $costoTotal / $porciones;
                $precioPorcion = $precioVenta / $porciones;
                $gananciaPorcion = $precioPorcion - $costoPorcion;
                ?>

                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card receta-card position-relative">
                        <div class="ficha-label">FICHA <?= $numFicha ?></div>

                        <!-- Cabecera Pastel -->
                        <div class="receta-header-pastel <?= $colorClass ?>">
                            <div class="receta-cubiertos">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 2v20M17 2v20M7 2v6a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V2M7 12v2a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2v-2"/></svg>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 2v20M17 2c-3 0-5 2-5 5v5h5"/></svg>
                            </div>
                            <div class="receta-svg-icon">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 21h18M3 10h18M5 10v11M19 10v11M12 3v7M8 6l4-3 4 3"/><path d="M5 10h14a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2z"/></svg>
                            </div>
                        </div>
                        
                        <div class="receta-body">
                            <h4 class="receta-title"><?= esc($receta['nombre_postre']) ?></h4>
                            
                            <div class="mt-auto">
                                <div class="receta-detalle">
                                    <span>Costo por porción</span>
                                    <strong><?= number_format($costoPorcion, 2, ',', '.') ?> $</strong>
                                </div>
                                <div class="receta-detalle">
                                    <span>Precio por porción</span>
                                    <strong><?= number_format($precioPorcion, 2, ',', '.') ?> $</strong>
                                </div>
                                <div class="receta-divisor"></div>
                                <div class="receta-detalle align-items-center">
                                    <span>Ganancia por porción</span>
                                    <strong style="color: #4A8B5A; font-size: 1.05rem;"><?= number_format($gananciaPorcion, 2, ',', '.') ?> $</strong>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="<?= base_url('recetas/editar/' . $receta['Id_receta']) ?>" class="btn btn-editar-receta w-100 justify-content-center">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    Editar receta
                                </a>
                            </div>
                            
                            <div class="d-flex justify-content-center mt-2 gap-3">
                                <a href="<?= base_url('recetas/ver/' . $receta['Id_receta']) ?>" class="text-muted small text-decoration-none" title="Ver detalle">
                                    <i class="fa-solid fa-eye"></i> Ver
                                </a>
                                <button data-url="<?= base_url('recetas/borrar/' . $receta['Id_receta']) ?>" class="btn btn-link text-muted small text-decoration-none p-0 btn-eliminar" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i> Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/recetas.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/recetas.js') ?>"></script>
<?= $this->endSection() ?>