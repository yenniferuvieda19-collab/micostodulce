<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="container-fluid px-0">

    <!-- Encabezado (Hero) -->
    <div class="page-hero mb-4 bg-white">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="header-icon bg-pastel-rosa text-vino mb-3" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Gastos Operativos</span>
                <h1 class="mt-2 mb-2">Editar Costo Indirecto</h1>
                <p>Actualiza los datos de este gasto operativo.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('gastos') ?>" class="btn btn-light rounded-3 px-4 py-2 bg-white border">
                    <i class="fa-solid fa-arrow-left me-2"></i> Volver
                </a>
            </div>
        </div>
    </div>

    <!-- Formulario Centrado -->
    <div class="row justify-content-center mb-5">
        <div class="col-12 col-md-10 col-lg-7">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Datos del gasto</h5>
                
                <form action="<?= base_url('gastos/actualizar/' . $gasto['Id_gasto']) ?>" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Nombre del gasto indirecto</label>
                        <input type="text" class="form-control custom-input" name="nombre_gasto" value="<?= esc($gasto['nombre_gasto']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Categoría</label>
                        <select class="form-select custom-input" name="categoria" required>
                            <option value="Delivery" <?= ($gasto['categoria'] == 'Delivery') ? 'selected' : '' ?>>Delivery</option>
                            <option value="Servicios Basicos" <?= ($gasto['categoria'] == 'Servicios Basicos') ? 'selected' : '' ?>>Servicios Básicos</option>
                            <option value="Empaques" <?= ($gasto['categoria'] == 'Empaques') ? 'selected' : '' ?>>Empaques</option>
                            <option value="Otro" <?= ($gasto['categoria'] == 'Otro') ? 'selected' : '' ?>>Otro</option>
                        </select>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="form-check form-switch mb-4 p-3 rounded bg-light border d-flex align-items-center">
                        <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="switchTipoGasto" name="es_fijo" value="1" <?= ($gasto['es_fijo'] == 1) ? 'checked' : '' ?> style="transform: scale(1.3);">
                        <label class="form-check-label fw-bold cursor-pointer text-dark small" for="switchTipoGasto">
                            Actívalo si el gasto tiene costo fijo
                            <small class="d-block text-muted fw-normal mt-1">Ejemplo: Delivery = $3.00. Si está apagado, será un porcentaje (%).</small>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small" id="labelValor">Valor</label>
                        <div class="input-group">
                            <span class="input-group-text bg-primary text-white fw-bold border-primary" id="simboloValor" style="width: 50px; justify-content: center;"><?= ($gasto['es_fijo'] == 1) ? '$' : '%' ?></span>
                            <input type="number" step="0.01" class="form-control custom-input" name="valor_gasto" id="inputValor" value="<?= esc($gasto['precio_unitario']) ?>" required>
                        </div>
                        <div class="form-text mt-2" id="textoAyuda"></div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('gastos') ?>" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/gastos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/gastos.js') ?>"></script>
<?= $this->endSection() ?>