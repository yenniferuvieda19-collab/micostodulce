<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="auth-container">
    
    <!-- LADO IZQUIERDO -->
    <div class="auth-left">
        <div class="auth-left-logo">
            <div class="logo-icon"><i class="fa-solid fa-utensils"></i></div>
            Punto Cocina
        </div>
        <div class="auth-left-center">
            <img src="<?= base_url('assets/img/login-illustration.png') ?>" alt="Ilustración cocina">
            <div class="subtitle">Tu espacio de trabajo</div>
            <h1>Crea tu <br><span class="italic">negocio.</span></h1>
            <p>Únete a los emprendedores que ya controlan sus costos y ganancias.</p>
        </div>
        <div class="auth-left-footer"><span class="dot"></span>Gestión para tu negocio gastronómico</div>
    </div>

    <!-- LADO DERECHO -->
    <div class="auth-right">
        <div class="auth-form-wrapper">
            
            <div class="auth-badge">
                <i class="fa-solid fa-circle" style="font-size: 6px;"></i> Registro de cuenta
            </div>

            <h2>Crea tu<br>cuenta.</h2>
            <p class="subtitle">Comienza a organizar tus costos hoy mismo.</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="auth-alert error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/registrar') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="auth-label-row">
                    <label for="nombre_negocio">Nombre del emprendimiento</label>
                </div>
                <div class="auth-input-group">
                    <i class="fa-solid fa-store"></i>
                    <input type="text" name="nombre_negocio" id="nombre_negocio" placeholder="Ej: Dulce Capricho" required>
                </div>

                <div class="auth-label-row">
                    <label for="email">Correo electrónico</label>
                </div>
                <div class="auth-input-group">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" id="email" placeholder="tu@correo.com" required>
                </div>

                <div class="auth-label-row">
                    <label for="password">Contraseña</label>
                </div>
                <div class="auth-input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Crea una clave" required>
                </div>

                <div class="auth-label-row">
                    <label for="password_confirm">Confirmar contraseña</label>
                </div>
                <div class="auth-input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password_confirm" id="password_confirm" placeholder="Repite tu clave" required>
                </div>

                <button type="submit" class="btn-auth-primary mt-2">
                    Registrarme <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="auth-footer">
                    ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia sesión</a>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
<?= $this->endSection() ?>