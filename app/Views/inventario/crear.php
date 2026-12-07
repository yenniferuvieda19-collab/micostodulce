<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="container-fluid px-0">

    <!-- Encabezado (Hero) -->
    <div class="page-hero mb-4 bg-white">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="header-icon bg-pastel-rosa text-vino mb-3" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-kitchen-set"></i>
                </div>
                <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Registro de Lote</span>
                <h1 class="mt-2 mb-2">Nueva Producción</h1>
                <p>Registra un nuevo lote para actualizar tu inventario disponible.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?= base_url('inventario') ?>" class="btn btn-light rounded-3 px-4 py-2 bg-white border">
                    <i class="fa-solid fa-arrow-left me-2"></i> Cancelar
                </a>
            </div>
        </div>
    </div>

    <!-- Formulario Centrado -->
    <div class="row justify-content-center mb-5">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Datos del lote</h5>
                
                <form action="<?= base_url('inventario/guardar') ?>" method="POST">
                    <div class="row g-4 mb-4">
                        <div class="col-md-7">
                            <label class="form-label fw-bold text-muted small">¿Qué vas a producir hoy?</label>
                            <select name="id_receta" class="form-select custom-input" required>
                                <option value="" selected disabled>Selecciona una receta...</option>
                                <?php foreach($recetas as $r): ?>
                                    <option value="<?= $r['Id_receta'] ?>"><?= esc($r['nombre_postre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted small">Cantidad de Porciones / Unidades</label>
                            <div class="input-group">
                                <input type="number" name="stock_disponible" class="form-control custom-input" placeholder="Ej: 8" min="1" required>
                                <span class="input-group-text bg-light text-muted border-start-0">uds</span>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4" style="background-color: #F0F7FF; border-radius: 12px;">
                        <i class="fa-solid fa-circle-info me-3 fs-5 text-primary"></i>
                        <div class="small text-dark">
                            <strong>Nota:</strong> Al registrar, se sumará al inventario y se guardará el costo actual de la receta.
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg py-3 rounded-3 fw-bold shadow-sm">
                            <i class="fa-solid fa-check-circle me-2"></i>REGISTRAR EN PRODUCCIÓN ACTIVA
                        </button>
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