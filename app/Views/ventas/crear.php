<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<?php if (session()->getFlashdata('error')): ?>
    <div id="flash-mensaje-error" data-mensaje="<?= session()->getFlashdata('error') ?>" style="display:none;"></div>
<?php endif; ?>

<div class="container-fluid px-0 py-4">

    <!-- Barra superior de acciones -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" style="max-width: 900px; margin: 0 auto;">
        <div>
            <a href="<?= base_url('ventas') ?>" class="btn btn-volver text-decoration-none shadow-sm">
                <i class="fa-solid fa-arrow-left me-2"></i> Volver al listado
            </a>
        </div>
        <div>
            <span class="badge rounded-pill bg-white border text-dark px-4 py-2 shadow-sm">
                <i class="fa-regular fa-calendar me-2 text-muted"></i>Hoy <?= date('d M Y') ?>
            </span>
        </div>
    </div>

    <!-- Tarjeta Blanca Principal (Igual a Detalles) -->
    <div class="view-recipe-card">
        
        <!-- Encabezado de la tarjeta -->
        <div class="text-center mb-5">
            <div class="header-icon bg-pastel-rosa text-vino mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-cart-plus fs-3"></i>
            </div>
            <h1 class="view-recipe-title">Nueva Venta</h1>
            <span class="badge-porciones">
                <i class="fa-solid fa-receipt me-2 text-muted"></i>Registrar salida de inventario
            </span>
        </div>

        <form action="<?= base_url('ventas/guardar') ?>" method="POST">
            
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10">
                    
                    <!-- Selector de Producto -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Producto disponible</label>
                        <select name="id_inventario" id="id_inventario" class="form-select custom-input" required onchange="calcularVenta()">
                            <option value="" disabled selected>Selecciona una receta del inventario...</option>
                            <?php foreach($producciones as $p): ?>
                                <option value="<?= $p['Id_produccion'] ?>" data-precio="<?= $p['costo_unitario'] ?>">
                                    <?= $p['nombre_receta'] ?> (Stock: <?= $p['cantidad_producida'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Cantidad y Precio -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Cantidad a vender</label>
                            <input type="number" name="vendidas" id="vendidas" class="form-control custom-input" min="1" value="<?= old('vendidas') ?? 1 ?>" required oninput="calcularVenta()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Precio unitario ($)</label>
                            <input type="number" name="precio_unitario" id="precio_unitario" class="form-control custom-input bg-light" step="0.01" readonly>
                        </div>
                    </div>

                    <!-- Caja de Total (Igual a la caja de "Total Recibido" en Detalles) -->
                    <div class="mb-4 p-4 rounded-4 bg-pastel-rosa border" style="border-color: #F2E3E5 !important;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="eyebrow text-vino m-0">TOTAL A COBRAR</span>
                            <span class="fw-bold text-vino" id="displayTotal" style="font-family: 'Playfair Display', serif; font-size: 2.2rem;">$ 0.00</span>
                        </div>
                        <input type="hidden" name="precio_total" id="precio_total_hidden" value="0.00">
                    </div>

                </div>
            </div>

            <!-- Botones de acción inferiores -->
            <div class="text-center mt-5">
                <div class="d-flex justify-content-center gap-3">
                    <a href="<?= base_url('ventas') ?>" class="btn btn-light btn-lg px-5 rounded-pill shadow-sm border">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                        <i class="fa-solid fa-check me-2"></i> Guardar Venta
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/recetas.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/ventas.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/ventas.js') ?>"></script>
<?= $this->endSection() ?>