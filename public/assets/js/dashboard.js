document.addEventListener('DOMContentLoaded', function() {
    // Solo ejecutamos si estamos en el dashboard
    const inputsCosto = document.querySelectorAll('.calc-input');
    if (inputsCosto.length === 0) return;

    const precioSugerido = document.querySelector('.fw-black');
    const porcionesInput = document.querySelector('input[type="number"]');
    const margenSlider = document.querySelector('input[type="range"]');
    const margenTexto = document.querySelector('.d-flex.align-items-center.gap-3 span');

    function calcular() {
        let totalIngredientes = 0;
        inputsCosto.forEach(input => {
            totalIngredientes += parseFloat(input.value) || 0;
        });

        const costosIndirectos = 6500; // Fijo para el ejemplo visual
        const costoTotal = totalIngredientes + costosIndirectos;
        
        const margen = parseFloat(margenSlider.value) / 100;
        const precioFinal = costoTotal / (1 - margen);
        
        const porciones = parseFloat(porcionesInput.value) || 1;
        const precioPorcion = precioFinal / porciones;

        // Formatear con separadores de miles
        precioSugerido.textContent = '$ ' + precioFinal.toLocaleString('es-ES', {maximumFractionDigits: 0});
        margenTexto.textContent = margenSlider.value + '%';
    }

    inputsCosto.forEach(input => input.addEventListener('input', calcular));
    porcionesInput.addEventListener('input', calcular);
    margenSlider.addEventListener('input', calcular);
    
    calcular(); // Ejecutar al inicio
});