<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto Cocina | Panel</title>

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,900;1,600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap y FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSS Global -->
    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    
    <?= $this->renderSection('styles') ?>
</head>
<body class="auth-bg">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-fluid px-4">
            
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('panel') ?>">
                <div class="logo-circle me-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 11h16a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2z"></path>
                        <path d="M6 11V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v4"></path>
                    </svg>
                </div>
                <span class="brand-text">Punto Cocina</span>
            </a>
            
            <!-- Toggler -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menú -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 custom-nav-links gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == 'panel' || uri_string() == '') ? 'active' : '' ?>" href="<?= base_url('panel') ?>">
                            <i class="fa-solid fa-house me-1"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos(uri_string(), 'ingredientes') !== false) ? 'active' : '' ?>" href="<?= base_url('ingredientes') ?>">
                            <i class="fa-solid fa-box me-1"></i> Insumos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos(uri_string(), 'gastos') !== false) ? 'active' : '' ?>" href="<?= base_url('gastos') ?>">
                            <i class="fa-regular fa-file-lines me-1"></i> Costos indirectos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos(uri_string(), 'inventario') !== false) ? 'active' : '' ?>" href="<?= base_url('inventario') ?>">
                            <i class="fa-solid fa-blender me-1"></i> Producción
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos(uri_string(), 'recetas') !== false) ? 'active' : '' ?>" href="<?= base_url('recetas') ?>">
                            <i class="fa-solid fa-book-open me-1"></i> Mis recetas
                        </a>
                    </li>
                    <li class="nav-item">
                   <a class="nav-link <?= (strpos(uri_string(), 'ventas') !== false) ? 'active' : '' ?>" href="<?= base_url('ventas') ?>">
                   <i class="fa-solid fa-cash-register me-1"></i> Ventas
                   </a>
                  </li>
                </ul>
                
                <!-- Zona derecha: Notificaciones + Avatar + Logout -->
                <div class="d-flex align-items-center gap-3 ms-lg-3 mt-3 mt-lg-0">
                    <?php if (session()->get('isLoggedIn')): ?>
                        
                        <div class="user-pill">
                            <div class="avatar-circle">
                                <?php 
                                    $nombre = session()->get('Nombre') ?? 'Usuario';
                                    echo strtoupper(substr($nombre, 0, 1));
                                ?>
                            </div>
                            <div class="user-info d-none d-md-block">
                                <span class="user-name"><?= esc(session()->get('Nombre') ?? 'Usuario') ?></span>
                                <span class="user-role">Repostera</span>
                            </div>
                        </div>
                        <a class="btn-logout" href="<?= base_url('salir') ?>" title="Cerrar Sesión">
                            <i class="fa-solid fa-power-off"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="app-background">
        <main class="container py-4">
            <?= $this->renderSection('contenido') ?>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('assets/js/scripts.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>