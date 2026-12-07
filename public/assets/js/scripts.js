/**
 * Punto Cocina — Scripts generales
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log("Punto Cocina: scripts cargados.");

    // Toggle ver/ocultar contraseña
    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = targetId ? document.getElementById(targetId) : this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            if (input && icon) {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                if (isPassword) {
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            }
        });
    });

    // Helper de cálculo
    window.calcularCosto = (cantidad, precio) => {
        const total = (parseFloat(cantidad) * parseFloat(precio));
        return isNaN(total) ? "0.00" : total.toFixed(2);
    };
});

function confirmarEliminacion(nombre) {
    return confirm(`¿Estás seguro de que quieres eliminar "${nombre}"?\n\nEsta acción no se puede deshacer.`);
}