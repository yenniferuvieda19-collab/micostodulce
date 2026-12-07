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
            <div class="subtitle">Recupera tu acceso</div>
            <h1>Vuelve a <br><span class="italic">tu cocina.</span></h1>
            <p>No te preocupes, te ayudaremos a recuperar tu contraseña en un momento.</p>
        </div>
        <div class="auth-left-footer"><span class="dot"></span>Gestión para tu negocio gastronómico</div>
    </div>

    <!-- LADO DERECHO -->
    <div class="auth-right">
        <div class="auth-form-wrapper">
            
            <div class="auth-badge">
                <i class="fa-solid fa-circle" style="font-size: 6px;"></i> Recuperar contraseña
            </div>

            <h2>Recuperar<br>acceso.</h2>
            <p class="subtitle">Te enviaremos un enlace a tu correo registrado.</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="auth-alert error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('mensaje')): ?>
                <div class="auth-alert success">
                    <i class="fa-solid fa-circle-check"></i>
                    <div><?= session()->getFlashdata('mensaje') ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/enviar-recuperacion') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="auth-label-row">
                    <label for="email">Correo registrado</label>
                </div>
                <div class="auth-input-group">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" id="email" placeholder="tu@correo.com" value="<?= old('email') ?>" required>
                </div>

                <button type="submit" class="btn-auth-primary">
                    Enviar enlace <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="auth-footer">
                    <a href="<?= base_url('login') ?>"><i class="fa-solid fa-arrow-left me-1"></i> Volver al inicio</a>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
<?= $this->endSection() ?>