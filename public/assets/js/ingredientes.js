document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // 1. LÓGICA DE ELIMINACIÓN
    // ==========================================
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            const urlBorrar = this.getAttribute('data-url');

            Swal.fire({
                title: '¿Eliminar insumo?',
                text: "Esta acción no se puede deshacer.",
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
                    window.location.href = urlBorrar;
                }
            });
        });
    });

    // ==========================================
    // 2. ALERTA DE GUARDADO EXITOSO
    // ==========================================
    const mensajeExito = document.getElementById('flash-mensaje-exito');
    if (mensajeExito) {
        const texto = mensajeExito.getAttribute('data-mensaje');
        Swal.fire({
            title: '¡Guardado!',
            text: texto,
            icon: 'success',
            confirmButtonColor: '#9F3A35',
            customClass: { popup: 'rounded-4' }
        });
    }

    // ==========================================
    // 3. ALERTA DE ERROR (Ej: Insumo en uso)
    // ==========================================
    const mensajeError = document.getElementById('flash-mensaje-error');
    if (mensajeError) {
        const texto = mensajeError.getAttribute('data-mensaje');
        Swal.fire({
            title: 'Atención',
            text: texto,
            icon: 'error',
            confirmButtonColor: '#9F3A35',
            customClass: { popup: 'rounded-4' }
        });
    }

    // ==========================================
    // 4. CALCULADORA DE COSTO (CREAR / EDITAR)
    // ==========================================
    const inputCantidad = document.getElementById('cantidad');
    const inputPrecio = document.getElementById('precio');
    const selectUnidad = document.getElementById('unidad_id');
    const spanResultado = document.getElementById('costo-unitario');

    if (inputCantidad && inputPrecio && spanResultado) {
        function calcularCosto() {
            const cant = parseFloat(inputCantidad.value) || 0;
            const precio = parseFloat(inputPrecio.value) || 0;
            const unidadTexto = selectUnidad.options[selectUnidad.selectedIndex]?.text || 'unidad';

            if (cant > 0) {
                const costo = precio / cant;
                spanResultado.textContent = costo.toFixed(3) + ' $ / ' + unidadTexto;
            } else {
                spanResultado.textContent = '0.000 $ / ' + unidadTexto;
            }
        }

        inputCantidad.addEventListener('input', calcularCosto);
        inputPrecio.addEventListener('input', calcularCosto);
        if(selectUnidad) selectUnidad.addEventListener('change', calcularCosto);
        
        calcularCosto();
    }
});