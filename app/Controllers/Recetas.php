<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RecetaModel;
use App\Models\IngredienteModel;
use App\Models\IngredientesRecetasModel;
use App\Models\GastoAdicionalModel;
use App\Models\GastosRecetasModel;

class Recetas extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $model = new RecetaModel();
        $idUsuario = session()->get('Id_usuario');

        $data['recetas'] = $model->where('Id_usuario', $idUsuario)->findAll();

        return view('recetas/index', $data);
    }

    public function crear()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $ingModel = new IngredienteModel();
        $gastoModel = new GastoAdicionalModel();
        $idUsuario = session()->get('Id_usuario');

        $data['ingredientes'] = $ingModel->where('Id_usuario', $idUsuario)
            ->where('costo_unidad >', 0.0001)
            ->orderBy('nombre_ingrediente', 'ASC')
            ->findAll();

        $data['gastos'] = $gastoModel->where('Id_usuario', $idUsuario)->findAll();

        return view('recetas/crear', $data);
    }

    public function guardar()
    {
        $recetaModel      = new RecetaModel();
        $ingModel         = new IngredienteModel();
        $detalleModel     = new IngredientesRecetasModel();
        $gastoModel       = new GastoAdicionalModel();
        $gastoRecetaModel = new GastosRecetasModel(); 

        $ingredientesIds = $this->request->getPost('ingrediente_id');
        $cantidades      = $this->request->getPost('cantidades');
        $gastosIds       = $this->request->getPost('gasto_id');
        $inputGanancia   = $this->request->getPost('ganancia');

        $gananciaReal    = ($inputGanancia > 0) ? $inputGanancia : 30;
        $idUsuario       = session()->get('Id_usuario');

        // 1. Crear cabecera
        $dataReceta = [
            'Id_usuario'          => $idUsuario,
            'nombre_postre'       => $this->request->getPost('nombre'),
            'porciones'           => $this->request->getPost('porciones'),
            'costo_ingredientes'  => 0,
            'precio_venta_sug'    => 0,
            'porcentaje_ganancia' => $gananciaReal,
            'notas'               => $this->request->getPost('notas')
        ];

        $idReceta = $recetaModel->insert($dataReceta, true);

        // 2. Procesar Ingredientes
        $costoTotalIngredientes = 0;

        if ($ingredientesIds) {
            foreach ($ingredientesIds as $index => $idIng) {
                if (!empty($idIng) && !empty($cantidades[$index]) && $cantidades[$index] > 0) {
                    $infoIngrediente = $ingModel->find($idIng);

                    if ($infoIngrediente) {
                        $precioPaquete  = floatval($infoIngrediente['costo_unidad']);
                        $tamanoPaquete  = floatval($infoIngrediente['cantidad_paquete']);
                        $cantidadUsada  = floatval($cantidades[$index]);
                        $idUnidadBase   = intval($infoIngrediente['Id_unidad_base']);

                        $factor = 1;
                        if ($idUnidadBase == 2 || $idUnidadBase == 4) { $factor = 1000; }
                        $tamanoReal = $tamanoPaquete * $factor;

                        $costoInsumo = 0;
                        if ($tamanoReal > 0) {
                            $costoUnitarioReal = $precioPaquete / $tamanoReal;
                            $costoInsumo = $costoUnitarioReal * $cantidadUsada;
                        }

                        $costoTotalIngredientes += $costoInsumo;

                        $detalleModel->insert([
                            'Id_receta'          => $idReceta,
                            'id_ingrediente'     => $idIng,
                            'cantidad_requerida' => $cantidadUsada,
                            'unidad_receta'      => 'unidad'
                        ]);
                    }
                }
            }
        }

        // 3. Procesar Gastos Indirectos
        $costoTotalIndirectos = 0;

        if ($gastosIds) {
            foreach ($gastosIds as $idGasto) {
                $infoGasto = $gastoModel->find($idGasto);
                
                if ($infoGasto) {
                    $valorGasto = floatval($infoGasto['precio_unitario']);
                    $esFijo     = ($infoGasto['es_fijo'] == 1);
                    $montoAplicado = 0;

                    if ($esFijo) {
                        $montoAplicado = $valorGasto;
                    } else {
                        $montoAplicado = $costoTotalIngredientes * ($valorGasto / 100);
                    }

                    $costoTotalIndirectos += $montoAplicado;

                    $gastoRecetaModel->insert([
                        'Id_receta'       => $idReceta,
                        'Id_gasto'        => $idGasto,
                        'precio_aplicado' => $montoAplicado
                    ]);
                }
            }
        }

        // 4. Cálculo financiero final
        $costoProduccionTotal = $costoTotalIngredientes + $costoTotalIndirectos;
        $gananciaDinero = $costoProduccionTotal * ($gananciaReal / 100);
        $precioVenta    = $costoProduccionTotal + $gananciaDinero;

        $recetaModel->update($idReceta, [
            'costo_ingredientes' => $costoProduccionTotal,
            'precio_venta_sug'   => $precioVenta
        ]);

        return redirect()->to(base_url('recetas'))->with('mensaje', 'Receta creada exitosamente.');
    }

    public function ver($id = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $recetaModel  = new RecetaModel();
        $detalleModel = new IngredientesRecetasModel();

        $data['receta'] = $recetaModel->find($id);

        if (!$data['receta']) {
            return redirect()->to(base_url('recetas'))->with('error', 'Receta no encontrada');
        }

        $data['detalles'] = $detalleModel->select('ingredientes_recetas.*, ingredientes.nombre_ingrediente, ingredientes.Id_unidad_base')
            ->join('ingredientes', 'ingredientes.Id_ingrediente = ingredientes_recetas.id_ingrediente')
            ->where('ingredientes_recetas.Id_receta', $id)
            ->findAll();

        return view('recetas/ver', $data); // Nota: Lo cambié a 'ver' porque así se llama tu archivo, en tu código original decía 'VerReceta'
    }

    public function editar($id = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $recetaModel      = new RecetaModel();
        $ingModel         = new IngredienteModel();
        $detalleModel     = new IngredientesRecetasModel();
        $gastoModel       = new GastoAdicionalModel();
        $gastoRecetaModel = new GastosRecetasModel(); // <-- Asegúrate de tener este modelo

        $idUsuario = session()->get('Id_usuario');

        $data['receta'] = $recetaModel->find($id);

        if (!$data['receta']) {
            return redirect()->to(base_url('recetas'))->with('error', 'Receta no encontrada');
        }

        // Ingredientes disponibles
        $data['ingredientes'] = $ingModel->where('Id_usuario', $idUsuario)
            ->where('costo_unidad >', 0.0001)
            ->orderBy('nombre_ingrediente', 'ASC')
            ->findAll();

        // Ingredientes de la receta
        $data['detalles'] = $detalleModel->where('Id_receta', $id)->findAll();

        // NUEVO: Traer los gastos disponibles y los que ya están guardados en la receta
        $data['gastos'] = $gastoModel->where('Id_usuario', $idUsuario)->findAll();
        
        // Obtenemos los IDs de los gastos asociados a esta receta
        $gastosAsociados = $gastoRecetaModel->where('Id_receta', $id)->findAll();
        $data['gastos_receta'] = array_column($gastosAsociados, 'Id_gasto'); 

        return view('recetas/editar', $data);
    }

    public function actualizar($id = null)
    {
        $recetaModel      = new RecetaModel();
        $ingModel         = new IngredienteModel();
        $detalleModel     = new IngredientesRecetasModel();
        $gastoModel       = new GastoAdicionalModel();
        $gastoRecetaModel = new GastosRecetasModel();

        $ingredientesIds = $this->request->getPost('ingrediente_id');
        $cantidades      = $this->request->getPost('cantidades');
        $gastosIds       = $this->request->getPost('gasto_id');
        $inputGanancia   = $this->request->getPost('ganancia');

        $gananciaReal    = ($inputGanancia > 0) ? $inputGanancia : 30;
        
        $costoTotalIngredientes = 0;
        $detallesNuevos = [];

        // 1. Procesar Ingredientes
        if ($ingredientesIds) {
            foreach ($ingredientesIds as $index => $idIng) {
                if (!empty($idIng) && !empty($cantidades[$index]) && $cantidades[$index] > 0) {

                    $infoIngrediente = $ingModel->find($idIng);

                    if ($infoIngrediente) {
                        $precioPaquete  = floatval($infoIngrediente['costo_unidad']);
                        $tamanoPaquete  = floatval($infoIngrediente['cantidad_paquete']);
                        $cantidadUsada  = floatval($cantidades[$index]);
                        $idUnidadBase   = intval($infoIngrediente['Id_unidad_base']); 

                        $factor = 1;
                        if ($idUnidadBase == 2 || $idUnidadBase == 4) { $factor = 1000; }
                        $tamanoReal = $tamanoPaquete * $factor;

                        $costoInsumo = 0;
                        if ($tamanoReal > 0) {
                            $costoUnitarioReal = $precioPaquete / $tamanoReal;
                            $costoInsumo = $costoUnitarioReal * $cantidadUsada;
                        }

                        $costoTotalIngredientes += $costoInsumo;

                        $detallesNuevos[] = [
                            'Id_receta'          => $id,
                            'id_ingrediente'     => $idIng,
                            'cantidad_requerida' => $cantidadUsada,
                            'unidad_receta'      => 'unidad'
                        ];
                    }
                }
            }
        }

        // 2. Procesar Gastos Indirectos
        $costoTotalIndirectos = 0;
        
        // Primero limpiamos los gastos anteriores de esta receta
        $gastoRecetaModel->where('Id_receta', $id)->delete();

        if ($gastosIds) {
            foreach ($gastosIds as $idGasto) {
                $infoGasto = $gastoModel->find($idGasto);
                
                if ($infoGasto) {
                    $valorGasto = floatval($infoGasto['precio_unitario']);
                    $esFijo     = ($infoGasto['es_fijo'] == 1);
                    $montoAplicado = 0;

                    if ($esFijo) {
                        $montoAplicado = $valorGasto;
                    } else {
                        $montoAplicado = $costoTotalIngredientes * ($valorGasto / 100);
                    }

                    $costoTotalIndirectos += $montoAplicado;

                    $gastoRecetaModel->insert([
                        'Id_receta'       => $id,
                        'Id_gasto'        => $idGasto,
                        'precio_aplicado' => $montoAplicado
                    ]);
                }
            }
        }

        // 3. Cálculo final
        $costoProduccionTotal = $costoTotalIngredientes + $costoTotalIndirectos;
        $gananciaDinero = $costoProduccionTotal * ($gananciaReal / 100);
        $precioVenta    = $costoProduccionTotal + $gananciaDinero;

        $recetaModel->update($id, [
            'nombre_postre'       => $this->request->getPost('nombre'),
            'porciones'           => $this->request->getPost('porciones'),
            'costo_ingredientes'  => $costoProduccionTotal,
            'precio_venta_sug'    => $precioVenta,
            'porcentaje_ganancia' => $gananciaReal,
            'notas'               => $this->request->getPost('notas')
        ]);

        // Eliminamos y reinsertamos ingredientes
        $detalleModel->where('Id_receta', $id)->delete();
        if (!empty($detallesNuevos)) {
            $detalleModel->insertBatch($detallesNuevos);
        }

        return redirect()->to(base_url('recetas'))->with('mensaje', 'Receta actualizada exitosamente.');
    }

    public function borrar($id = null)
    {
        $recetaModel = new RecetaModel();
        $detalleModel = new IngredientesRecetasModel();
        $gastoRecetaModel = new GastosRecetasModel(); // <-- Añadido para limpiar la tabla intermedia

        if ($id) {
            try {
                // Borramos primero las relaciones
                $detalleModel->builder()->where('Id_receta', $id)->delete();
                $gastoRecetaModel->builder()->where('Id_receta', $id)->delete();
                
                // Luego la receta principal
                $recetaModel->delete($id);
                
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'No se puede eliminar la receta porque ya tiene registros de producción o ventas asociados.');
            }
        }

        $origen = $this->request->getGet('ref');

        if ($origen === 'panel') {
            return redirect()->to(base_url('panel'))->with('mensaje', 'Receta eliminada correctamente.');
        }

        return redirect()->to(base_url('recetas'))->with('mensaje', 'Receta eliminada correctamente.');
    }
}