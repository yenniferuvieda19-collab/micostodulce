<?php

namespace App\Controllers;
use App\Models\InventarioModel;
use App\Models\VentaModel;
use App\Models\RecetaModel;

class Ventas extends BaseController
{
    public function index()
    {
        $ventaModel = new VentaModel;
        $data['ventas'] = $ventaModel->where('Id_usuario', session()->get('Id_usuario'))
                                 ->orderBy('fecha_venta', 'DESC')
                                 ->findAll();
        
        return view('ventas/index', $data);
    }

    public function crear()
    {
        $inventarioModel = new InventarioModel();
        
        $data['producciones'] = $inventarioModel->where('Id_usuario', session()->get('Id_usuario'))
                                                ->where('cantidad_producida >', 0)
                                                ->findAll();

        return view('ventas/crear', $data);
    }

    public function guardar()
    {
        $ventaModel = new VentaModel();
        $inventarioModel = new InventarioModel();

        $IdProduccion    = $this->request->getVar('id_inventario');
        $idUsuario       = session()->get('Id_usuario');
        $CantidadVendida = $this->request->getPost('vendidas');
        $PrecioUnitario  = $this->request->getPost('precio_unitario');
        $VentaTotal      = $this->request->getPost('precio_total');

        $registroInventario = $inventarioModel->find($IdProduccion);

        if (!$registroInventario) {
            return redirect()->back()->with('error', 'El registro de inventario no existe.');
        }

        $NombrePostre = $registroInventario['nombre_receta'];

        if ($registroInventario['cantidad_producida'] < $CantidadVendida) {
            return redirect()->back()->with('error', 'No tienes suficientes unidades. Stock actual: ' . $registroInventario['cantidad_producida']);
        }

        $nuevo_stock = $registroInventario['cantidad_producida'] - $CantidadVendida;
        $nuevo_costo_adicional = $registroInventario['costo_adicional_total'] - $VentaTotal;

        $inventarioModel->update($IdProduccion, [
            'cantidad_producida'    => $nuevo_stock,
            'costo_adicional_total' => $nuevo_costo_adicional
        ]);

        $ventaModel->insert([
            'nombre_receta'      => $NombrePostre,
            'Id_usuario'         => $idUsuario,
            'Id_produccion'      => $IdProduccion,
            'cantidad_vendida'   => $CantidadVendida,
            'precio_unitario'    => $PrecioUnitario,
            'precio_venta_total' => $VentaTotal,
            'fecha_venta'        => date('Y-m-d')
        ]);      

        return redirect()->to(base_url('ventas'))->with('mensaje', 'Venta registrada e inventario actualizado.');
    }

    public function detalle($id = null)
    {
        $ventaModel = new VentaModel();
        $inventarioModel = new InventarioModel();
        $recetaModel = new RecetaModel();

        $venta = $ventaModel->find($id);

        if (!$venta) {
            return redirect()->to(base_url('ventas'))->with('error', 'No se encontró el registro de la venta.');
        }

        // --- CÁLCULOS A PRUEBA DE FALLOS ---
        $costoUnitarioReal = 0;

        // 1. Intentamos buscar el costo desde la receta (la mejor fuente de verdad)
        $produccion = $inventarioModel->find($venta['Id_produccion']);
        
        if ($produccion && isset($produccion['Id_receta'])) {
            $receta = $recetaModel->find($produccion['Id_receta']);
            if ($receta && $receta['porciones'] > 0) {
                $costoUnitarioReal = $receta['costo_ingredientes'] / $receta['porciones'];
            }
        }

        // 2. Si falló la ruta de la receta, usamos el costo guardado en producción (pero ojo, puede ser el precio de venta)
        if ($costoUnitarioReal == 0 && $produccion) {
            // Si el costo unitario en producción es igual al precio de venta, no lo usamos porque daría 0 de ganancia
            // En su lugar, estimamos que el costo real es el 70% del precio de venta (margen de ganancia típico del 30%)
            if ($produccion['costo_unitario'] < $venta['precio_unitario']) {
                $costoUnitarioReal = $produccion['costo_unitario'];
            } else {
                $costoUnitarioReal = $venta['precio_unitario'] * 0.70; 
            }
        }

        // 3. Si nada funcionó (no hay producción), usamos la estimación del 70%
        if ($costoUnitarioReal == 0) {
            $costoUnitarioReal = $venta['precio_unitario'] * 0.70;
        }
        
        // Cálculos finales para el gráfico
        $costoTotal = $costoUnitarioReal * $venta['cantidad_vendida'];
        $gananciaNeta = $venta['precio_venta_total'] - $costoTotal;

        $data = [
            'venta' => $venta,
            'chart_costo' => round($costoTotal, 2),
            'chart_ganancia' => round($gananciaNeta, 2),
        ];

        return view('ventas/detalles', $data); 
    }

    public function eliminar($id = null)
    {
        $ventaModel = new VentaModel();
        
        $venta = $ventaModel->where('Id_venta', $id)
                            ->where('Id_usuario', session()->get('Id_usuario'))
                            ->first();

        if (!$venta) {
            return redirect()->to(base_url('ventas'))->with('error', 'Registro no encontrado o no tienes permiso.');
        }

        if ($ventaModel->delete($id)) {
            return redirect()->to(base_url('ventas'))->with('mensaje', 'El registro de venta ha sido eliminado.');
        } else {
            return redirect()->to(base_url('ventas'))->with('error', 'No se pudo eliminar el registro.');
        }
    }
}