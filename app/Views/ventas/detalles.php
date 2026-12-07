<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="container-fluid px-0 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" style="max-width: 900px; margin: 0 auto;">
        <div>
            <a href="<?= base_url('ventas') ?>" class="btn btn-volver text-decoration-none shadow-sm">
                <i class="fa-solid fa-arrow-left me-2"></i> Volver al listado
            </a>
        </div>
        <div>
            <span class="badge rounded-pill bg-white border text-dark px-4 py-2 shadow-sm">
                <i class="fa-regular fa-calendar me-2 text-muted"></i><?= date('d M Y', strtotime($venta['fecha_venta'])) ?>
            </span>
        </div>
    </div>

    <div class="view-recipe-card">
        
        <div class="text-center mb-5">
            <div class="header-icon bg-pastel-rosa text-vino mb-3 mx-auto" style="width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-receipt fs-3"></i>
            </div>
            <h1 class="view-recipe-title"><?= esc($venta['nombre_receta']) ?></h1>
            <span class="badge-porciones">
                <i class="fa-solid fa-hashtag me-2 text-muted"></i>ID de Producción: <?= $venta['Id_produccion'] ?>
            </span>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="row g-4">
                    
                    <div class="col-md-4">
                        <div class="info-box cantidad">
                            <i class="fa-solid fa-boxes-stacked box-icon" style="color: #7A6E6C;"></i>
                            <span class="box-label">Cantidad Vendida</span>
                            <div class="box-value"><?= esc($venta['cantidad_vendida']) ?> <small class="fs-6 text-muted fw-normal">und</small></div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box precio">
                            <i class="fa-solid fa-tag box-icon" style="color: #B94A48;"></i>
                            <span class="box-label">Costo Inversión</span>
                            <div class="box-value">$<?= number_format($chart_costo, 2, '.', ',') ?></div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="info-box total">
                            <i class="fa-solid fa-money-bill-trend-up box-icon" style="color: #4A8B5A;"></i>
                            <span class="box-label">Ganancia Neta</span>
                            <div class="box-value">$<?= number_format($chart_ganancia, 2, '.', ',') ?></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="p-4 rounded-4 bg-white border" style="box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0" style="font-family: 'Playfair Display', serif;">Desglose Financiero</h5>
                        <span class="badge bg-light text-muted border px-3 py-2">Esta venta</span>
                    </div>
                    <div style="position: relative; height: 250px; width: 100%;">
                        <canvas id="graficoVenta"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/recetas.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/ventas.css') ?>">
<style>
    @media print {
        .btn, .btn-volver { display: none !important; }
        body { background-color: #FFFFFF !important; background-image: none !important; }
        .view-recipe-card { box-shadow: none !important; border: none !important; padding: 0 !important; }
        .row.justify-content-center:last-child { display: none !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    window.CHART_COSTO = <?= $chart_costo ?>;
    window.CHART_GANANCIA = <?= $chart_ganancia ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= base_url('assets/js/ventas.js') ?>"></script>
<?= $this->endSection() ?>