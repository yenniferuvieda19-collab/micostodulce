document.addEventListener('DOMContentLoaded', function() {

    // ==========================================
    // 1. Alerta de Eliminación (SweetAlert2)
    // ==========================================
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');
            
            Swal.fire({
                title: '¿Eliminar este gasto?',
                text: "No podrás deshacer esta acción.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#9F3A35',
                cancelButtonColor: '#7A6E6C',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });

    // ==========================================
    // 2. Toggle de Costo Fijo / Porcentaje
    // ==========================================
    const switchGasto = document.getElementById('switchTipoGasto');
    const labelValor = document.getElementById('labelValor');
    const simboloValor = document.getElementById('simboloValor');
    const inputValor = document.getElementById('inputValor');
    const textoAyuda = document.getElementById('textoAyuda');

    if (switchGasto && labelValor && simboloValor && inputValor) {
        function actualizarFormulario() {
            if (switchGasto.checked) {
                // Modo Costo Fijo ($)
                labelValor.textContent = "Costo Fijo ($)";
                simboloValor.textContent = "$";
                simboloValor.className = "input-group-text bg-success text-white fw-bold border-success"; 
                inputValor.placeholder = "Ej: 3.00";
                if(textoAyuda) textoAyuda.textContent = "Se sumará este monto fijo al total de la receta.";
            } else {
                // Modo Porcentaje (%)
                labelValor.textContent = "Porcentaje (%)";
                simboloValor.textContent = "%";
                simboloValor.className = "input-group-text bg-primary text-white fw-bold border-primary"; 
                inputValor.placeholder = "Ej: 15";
                if(textoAyuda) textoAyuda.textContent = "Se calculará este porcentaje sobre el costo de los ingredientes.";
            }
        }

        // Inicializar al cargar
        actualizarFormulario();

        // Escuchar cambios
        switchGasto.addEventListener('change', actualizarFormulario);
    }

    // ==========================================
    // 3. Mensajes Flash (Éxito / Error)
    // ==========================================
    const msjExito = document.getElementById('flash-mensaje-exito');
    if (msjExito) {
        Swal.fire({
            title: '¡Listo!',
            text: msjExito.getAttribute('data-mensaje'),
            icon: 'success',
            confirmButtonColor: '#9F3A35',
            customClass: { popup: 'rounded-4' }
        });
    }

    const msjError = document.getElementById('flash-mensaje-error');
    if (msjError) {
        Swal.fire({
            title: 'Atención',
            text: msjError.getAttribute('data-mensaje'),
            icon: 'error',
            confirmButtonColor: '#9F3A35',
            customClass: { popup: 'rounded-4' }
        });
    }
});