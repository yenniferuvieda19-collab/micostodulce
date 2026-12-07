<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="container-fluid px-0 py-4">

    <!-- Barra superior de acciones -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" style="max-width: 900px; margin: 0 auto;">
        <div>
            <a href="<?= base_url('inventario') ?>" class="btn btn-volver text-decoration-none shadow-sm">
                <i class="fa-solid fa-arrow-left me-2"></i> Volver al Inventario
            </a>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-volver shadow-sm">
                <i class="fa-solid fa-print me-2"></i> Imprimir Ficha
            </button>
        </div>
    </div>

    <!-- Tarjeta Blanca Principal -->
    <div class="view-recipe-card">
        
        <!-- Encabezado de la receta -->
        <div class="text-center mb-5">
            <div class="header-icon bg-pastel-rosa text-vino mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-utensils fs-3"></i>
            </div>
            <h1 class="view-recipe-title"><?= esc($p['nombre_postre'] ?? $p['nombre_receta']) ?></h1>
            <span class="badge-porciones">
                <i class="fa-regular fa-calendar me-2 text-muted"></i>Elaborado el <?= date('d/m/Y', strtotime($p['fecha_produccion'])) ?>
            </span>
        </div>

        <!-- Cajas de Información -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <div class="row g-4">
                    
                    <!-- Caja Stock -->
                    <div class="col-md-4">
                        <div class="price-box" style="background-color: #FBF9F6; border: 1px solid var(--borde-suave);">
                            <span class="box-label" style="background-color: #EAE3DB; color: #5A4A44;">STOCK</span>
                            <div class="box-value" style="color: var(--texto-oscuro);"><?= esc($p['cantidad_producida']) ?></div>
                            <span class="box-subtext">Unidades disponibles</span>
                        </div>
                    </div>

                    <!-- Caja Costo -->
                    <div class="col-md-4">
                        <div class="price-box costo">
                            <span class="box-label">INVERSIÓN RECETA</span>
                            <div class="box-value">$ <?= number_format($p['costo_total_lote'], 2, '.', ',') ?></div>
                            <span class="box-subtext">Costo total del lote</span>
                        </div>
                    </div>

                    <!-- Caja PVP -->
                    <div class="col-md-4">
                        <div class="price-box precio">
                            <span class="box-label">PVP TOTAL</span>
                            <div class="box-value">$ <?= number_format($p['costo_adicional_total'], 2, '.', ',') ?></div>
                            <span class="box-subtext">Precio de venta sugerido</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Notas o aclaraciones (opcional) -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10 text-center">
                <p class="text-muted small">
                    <i class="fa-solid fa-circle-info me-1"></i> 
                    El costo unitario de cada porción es de <strong>$<?= number_format($p['costo_unitario'], 2, '.', ',') ?></strong>.
                </p>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/recetas.css') ?>">
<style>
    @media print {
        .btn, .btn-volver { display: none !important; }
        body { background-color: #FFFFFF !important; background-image: none !important; }
        .view-recipe-card { box-shadow: none !important; border: none !important; padding: 0 !important; }
        .price-box { border: 1px solid #ddd !important; }
    }
</style>
<?= $this->endSection() ?>