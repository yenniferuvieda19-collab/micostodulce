<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<?php if (session()->getFlashdata('mensaje_exito')): ?>
    <div id="flash-mensaje-exito" data-mensaje="<?= session()->getFlashdata('mensaje_exito') ?>" style="display:none;"></div>
<?php endif; ?>

<div class="container-fluid px-0">

    <!-- Encabezado (Hero) con fondo blanco -->
    <div class="page-hero mb-4 bg-white">
        <div class="header-icon bg-pastel-rosa text-vino mb-3" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-box"></i>
        </div>
        <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Despensa y compras</span>
        <h1 class="mt-2 mb-2">Editar insumo</h1>
        <p>Actualiza los datos y costos de este insumo.</p>
    </div>

    <!-- Formulario (Centrado) -->
    <div class="row justify-content-center mb-5">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Datos del insumo</h5>
                
                <form action="<?= base_url('ingredientes/actualizar/' . $ingrediente['Id_ingrediente']) ?>" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Nombre del ingrediente o insumo</label>
                        <input type="text" name="nombre" class="form-control custom-input" value="<?= esc($ingrediente['nombre_ingrediente']) ?>" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Cantidad del paquete</label>
                            <input type="number" step="0.01" name="cantidad" id="cantidad" class="form-control custom-input" value="<?= (float)$ingrediente['cantidad_paquete'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Unidad de medida</label>
                            <select name="unidad_id" id="unidad_id" class="form-select custom-input" required>
                                <?php foreach ($unidades as $u): ?>
                                    <option value="<?= $u['Id_unidad'] ?>" <?= ($u['Id_unidad'] == $ingrediente['Id_unidad_base']) ? 'selected' : '' ?>>
                                        <?= esc($u['nombre_unidad']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Precio total pagado ($)</label>
                        <input type="number" step="0.01" name="precio" id="precio" class="form-control custom-input" value="<?= (float)($ingrediente['costo_unidad'] * $ingrediente['cantidad_paquete']) ?>" required>
                    </div>

                    <!-- Caja de costo calculado -->
                    <div class="costo-calculado-box mb-4">
                        Costo por unidad: <span id="costo-unitario">0.000 $ / unidad</span>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('ingredientes') ?>" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4">Guardar cambios</button>
                    </div>
                </form>
            </div>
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