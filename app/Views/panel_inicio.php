<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="dashboard-container">

    <!-- HERO: Saludo + Rentabilidad -->
    <div class="row g-3 mb-5 align-items-start">
        <div class="col-lg-8">
            <div class="mb-3">
                <span class="eyebrow">Panel de control</span>
            </div>
            <h1 class="mb-3">
                Hola, <?= esc(session()->get('Nombre') ?? 'Ana') ?>. 
                <span class="d-block">Hagamos números <span class="font-serif-italic">deliciosos</span>.</span>
            </h1>
            <p class="text-muted mb-0" style="max-width: 520px; font-size: 0.95rem;">
                Calcula el precio justo de tus recetas y convierte cada creación en un negocio rentable.
            </p>
        </div>

        <div class="col-lg-4">
            <div class="card card-hover p-3" style="border-radius: 16px; background-color: #FDFBFA;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background-color: #F9E8E8; color: #A5606C; border-radius: 12px;">
                        <i class="fa-solid fa-chart-column" style="font-size: 1.4rem;"></i>
                    </div>
                    <div>
                        <span class="eyebrow" style="font-size: 0.65rem;">Rentabilidad este mes</span>
                        <div style="font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; color: var(--vino); line-height: 1;">
                            +18.4%
                        </div>
                        <small class="text-muted" style="font-size: 0.7rem;">Vas mejor que el mes pasado</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GUÍA DE ONBOARDING (Mantenemos la lógica PHP original) -->
    <?php if (isset($mostrarGuia) && $mostrarGuia): ?>
        <div class="card mb-4 p-4 card-hover" style="border-left: 4px solid var(--vino);">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="eyebrow">Primeros pasos</span>
                    <h3 class="mt-2 mb-1" style="font-size: 1.4rem;">Bienvenido a Punto Cocina</h3>
                    <p class="text-muted mb-3" style="font-size: 0.875rem;">Sigue estos pasos para profesionalizar tus costos:</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background-color: <?= (isset($pasoActual) && $pasoActual == 1) ? 'var(--rosa-pastel)' : 'var(--crema-suave)' ?>; border: 1px solid var(--borde-suave);">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; border-radius: 50%; background-color: <?= (isset($pasoActual) && $pasoActual > 1) ? 'var(--success)' : 'var(--vino)' ?>; color: white; font-weight: 700; font-size: 0.8rem;">
                                        <?= (isset($pasoActual) && $pasoActual > 1) ? '<i class="fa-solid fa-check"></i>' : '1' ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0" style="font-size: 0.9rem;">Ingredientes e Insumos</h6>
                                        <p class="text-muted mb-0" style="font-size: 0.72rem;">Harina, azúcar, envases...</p>
                                    </div>
                                </div>
                                <?php if (isset($pasoActual) && $pasoActual == 1): ?>
                                    <a href="<?= base_url('ingredientes/crear') ?>" class="btn btn-primary btn-sm w-100 mt-2">
                                        Empezar aquí
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 h-100" style="background-color: <?= (isset($pasoActual) && $pasoActual == 2) ? 'var(--rosa-pastel)' : 'var(--crema-suave)' ?>; border: 1px solid var(--borde-suave);">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="me-3 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; border-radius: 50%; background-color: <?= (isset($pasoActual) && $pasoActual == 2) ? 'var(--vino)' : 'var(--borde-medio)' ?>; color: white; font-weight: 700; font-size: 0.8rem;">
                                        2
                                    </div>
                                    <div>
                                        <h6 class="mb-0" style="font-size: 0.9rem;">Crea tu Receta</h6>
                                        <p class="text-muted mb-0" style="font-size: 0.72rem;">Calcula costos y ventas.</p>
                                    </div>
                                </div>
                                <?php if (isset($pasoActual) && $pasoActual == 2): ?>
                                    <a href="<?= base_url('recetas/crear') ?>" class="btn btn-primary btn-sm w-100 mt-2">
                                        Crear mi primera receta
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block text-center">
                    <i class="fa-solid fa-wand-magic-sparkles fa-4x" style="color: var(--vino); opacity: 0.1;"></i>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- GRID PRINCIPAL -->
    <div class="row g-4">

        <!-- COLUMNA IZQUIERDA: Calculadora rápida + Últimas recetas -->
        <div class="col-lg-8">

            <!-- Calculadora rápida (Con fondo rosa pálido como la imagen) -->
            <div class="card bg-pastel-rosa p-4 mb-4 card-hover">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="eyebrow" style="color: var(--vino); opacity: 0.8;">Calculadora rápida</span>
                        <h3 class="mt-2 mb-0" style="font-size: 1.5rem;">Crea tu próxima receta</h3>
                    </div>
                    <span class="badge badge-soft-success px-3 py-2">
                        <i class="fa-solid fa-circle-check me-1"></i> Lista
                    </span>
                </div>

                <p class="mb-3" style="font-size: 0.875rem; color: var(--marron-medio);">
                    Calcula ingredientes, costos indirectos y precio de venta en un solo lugar.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background-color: #FFFFFF; border: 1px solid #F2E3E5;">
                            <span class="eyebrow" style="font-size: 0.62rem; color: var(--marron-suave);">Recetas activas</span>
                            <div style="font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--vino);">
                                <?= $totalRecetas ?? 0 ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background-color: #FFFFFF; border: 1px solid #F2E3E5;">
                            <span class="eyebrow" style="font-size: 0.62rem; color: var(--marron-suave);">Insumos cargados</span>
                            <div style="font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--vino);">
                                <?= $totalIngredientes ?? 0 ?>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="<?= base_url('recetas/crear') ?>" class="btn btn-primary w-100 py-3 shadow-sm">
                    <i class="fa-solid fa-plus me-2"></i> Nueva receta
                </a>
            </div>

            <!-- Últimas recetas (Lista blanca limpia) -->
            <div class="card mb-4 overflow-hidden card-hover">
                <div class="p-4 pb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="eyebrow">Tus creaciones</span>
                        <h4 class="mt-2 mb-0" style="font-size: 1.3rem;">Últimas recetas</h4>
                    </div>
                    <?php if (!empty($ultimasRecetas)): ?>
                        <a href="<?= base_url('recetas') ?>" class="text-vino text-decoration-none small fw-semibold">
                            Ver todas <i class="fa-solid fa-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <?php if (empty($ultimasRecetas)): ?>
                    <div class="text-center py-5 px-3">
                        <i class="fa-solid fa-bowl-food fa-3x mb-3" style="color: var(--borde-medio);"></i>
                        <h6 class="text-muted mb-1">Aún no has creado recetas</h6>
                        <p class="text-muted mb-3" style="font-size: 0.8rem;">Empieza registrando tus insumos y luego crea tu primera receta.</p>
                        <a href="<?= base_url('recetas/crear') ?>" class="btn btn-primary btn-sm">
                            Crear mi primera receta
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Receta</th>
                                    <th class="text-center">Porciones</th>
                                    <th class="text-center">Precio venta</th>
                                    <th class="text-end pe-4">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($ultimasRecetas, 0, 4) as $receta): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: var(--rosa-pastel); color: var(--vino); border-radius: 10px;">
                                                    <i class="fa-solid fa-cake-candles" style="font-size: 0.9rem;"></i>
                                                </div>
                                                <span class="fw-semibold"><?= esc($receta['nombre_postre']) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-soft-vino badge"><?= esc($receta['porciones']) ?> porciones</span>
                                        </td>
                                        <td class="text-center fw-bold" style="color: var(--success);">
                                            $ <?= number_format($receta['precio_venta_sug'], 2) ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex gap-1 justify-content-end">
                                                <a href="<?= base_url('recetas/editar/' . $receta['Id_receta']) ?>" class="btn-action" title="Editar">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                </a>
                                                <a href="<?= base_url('recetas/ver/' . $receta['Id_receta']) ?>" class="btn-action" title="Ver">
                                                    <i class="fa-regular fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- COLUMNA DERECHA: Consejo + Accesos rápidos -->
        <div class="col-lg-4">

            <!-- Consejo dulce (Color verde salvia exacto) -->
            <div class="card bg-pastel-verde mb-4 p-4 card-hover">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="eyebrow" style="color: var(--success);">Consejo dulce</span>
                    <button class="btn-icon-circle shadow-sm">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </button>
                </div>
                <h4 class="mb-3" style="font-size: 1.25rem;">Tu tiempo también vale</h4>
                <p class="mb-3" style="font-size: 0.85rem; color: var(--marron-medio);">
                    Incluye siempre tus horas de trabajo en los costos. Tu talento es el ingrediente más importante.
                </p>
                <a href="<?= base_url('gastos') ?>" class="text-decoration-none fw-semibold small" style="color: var(--success);">
                    Configurar costos <i class="fa-solid fa-chevron-right ms-1" style="font-size: 0.65rem;"></i>
                </a>
            </div>

            <!-- Accesos rápidos (Lista con hover de movimiento) -->
            <div class="card p-4 card-hover">
                <span class="eyebrow">Accesos rápidos</span>
                <h4 class="mt-2 mb-4" style="font-size: 1.2rem;">Ir a</h4>

                <div class="d-flex flex-column gap-2">
                    <a href="<?= base_url('ingredientes') ?>" class="quick-link d-flex align-items-center justify-content-between p-3 rounded-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-box"></i>
                            <span class="fw-semibold small">Insumos</span>
                        </div>
                        <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                    <a href="<?= base_url('recetas') ?>" class="quick-link d-flex align-items-center justify-content-between p-3 rounded-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-book-open"></i>
                            <span class="fw-semibold small">Recetas</span>
                        </div>
                        <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                    <a href="<?= base_url('inventario') ?>" class="quick-link d-flex align-items-center justify-content-between p-3 rounded-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-blender"></i>
                            <span class="fw-semibold small">Producción</span>
                        </div>
                        <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                    <a href="<?= base_url('ventas') ?>" class="quick-link d-flex align-items-center justify-content-between p-3 rounded-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-cash-register"></i>
                            <span class="fw-semibold small">Ventas</span>
                        </div>
                        <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>