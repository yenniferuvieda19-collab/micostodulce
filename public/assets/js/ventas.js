document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Alertas de Éxito/Error
    const msjExito = document.getElementById('flash-mensaje-exito');
    if (msjExito) {
        Swal.fire({ title: '¡Listo!', text: msjExito.getAttribute('data-mensaje'), icon: 'success', confirmButtonColor: '#9F3A35', customClass: { popup: 'rounded-4' } });
    }
    const msjError = document.getElementById('flash-mensaje-error');
    if (msjError) {
        Swal.fire({ title: 'Atención', text: msjError.getAttribute('data-mensaje'), icon: 'error', confirmButtonColor: '#9F3A35', customClass: { popup: 'rounded-4' } });
    }

    // 2. Confirmación de Eliminación
    document.querySelectorAll('.btn-eliminar').forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');
            Swal.fire({
                title: '¿Eliminar venta?', text: "Esta acción no se puede deshacer.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#9F3A35', cancelButtonColor: '#7A6E6C',
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar', reverseButtons: true,
                customClass: { popup: 'rounded-4' }
            }).then((result) => {
                if (result.isConfirmed) window.location.href = url;
            });
        });
    });

    // 3. Cálculo para "Nueva Venta"
    const selectInventario = document.getElementById('id_inventario');
    
    if (selectInventario) {
        window.calcularVenta = function() {
            const selectedOption = selectInventario.options[selectInventario.selectedIndex];
            if (!selectedOption || selectedOption.disabled) return;

            const precioUnitario = parseFloat(selectedOption.getAttribute('data-precio')) || 0;
            const cantidad = parseInt(document.getElementById('vendidas').value) || 0;
            const total = precioUnitario * cantidad;

            document.getElementById('precio_unitario').value = precioUnitario.toFixed(2);
            document.getElementById('displayTotal').textContent = '$ ' + total.toFixed(2);
            document.getElementById('precio_total_hidden').value = total.toFixed(2);
        };
        window.calcularVenta(); // Ejecutar al cargar por si hay datos
    }

    // 4. Gráfico de Chart.js (Detalle)
    const canvasGrafico = document.getElementById('graficoVenta');
    if (canvasGrafico) {
        const costo = window.CHART_COSTO || 0;
        const ganancia = window.CHART_GANANCIA || 0;

        new Chart(canvasGrafico.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Costo de Producción', 'Ganancia Neta'],
                datasets: [{
                    data: [costo, ganancia],
                    backgroundColor: ['#F2E3E5', '#4A8B5A'],
                    borderColor: ['#E5D0D3', '#3B7048'],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '70%',
                plugins: {
                    legend: { position: 'bottom', labels: { font: { family: 'Montserrat', size: 12 }, color: '#7A6E6C', usePointStyle: true, padding: 20 } },
                    tooltip: { callbacks: { label: function(context) { return context.label + ': $' + (context.raw || 0).toFixed(2); } } }
                }
            }
        });
    }
});