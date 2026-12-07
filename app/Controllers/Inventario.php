<?php

namespace App\Controllers;

use App\Models\inventarioModel;
use App\Models\RecetaModel;

class Inventario extends BaseController
{
    public function index()
    {
        $inventarioModel = new inventarioModel();
        $idUsuario = session()->get('Id_usuario');
        
        $data['producciones'] = $inventarioModel->select('produccion.*, recetas.nombre_postre')
            ->join('recetas', 'recetas.Id_receta = produccion.Id_receta', 'left')
            ->where('produccion.Id_usuario', $idUsuario)
            ->orderBy('fecha_produccion', 'DESC')
            ->findAll();

        return view('inventario/index', $data);
    }

    public function crear()
    {
        $recetaModel = new RecetaModel();
        
        $data['recetas'] = $recetaModel->where('Id_usuario', session()->get('Id_usuario'))
                                     ->orderBy('nombre_postre', 'ASC')
                                     ->findAll();

        return view('inventario/crear', $data);
    }

    public function guardar() 
    {
        $recetaModel = new RecetaModel();
        $inventarioModel = new inventarioModel();

        $id_receta = $this->request->getPost('id_receta');
        $cantidad_nueva = $this->request->getPost('stock_disponible'); 
        $fecha = date('Y-m-d');
        $idUsuario = session()->get('Id_usuario');

        $receta = $recetaModel->find($id_receta);
        if (!$receta) {
            return redirect()->back()->with('error', 'Receta no encontrada');
        }
        
        // ============================================
        // CÁLCULO CORREGIDO: Costo real de producción
        // ============================================
        // Costo unitario REAL = costo total de ingredientes / porciones de la receta
        $porciones = ($receta['porciones'] > 0) ? $receta['porciones'] : 1;
        $costoUnitarioReal = $receta['costo_ingredientes'] / $porciones;
        
        // Costo total del lote producido (costo real de todos los ingredientes)
        $costoTotalLote = $receta['costo_ingredientes'];
        
        // Precio de venta total del lote (lo que se espera recibir al vender todo)
        $precioVentaLote = $receta['precio_venta_sug'];

        $registroExistente = $inventarioModel->where('Id_receta', $id_receta)
                                     ->where('Id_usuario', $idUsuario)
                                     ->first();

        if ($registroExistente) {
            $nueva_cantidad_total = $registroExistente['cantidad_producida'] + $cantidad_nueva;

            $dataUpdate = [
                'Id_usuario'            => $idUsuario,
                'cantidad_producida'    => $nueva_cantidad_total,
                'fecha_produccion'      => $fecha, 
                // Acumulamos el costo adicional total (precio de venta esperado)
                'costo_adicional_total' => $registroExistente['costo_adicional_total'] + $precioVentaLote,
                // Acumulamos el costo real de los ingredientes
                'costo_total_lote'      => $registroExistente['costo_total_lote'] + $costoTotalLote,
                // Guardamos el costo unitario real (lo que cuesta una porción)
                'costo_unitario'        => $costoUnitarioReal
            ];

            $inventarioModel->update($registroExistente['Id_produccion'], $dataUpdate);
            $mensaje = "Inventario actualizado: ahora tienes $nueva_cantidad_total porciones de {$receta['nombre_postre']}.";
        } else {
            $dataInsert = [
                'Id_usuario'            => $idUsuario,
                'Id_receta'             => $id_receta,
                'nombre_receta'         => $receta['nombre_postre'],
                'cantidad_producida'    => $cantidad_nueva,
                'fecha_produccion'      => $fecha,
                'costo_adicional_total' => $precioVentaLote,
                'costo_total_lote'      => $costoTotalLote,
                'costo_unitario'        => $costoUnitarioReal
            ];

            $inventarioModel->insert($dataInsert);
            $mensaje = '¡Producción registrada con éxito!';
        }

        return redirect()->to(base_url('inventario'))->with('mensaje', $mensaje);
    }

    public function ver($id)
    {
        $inventarioModel = new inventarioModel();
        $data['p'] = $inventarioModel->select('produccion.*, recetas.nombre_postre')
            ->join('recetas', 'recetas.Id_receta = produccion.Id_receta', 'left')
            ->find($id);

        if (!$data['p']) {
            return redirect()->to(base_url('inventario'))->with('error', 'No se encontró el registro.');
        }

        return view('inventario/ver', $data);
    }

    public function eliminar($id)
    {
        $inventarioModel = new inventarioModel();

        try {
            if ($inventarioModel->delete($id)) {
                return redirect()->to(base_url('inventario'))->with('mensaje', 'Registro eliminado correctamente.');
            }
            
            return redirect()->to(base_url('inventario'))->with('error', 'No se pudo encontrar el registro para eliminar.');

        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            if (strpos($e->getMessage(), '1451') !== false) {
                return redirect()->to(base_url('inventario'))->with('error', 'No puedes eliminar esta producción porque ya tiene ventas registradas asociadas.');
            }

            return redirect()->to(base_url('inventario'))->with('error', 'No puedes borrar este registro porque tienes ventas de esta producción.');
        }
    }
}