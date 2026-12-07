document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // 1. ALERTAS (Eliminar, Éxito, Error)
    // ==========================================
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            const urlBorrar = this.getAttribute('data-url');
            Swal.fire({
                title: '¿Eliminar receta?',
                text: "Se borrarán los cálculos asociados. Esta acción no se puede deshacer.",
                icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#9F3A35', cancelButtonColor: '#7A6E6C',
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar',
                reverseButtons: true, customClass: { popup: 'rounded-4' }
            }).then((result) => { if (result.isConfirmed) window.location.href = urlBorrar; });
        });
    });

    const mensajeExito = document.getElementById('flash-mensaje-exito');
    if (mensajeExito) {
        Swal.fire({ title: '¡Listo!', text: mensajeExito.getAttribute('data-mensaje'), icon: 'success', confirmButtonColor: '#9F3A35', customClass: { popup: 'rounded-4' } });
    }
    const mensajeError = document.getElementById('flash-mensaje-error');
    if (mensajeError) {
        Swal.fire({ title: 'Atención', text: mensajeError.getAttribute('data-mensaje'), icon: 'error', confirmButtonColor: '#9F3A35', customClass: { popup: 'rounded-4' } });
    }

    // ==========================================
    // 2. CALCULADORA DINÁMICA DE RECETAS
    // ==========================================
    const tablaIngredientes = document.getElementById('tablaIngredientes');
    
    if (tablaIngredientes) {
        // Leemos las variables que vienen del PHP
        const ingredientesDisponibles = window.INGREDIENTES_DISPONIBLES || [];
        const detallesActuales = window.DETALLES_ACTUALES || [];

        window.formatearDinero = function(cantidad) {
            return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(cantidad);
        };

        window.agregarFila = function(idPre = null, cantPre = null) {
            const tbody = document.getElementById('listaIngredientes');
            const row = document.createElement('tr');
            let opciones = '<option value="" data-unidad-id="0" data-precio="0" data-paquete="0">-- Selecciona --</option>';

            // Usamos los nombres exactos de tu base de datos
            ingredientesDisponibles.forEach(ing => {
                const id = ing.Id_ingrediente || ing.id || ''; 
                const nombre = ing.nombre_ingrediente || ing.nombre || 'Sin nombre';
                const unidad_id = ing.Id_unidad_base || ing.unidad_id || 0;
                const precio = ing.costo_unidad || ing.precio || 0;
                const paquete = ing.cantidad_paquete || ing.paquete || 0;
                
                let selected = (idPre == id) ? 'selected' : '';
                opciones += `<option value="${id}" data-unidad-id="${unidad_id}" data-precio="${precio}" data-paquete="${paquete}" ${selected}>${nombre}</option>`;
            });

            let valorCant = (cantPre) ? cantPre : '';

            row.innerHTML = `
                <td class="ps-4"><select name="ingrediente_id[]" class="form-select form-select-lg fs-6" onchange="actualizarCalculos(this)" required>${opciones}</select></td>
                <td class="text-center"><small class="text-muted d-block" style="font-size: 0.7rem;">Costo por <span class="lbl-unidad">-</span>:</small><span class="fw-bold text-secondary lbl-costo-unitario">$ 0.0000</span></td>
                <td><div class="input-group input-group-lg"><input type="number" step="0.01" name="cantidades[]" class="form-control fs-6" value="${valorCant}" placeholder="0" oninput="actualizarCalculos(this)" required><span class="input-group-text fw-bold text-secondary lbl-unidad" style="min-width: 60px; justify-content: center; font-size: 0.8rem;">-</span></div></td>
                <td class="text-end"><span class="fw-bold text-dark lbl-subtotal fs-6">$ 0.00</span></td>
                <td class="text-center pe-4"><button type="button" class="btn btn-outline-danger border-0" onclick="eliminarFila(this)"><i class="fa-solid fa-trash"></i></button></td>
            `;
            tbody.appendChild(row);
            
            if (idPre) { window.actualizarCalculos(row.querySelector('select')); }
        };

        window.actualizarCalculos = function(elemento) {
            const fila = elemento.closest('tr');
            const select = fila.querySelector('select');
            const inputCant = fila.querySelector('input[name="cantidades[]"]');
            const labelsUnidad = fila.querySelectorAll('.lbl-unidad');
            const labelCostoUnit = fila.querySelector('.lbl-costo-unitario');
            const labelSubtotal = fila.querySelector('.lbl-subtotal');
            const opcion = select.options[select.selectedIndex];
            
            const unidadId = parseInt(opcion.getAttribute('data-unidad-id')) || 0;
            const precioPaquete = parseFloat(opcion.getAttribute('data-precio')) || 0;
            const tamanoPaquete = parseFloat(opcion.getAttribute('data-paquete')) || 0;

            let factor = 1;
            let etiquetaUnidad = 'Und';
            if (unidadId === 1) { etiquetaUnidad = 'gr'; factor = 1; } 
            else if (unidadId === 2) { etiquetaUnidad = 'gr'; factor = 1000; } 
            else if (unidadId === 3) { etiquetaUnidad = 'ml'; factor = 1; } 
            else if (unidadId === 4) { etiquetaUnidad = 'ml'; factor = 1000; }

            labelsUnidad.forEach(lbl => lbl.textContent = etiquetaUnidad);
            
            let costoUnitario = 0;
            let tamanoReal = tamanoPaquete * factor;
            if (tamanoReal > 0) { costoUnitario = precioPaquete / tamanoReal; }
            
            labelCostoUnit.textContent = '$ ' + costoUnitario.toFixed(4);
            const cantidadUsada = parseFloat(inputCant.value) || 0;
            const subtotal = costoUnitario * cantidadUsada;
            labelSubtotal.textContent = '$ ' + window.formatearDinero(subtotal);
            window.calcularTotalGeneral();
        };

        window.calcularTotalGeneral = function() {
            const subtotales = document.querySelectorAll('.lbl-subtotal');
            let totalIngredientes = 0;
            subtotales.forEach(span => { totalIngredientes += parseFloat(span.textContent.replace('$', '').replace(/,/g, '')) || 0; });

            let totalIndirectos = 0;
            document.querySelectorAll('.check-gasto:checked').forEach(check => {
                const precio = parseFloat(check.getAttribute('data-precio')) || 0;
                const esFijo = check.getAttribute('data-fijo') === "1";
                if (esFijo) { totalIndirectos += precio; } 
                else { totalIndirectos += (totalIngredientes * (precio / 100)); }
            });

            const displayTotal = document.getElementById('displayTotalCosto');
            if (displayTotal) { displayTotal.textContent = '$ ' + window.formatearDinero(totalIngredientes + totalIndirectos); }
        };

        window.eliminarFila = function(boton) { boton.closest('tr').remove(); window.calcularTotalGeneral(); };

        // Inicialización
        if (detallesActuales.length > 0) {
            detallesActuales.forEach(item => {
                const idDet = item.Id_ingrediente || item.id_ingrediente || item.id;
                const cantDet = item.cantidad_requerida || item.cant;
                window.agregarFila(idDet, cantDet);
            });
        } else {
            window.agregarFila();
        }

        // Forzamos un primer cálculo para sumar los gastos indirectos que ya vengan pre-marcados
        setTimeout(() => {
            if (typeof window.calcularTotalGeneral === 'function') {
                window.calcularTotalGeneral();
            }
        }, 50);
    }
});