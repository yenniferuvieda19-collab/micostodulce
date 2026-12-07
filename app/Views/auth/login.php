<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<div class="auth-container">
    
    <!-- LADO IZQUIERDO (Vino) -->
    <div class="auth-left">
        <div class="auth-left-logo">
            <div class="logo-icon">
                <i class="fa-solid fa-utensils"></i>
            </div>
            Punto Cocina
        </div>

        <div class="auth-left-center">
            <!-- Reemplaza esta URL con la imagen real de tu batidora/tazón -->
            <img src="<?= base_url('assets/img/login-illustration.png') ?>" alt="Ilustración cocina">
            
            <div class="subtitle">Tu espacio de trabajo</div>
            <h1>Aquí empieza <br><span class="italic">lo bueno.</span></h1>
            <p>Organiza tu cocina, cuida tus costos y haz crecer lo que te apasiona.</p>
        </div>

        <div class="auth-left-footer">
            <span class="dot"></span>
            Gestión para tu negocio gastronómico
        </div>
    </div>

    <!-- LADO DERECHO (Formulario) -->
    <div class="auth-right">
        <div class="auth-form-wrapper">
            
            <div class="auth-badge">
                <i class="fa-solid fa-circle" style="font-size: 6px;"></i> Acceso a tu cuenta
            </div>

            <h2>¡Hola de<br>nuevo!</h2>
            <p class="subtitle">Ingresa tus datos para volver a tu cocina.</p>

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

            <form action="<?= base_url('auth/ingresar') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="auth-label-row">
                    <label for="email">Correo electrónico</label>
                </div>
                <div class="auth-input-group">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" id="email" placeholder="tu@correo.com" value="<?= old('email') ?>" required>
                </div>

                <div class="auth-label-row">
                    <label for="password">Contraseña</label>
                    <a href="<?= base_url('recuperar') ?>">¿Olvidaste tu clave?</a>
                </div>
                <div class="auth-input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Tu contraseña" required>
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="fa-regular fa-eye" id="icon-eye"></i>
                    </button>
                </div>

                <button type="submit" class="btn-auth-primary">
                    Entrar a mi cocina <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="auth-footer">
                    ¿Primera vez aquí? <a href="<?= base_url('registro') ?>">Crear cuenta</a>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('icon-eye');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
<?= $this->endSection() ?>