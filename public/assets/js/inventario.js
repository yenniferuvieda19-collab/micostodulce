document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Eliminación con SweetAlert2 (Reemplaza el confirm feo de localhost)
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');
            
            Swal.fire({
                title: '¿Eliminar producción?',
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
                    window.location.href = url;
                }
            });
        });
    });

    // 2. Mensaje de Éxito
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

    // 3. Mensaje de Error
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