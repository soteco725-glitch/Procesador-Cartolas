<?php

namespace App\Controllers;


use App\Models\MenuModel;
use App\Models\ProcesadorCartolasModel;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Smalot\PdfParser\Parser;




class Procesador_cartolas extends BaseController
{

   public function index($resultado = null)
    {
        $data['contenido'] = 'Procesador_cartolas/index';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;       
        
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $lista_bancos = $ProcesadorCartolasModel->lista_bancos();
        $data['lista_bancos'] = $lista_bancos;

        

        if(!empty($banco_id)){
            $n_cuenta = $ProcesadorCartolasModel->n_cuenta_por_banco($banco_id);
            $data['n_cuenta'] = $n_cuenta;
            $data['banco_id'] = $banco_id;           
        }

        if(!empty($resultado)){
            $data['resultado'] = $resultado;
            var_dump($resultado);
        }

        return view('dashboard', $data);
    }


    public function n_cuentas()
    {
        try {

            $ProcesadorCartolasModel = new ProcesadorCartolasModel();

            $banco_id = $this->request->getPost('banco_id');

            if (empty($banco_id)) {

                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Banco ID vacío',
                    'data' => []
                ])->setStatusCode(400);
            }

            $n_cuenta = $ProcesadorCartolasModel->n_cuenta_por_banco($banco_id);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Cuentas obtenidas correctamente',
                'data' => $n_cuenta
            ])->setStatusCode(200);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error en el servidor',
                'error' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    
    public function obtener_configuracion()
    {
        try {

            $ProcesadorCartolasModel = new ProcesadorCartolasModel();

            $id_n_cuenta  = $this->request->getPost('n_cuenta_banco');
            $tipo_archivo = $this->request->getPost('tipo_archivo');

            if (empty($id_n_cuenta)) {

                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'N° Cuenta vacío',
                    'data' => []
                ])->setStatusCode(400);

            }

            if (empty($tipo_archivo)) {

                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Tipo de archivo vacío',
                    'data' => []
                ])->setStatusCode(400);

            }

            $configuraciones = $ProcesadorCartolasModel->obtener_configuracion(
                $id_n_cuenta,
                $tipo_archivo
            );

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Configuraciones obtenidas correctamente',
                'data' => $configuraciones
            ])->setStatusCode(200);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error en el servidor',
                'error' => $e->getMessage()
            ])->setStatusCode(500);

        }
    }

    public function previsualizar_cartola_xlsx_banco($id_cartola_cabecera){
        $data['contenido'] = 'Procesador_cartolas/previsualizar_banco';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;       
        
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $obtener_datos_cartola_cabecera = $ProcesadorCartolasModel->leer_cabecera_cartola_banco($id_cartola_cabecera);
        $data['obtener_datos_cartola_cabecera'] = $obtener_datos_cartola_cabecera;

        $obtener_movimientos_cartola = $ProcesadorCartolasModel->leer_movimientos_cartola_banco($id_cartola_cabecera);
        $data['obtener_movimientos_cartola'] = $obtener_movimientos_cartola;
        return view('dashboard', $data);

    }

    

    public function guardar_flexline($id_cartola_cabecera)
    {
        
        //echo $id_cartola_cabecera;

        ////////////////////////////////////////////////////////////
        /////// OBTENEMOS LOS DATOS DE LA CABECERA Y MOVIMIENTOS ///
        ////////////////////////////////////////////////////////////

        $ProcesadorCartolasModel = new ProcesadorCartolasModel();

        $cabecera = $ProcesadorCartolasModel
                ->leer_cabecera_cartola_banco($id_cartola_cabecera);

        $movimientos = $ProcesadorCartolasModel
                ->leer_movimientos_cartola_banco($id_cartola_cabecera);
        /////////////////////////////////////////////////////////////
        /////CAMPOS QUE DESCONOSCO DE LA CABECERA DE FLEXLINE ///////
        //// EMPRESA CHARRIOT ///////////
        $empresa = '104';
        $estado_flexline = 'S';
        $fecha_modificacion = null;
        $usuario_modificacion = null;
        $idCON_ENCCAR = null;
        $idSEG_EMPRESA = null;
        $idCON_CTACON = null;
        $idSEG_USUARIO = null;

        //////////////////////////////////////////////////
        ////-----------------------------------/////////////
        $cliente       = $cabecera['cliente'];
        $cuenta        = $cabecera['cuenta'];
        $saldo_inicial = $cabecera['saldo_inicial'];
        $saldo_final   = $cabecera['saldo_final'];
        $fecha_desde   = $cabecera['fecha_desde'];
        $fecha_hasta   = $cabecera['fecha_hasta'];
        $estado        = $cabecera['estado'];
        $fecha_creacion= $cabecera['fecha_creacion'];
        $ruta          = $cabecera['ruta'];
        $id_banco      = $cabecera['id_banco'];
        $num_cartola   = $cabecera['num_cartola'];
        $banco         = $cabecera['banco'];


       $id_cab_flexline = $ProcesadorCartolasModel->insert_cabecera_flexline([
            'empresa'       => $empresa,
            'fecha_inicio'  => $fecha_desde,
            'cuenta'        => $cuenta,
            'cartola'       => $num_cartola,
            'fecha_final'   => $fecha_hasta,
            'saldo_inicio'  => $saldo_inicial,
            'saldo_final'   => $saldo_final,
            'estado'        => $estado_flexline,
            'fecha_modif'   => $fecha_modificacion,
            'usuario_modif' => $usuario_modificacion,   
            'id_seg_empresa'=> $idSEG_EMPRESA,
            'id_con_ctacon' => $idCON_CTACON,
            'id_seg_usuario'=> $idSEG_USUARIO,
            'id_flexline'   => $idCON_ENCCAR,
        ]);
        //var_dump($id_cab_flexline);

        //Variable $i contador de movimientos 
        

        foreach ($movimientos as $mov) {

            $id         = $mov['id'];
            $cabecera   = $mov['id_cartola_cabecera_temp'];
            $fecha      = $mov['fecha'];
            $documento  = $mov['documento'];
            $descripcion= $mov['descripcion'];
            $cargo      = (float) $mov['cargo'];
            $abono      = (float) $mov['abono'];
            $saldo      = (float) $mov['saldo'];
            $creacion   = $mov['fecha_creacion'];

            /////////////////////////////////////////////////////////////
            /////CAMPOS QUE DESCONOSCO DEL MOVIMIENTO DE FLEXLINE ///////
            //// EMPRESA CHARRIOT ///////////
           /* $empresa = '104';
            $estado_flexline = 'S';
            $fecha_modificacion = null;
            $usuario_modificacion = null;
            $idCON_ENCCAR = null;
            $idSEG_EMPRESA = null;
            $idCON_CTACON = null;
            $idSEG_USUARIO = null;*/
            $referencia = $documento;
            $glosa = $descripcion;
            $debe = $cargo;
            $haber = $abono;
            ///DESCONOSCO EL VALOR ///
            $calce_banco = null;
            $tipo_documento = 'CARTOLA';
            $calce_fecha = null;
            $idCON_MOVCAR = null;
            $idSEG_EMPRESA = null;
            $idCON_CTACON = null;





            $id_mov_flexline = $ProcesadorCartolasModel->insert_movimiento_flexline([
            'empresa'       => $empresa,
            'fecha'  => $fecha,
            'cuenta'        => $cuenta,
            'cartola'       => $num_cartola,
            'secuencia'     => '1',
            'referencia' => $referencia,
            'glosa'   => $glosa,
            'debe'  => $debe,
            'haber' => $haber,
            'calce_banco' => $calce_banco,
            'tipo_documento'  => $tipo_documento,
            'calce_fecha' => $calce_fecha,  
            'idcon_movcar' => $idCON_MOVCAR,
            'id_seg_empresa'=> $idSEG_EMPRESA,
            'idcon_ctacon' => $idCON_CTACON,
            'idcon_enccar' => $id_cab_flexline
        ]);
         
        }

        $data = [
            'estado'       => 'IMPORTADO_FLEXLINE'
        ];



        $camb_estado = $ProcesadorCartolasModel->actulizar_estado_cabecera_importado_flexline($id_cartola_cabecera, $data);
       // var_dump($id_cab_flexline);
        $cantidadMovimientos = count($movimientos);
        $id_usuario = session()->get('id_usuario');

       // var_dump($id_usuario);
        //exit;

        $data = [
                    'id_cartola_cabecera_temp' => $id_cartola_cabecera,
                    'id_con_enccar' => $id_cab_flexline,
                    'cantidad_movimientos' => $cantidadMovimientos,
                    'id_seg_usuario'   => $id_usuario                  
                    
                ];

        $import_flex = $ProcesadorCartolasModel->insert_import_flexline($data);

        //exit;

        /*
        $cabecera contiene:

        id              => ID interno de la cartola
        cliente         => Nombre o razón social del cliente
        cuenta          => Número de cuenta corriente
        saldo_inicial   => Saldo al inicio del período
        saldo_final     => Saldo al término del período
        fecha_desde     => Fecha de inicio de la cartola
        fecha_hasta     => Fecha de término de la cartola
        estado          => Estado de procesamiento de la cartola
        fecha_creacion  => Fecha de creación del registro
        ruta            => Ruta física del archivo importado
        id_banco        => ID del banco asociado
        num_cartola     => Número de cartola informado por el banco
        banco           => Nombre del banco
        */

        /*
        $movimientos[n] contiene:

        id                        => ID interno del movimiento
        id_cartola_cabecera_temp  => ID de la cabecera a la que pertenece
        fecha                     => Fecha del movimiento bancario
        documento                 => Número de documento o referencia
        descripcion               => Glosa o descripción del movimiento
        cargo                     => Monto cargado (egreso)
        abono                     => Monto abonado (ingreso)
        saldo                     => Saldo acumulado después del movimiento
        fecha_creacion            => Fecha de creación del registro
        */

        /* INSERTAR EN FLEXLINE EN LA CABECERA 
        1	id Primaria	int(11)			No	Ninguna		AUTO_INCREMENT	Cambiar Cambiar	Eliminar Eliminar	
        2	empresa	varchar(20)	utf8mb4_general_ci		No	Ninguna			Cambiar Cambiar	Eliminar Eliminar	
        3	fecha_inicio	datetime			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        4	cuenta	varchar(12)	utf8mb4_general_ci		No	Ninguna			Cambiar Cambiar	Eliminar Eliminar	
        5	cartola	bigint(20)			No	Ninguna			Cambiar Cambiar	Eliminar Eliminar	
        6	fecha_final	datetime			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        7	saldo_inicio	decimal(24,8)			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        8	saldo_final	decimal(24,8)			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        9	estado	varchar(20)	utf8mb4_general_ci		Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        10	fecha_modif	datetime			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        11	usuario_modif	varchar(20)	utf8mb4_general_ci		Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        12	id_seg_empresa	int(11)			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        13	id_con_ctacon	int(11)			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        14	id_seg_usuario	int(11)			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        15	id_flexline	int(11)			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	
        16	fecha_guardado_flexline	datetime			Sí	NULL			Cambiar Cambiar	Eliminar Eliminar	

                
        */
        
        return redirect()->to('Procesador_cartolas/listado_cartolas');

        echo '<pre>';
        var_dump($movimientos);
        echo '</pre>';
    }

    public function actualizar_cabecera_cartola()
    {
        $id_cabecera   = $this->request->getPost('id_cabecera');

        $data = [
            'num_cartola'       => $this->request->getPost('num_cartola'),
            'cliente'       => $this->request->getPost('cliente'),
            'cuenta'        => $this->request->getPost('cuenta'),
            'saldo_inicial' => $this->request->getPost('saldo_inicial'),
            'saldo_final'   => $this->request->getPost('saldo_final'),
            'fecha_desde'   => $this->request->getPost('fecha_desde'),
            'fecha_hasta'   => $this->request->getPost('fecha_hasta'),
        ];

        $ProcesadorCartolasModel = new ProcesadorCartolasModel();

        $ProcesadorCartolasModel->actulizar_cabecera_banco_xlsx(
            $id_cabecera,
            $data
        );

        return redirect()->to(
            'Previsualizar_importancion_xlsx/mostrar_cartola_procesada/' . $id_cabecera
        );
    }

    
    public function importar_cartola()
    {
        $id_banco = $this->request->getPost('id_banco');

        $n_cuenta_banco = $this->request->getPost('n_cuenta_banco');

        $tipo_archivo = $this->request->getPost('tipo_archivo');

        $archivo = $this->request->getFile('archivo_importado');

        $idconfiguracion = $this->request->getPost('configuracion');
       // var_dump($idconfiguracion);
       // exit;


        // =========================================
        // VALIDAR BANCO
        // =========================================

        if (empty($id_banco)) {

            return redirect()->back()->with(

                'error',

                'Debe seleccionar un banco'
            );
        }

        // =========================================
        // VALIDAR CUENTA
        // =========================================

        if (empty($n_cuenta_banco)) {

            return redirect()->back()->with(

                'error',

                'Debe seleccionar una cuenta bancaria'
            );
        }

        // =========================================
        // VALIDAR TIPO
        // =========================================

        if (empty($tipo_archivo)) {

            return redirect()->back()->with(

                'error',

                'Debe seleccionar tipo de archivo'
            );
        }

        // =========================================
        // VALIDAR ARCHIVO
        // =========================================

        if (!$archivo || !$archivo->isValid()) {

            return redirect()->back()->with(

                'error',

                'Debe seleccionar un archivo válido'
            );
        }
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();

        $banco_slug = $ProcesadorCartolasModel->obtenerslugbanco($id_banco);
        //var_dump($banco_slug);
        
        $slug = $banco_slug[0]['slug'];

        $extension = strtolower($archivo->getExtension());

        $ruta_extension = $extension;

        $formatosPermitidos = ['xlsx', 'xls', 'csv', 'png', 'pdf', 'txt'];

        if (!in_array($extension, $formatosPermitidos)) {

            return redirect()->back()->with(
                'error',
                'Formato no permitido'
            );
        }

        $ruta = WRITEPATH . 'uploads/bancos/' . $slug . '/' . $extension . '/';

        $nombre = time() . '_' . $archivo->getName();

        $archivo->move($ruta, $nombre);

        $rutaArchivo = $ruta . $nombre;

        // =========================================
        // SE FILTRA SEGUN EL BANCO Y LA EXTENSION DEL ARCHIVO
        // =========================================

       // if($slug === 'bice'){


        if($extension === 'xlsx'){

                $resultado = $this->ProcesarXlxs($rutaArchivo, $n_cuenta_banco, $id_banco, $extension, $idconfiguracion);
                
  
                // =========================================
                // DATOS DE LA CABECERA DE LA CARTOLA ONTENIDOS DEL ARCHIVO XLSX
                // LA IDEA ES QUE ESTOS DATOS SE PUEDAN GUARDAR EN UNA TABLA TEMPORAL 
                // =========================================

                $cabecera = [
                    'num_cartola'   => $resultado['num_cartola'],
                    'cliente'       => $resultado['cliente'],
                    'cuenta'        => $resultado['cuenta'],
                    'saldo_inicial' => $resultado['saldo_inicial'],
                    'saldo_final'   => $resultado['saldo_final'],
                    'fecha_desde'   => $this->convertirFecha($resultado['fecha_desde']),
                    'fecha_hasta'   => $this->convertirFecha($resultado['fecha_hasta']),
                    'ruta' => $rutaArchivo,
                    'id_banco' => $id_banco,
                    'id_extension' => '2'
                ];
             /*  var_dump($cabecera);
               exit;*/

                $idCartolaTemp = $ProcesadorCartolasModel
                ->insertar_cartola_cabecera($cabecera);

                foreach ($resultado['movimientos'] as $movimiento) {
                    $ProcesadorCartolasModel
                        ->insertar_cartola_movimiento(
                            $idCartolaTemp,
                            $movimiento
                        );
                }

                return redirect()->to(
                    'Previsualizar_importancion_xlsx/mostrar_cartola_procesada/' . $idCartolaTemp
                );
                
                /*  echo '<pre>';
                print_r($resultado);
                echo '</pre>';*/

        }else if($extension === 'txt'){
                $resultado = $this->ProcesarTxt($rutaArchivo, $n_cuenta_banco, $id_banco, $extension);
                return $resultado;
        }else if($extension === 'pdf'){
                $resultado = $this->ProcesarPdf($rutaArchivo, $n_cuenta_banco, $id_banco, $extension);
                // $resultado = $this->testPdf($rutaArchivo);
               // echo "<pre>";
                var_dump($resultado);
               // echo "</pre>";
        }

              
    }

         
   
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
////////TEST FUNCIONA ////////////////////////////////
 public function ProcesarPdf($rutaArchivo)
{
    $engine = new \App\Libraries\PdfEngine();
    
    $textoCompleto = $engine->obtenerTexto($rutaArchivo);
    $lineas = explode("\n", $textoCompleto);
    
    echo "<pre>";
    echo "=== EXTRACCIÓN DE TABLA POR FECHAS ===\n\n";
    
    $transacciones = [];
    $transaccionActual = null;
    $fechaActual = null;
    $headerEncontrado = false;
    
    // Expresión regular para detectar fecha (DD/MM)
    $patronFecha = '/^(\d{2}\/\d{2})\s+/';
    
    // Expresión regular para detectar cabecera de columnas
    $patronCabecera = '/FECHA\s+DETALLE DE TRANSACCION/';
    
    foreach ($lineas as $numeroLinea => $linea) {
        $lineaLimpia = trim($linea);
        
        // Saltar líneas vacías
        if (empty($lineaLimpia)) {
            continue;
        }
        
        // Detectar cabecera de la tabla
        if (preg_match($patronCabecera, $lineaLimpia)) {
            $headerEncontrado = true;
            echo "📋 CABECERA DETECTADA:\n";
            echo "   " . $lineaLimpia . "\n\n";
            continue;
        }
        
        // Si encontramos una línea con fecha, es una nueva transacción
        if (preg_match($patronFecha, $lineaLimpia, $matches)) {
            // Guardar la transacción anterior si existe
            if ($transaccionActual !== null && $fechaActual !== null) {
                $transacciones[] = $transaccionActual;
            }
            
            $fechaActual = $matches[1];
            $transaccionActual = [
                'fecha' => $fechaActual,
                'linea_principal' => $lineaLimpia,
                'lineas_adicionales' => [],
                'numero_linea_inicio' => $numeroLinea + 1
            ];
            
            echo "\n📅 FECHA: {$fechaActual} (Línea " . ($numeroLinea + 1) . ")\n";
            echo "   " . $lineaLimpia . "\n";
            continue;
        }
        
        // Si estamos en una transacción y la línea no tiene fecha
        if ($transaccionActual !== null && $fechaActual !== null) {
            // Verificar si es una línea adicional de la misma transacción
            // (como "Cuota:Pago Cuota Leasing 10004280")
            if (strpos($lineaLimpia, 'Cuota:') !== false || 
                strpos($lineaLimpia, 'Pago Gasto Leasing') !== false) {
                $transaccionActual['lineas_adicionales'][] = $lineaLimpia;
                echo "   ↳ " . $lineaLimpia . "\n";
            } 
            // Si es SALDO INICIAL o SALDO FINAL, también pertenece a la transacción
            else if (strpos($lineaLimpia, 'SALDO INICIAL') !== false || 
                     strpos($lineaLimpia, 'SALDO FINAL') !== false) {
                // Si ya tenemos una fecha, esta línea complementa la transacción
                $transaccionActual['lineas_adicionales'][] = $lineaLimpia;
                echo "   ↳ " . $lineaLimpia . "\n";
            }
            // Si encontramos SALDO DISPONIBLE o RETENCION, es otra sección
            else if (strpos($lineaLimpia, 'SALDO DISPONIBLE') !== false ||
                     strpos($lineaLimpia, 'RETENCION') !== false) {
                // Guardar transacción actual y empezar nueva sección
                if ($transaccionActual !== null && $fechaActual !== null) {
                    $transacciones[] = $transaccionActual;
                }
                echo "\n📊 SECCIÓN: " . $lineaLimpia . "\n\n";
                $transaccionActual = null;
                $fechaActual = null;
            }
        }
    }
    
    // Guardar la última transacción
    if ($transaccionActual !== null && $fechaActual !== null) {
        $transacciones[] = $transaccionActual;
    }
    
    // Mostrar resumen de transacciones
    echo "\n" . str_repeat("=", 80) . "\n";
    echo "📊 RESUMEN DE TRANSACCIONES POR FECHA\n";
    echo str_repeat("=", 80) . "\n\n";
    
    foreach ($transacciones as $index => $transaccion) {
        echo sprintf("%d. Fecha: %s (Línea %d)\n", 
            $index + 1, 
            $transaccion['fecha'],
            $transaccion['numero_linea_inicio']
        );
        echo "   Principal: " . $transaccion['linea_principal'] . "\n";
        
        if (!empty($transaccion['lineas_adicionales'])) {
            echo "   Detalles adicionales:\n";
            foreach ($transaccion['lineas_adicionales'] as $adicional) {
                echo "      - " . $adicional . "\n";
            }
        }
        echo "\n";
    }
    
    echo "Total de transacciones encontradas: " . count($transacciones) . "\n";
    echo "</pre>";
}
///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
////////TEST TERMINA ////////////////////////////////
 

   
  

/*public function ProcesarPdf($rutaArchivo, $n_cuenta_banco, $id_banco, $extension)
{
    $engine = new \App\Libraries\PdfEngine();

    $texto = $engine->obtenerTexto($rutaArchivo);

    $lineas = preg_split('/\r\n|\r|\n/', $texto);

    $inicioTabla = false;

    $movimientos = [];

    $actual = [];

    foreach ($lineas as $linea) {

        $linea = rtrim($linea);

        if ($linea == '') {
            continue;
        }

        // Buscar el comienzo de la tabla
        if (!$inicioTabla) {

            if (strpos($linea, 'SALDO') !== false &&
                strpos($linea, 'DETALLE DE TRANSACCION') !== false) {

                $inicioTabla = true;
            }

            continue;
        }

        // Si llegó al resumen final se termina
        if (strpos($linea, 'RETENCION A 1 DIA') !== false) {

            if (!empty($actual)) {
                $movimientos[] = $actual;
            }

            break;
        }

        // ¿Empieza con fecha?
        if (preg_match('/^\s*\d{2}\/\d{2}/', $linea)) {

            if (!empty($actual)) {
                $movimientos[] = $actual;
            }

            $actual = [
                'lineas' => [$linea]
            ];

        } else {

            if (!empty($actual)) {
                $actual['lineas'][] = $linea;
            }

        }

    }

    echo "<pre>";

    foreach ($movimientos as $i => $mov) {

        echo "Movimiento ".($i+1).PHP_EOL;

        foreach ($mov['lineas'] as $l) {
            echo $l.PHP_EOL;
        }

        echo str_repeat("-",80).PHP_EOL;
    }

    echo "</pre>";
}*/

 /*   public function ProcesarPdf($rutaArchivo, $n_cuenta_banco, $id_banco, $extension){
         // $pdf = WRITEPATH . 'uploads/cartola.pdf';

        $engine = new \App\Libraries\PdfEngine();

        echo "<pre>";
        echo $engine->obtenerTexto($rutaArchivo);
    }*/

   
    public function ProcesarTxt($rutaArchivo, $n_cuenta_banco, $id_banco, $extension)
    {
       // $ruta = WRITEPATH . 'uploads/bancos/santander/txt/cartola_banco_santander.txt';
        $ruta = $rutaArchivo;
        if (!file_exists($ruta)) {
            echo "El archivo no existe.";
            return;
        }

        // Leer archivo completo
        $contenido = file_get_contents($ruta);

        // Separar por líneas
        $lineas = preg_split('/\r\n|\r|\n/', trim($contenido));

        // ============================
        // CABECERA
        // ============================

        $num_cartola = array_map(function($valor){
            return trim($valor, '" ');
        }, explode(',', $lineas[0]));

        // ============================
        // COLUMNAS
        // ============================

        $columnas = array_map(function($valor){
            return trim($valor, '" ');
        }, explode(',', $lineas[1]));

        // ============================
        // MOVIMIENTOS
        // ============================

        $movimientos = [];

        for ($i = 2; $i < count($lineas); $i++) {

            if (trim($lineas[$i]) == '') {
                continue;
            }

            $fila = array_map(function($valor){
                return trim($valor, '" ');
            }, explode(',', $lineas[$i]));

            $movimientos[] = $fila;
        }

        // ============================
        // IMPRIMIR RESULTADOS
        // ============================

        echo "<h3>Cabecera</h3>";
        echo "<pre>";
        print_r($num_cartola);
        $num_cartola = $num_cartola[1];
        echo "</pre>";
        $cabecera = [
                    'num_cartola'   => $num_cartola,
                    'cliente'       => '',
                    'cuenta'        => $n_cuenta_banco,
                    'saldo_inicial' => '',
                    'saldo_final'   => '',
                    'fecha_desde'   => '',
                    'fecha_hasta'   => '',
                    'ruta' => $rutaArchivo,
                    'id_banco' => $id_banco,
                    'id_extension' => '6'
                ];
       // var_dump($cabecera);
        //exit;
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $idCartolaTemp = $ProcesadorCartolasModel->insertar_cartola_cabecera($cabecera);
        
        echo "<h3>Columnas</h3>";
        echo "<pre>";
        print_r($columnas);
        echo "</pre>";

            

        echo "<h3>Movimientos</h3>";
        echo "<pre>";
        print_r($movimientos);
        echo "</pre>";

        foreach ($movimientos as $fila) {

            $monto = (int)$fila[3];

            $movimiento = [

                'fecha' => trim($fila[1]),

                'documento' => trim($fila[2]),

                'descripcion' => trim($fila[6]),

                'cargos' => $monto < 0 ? abs($monto) : 0,

                'abonos' => $monto > 0 ? $monto : 0,

                'saldos_contables' => (int)$fila[5]

            ];

            $ProcesadorCartolasModel->insertar_cartola_movimiento($idCartolaTemp, $movimiento);
        }

          return redirect()->to(
                    'Previsualizar_importancion_xlsx/mostrar_cartola_procesada/' . $idCartolaTemp
                );

    }

   
    public function accion_xlsx_banco()
    {
        $idCartolaTemp = $this->request->getPost('id');
        $accion  = $this->request->getPost('accion');

        $ProcesadorCartolasModel = new ProcesadorCartolasModel();

        // =========================================
        // GUARDAR
        // =========================================
        if ($accion === 'GUARDAR') {

            $ProcesadorCartolasModel->actualizar_cabecera_banco(
                $idCartolaTemp,
                [
                    'estado' => 'CONFIRMADA'
                ]
            );

            return redirect()->to('Procesador_cartolas/detalle_xlsx_banco/' . $idCartolaTemp);
        }

        // =========================================
        // CANCELAR
        // =========================================
        if ($accion === 'CANCELAR') {

            $ProcesadorCartolasModel->actualizar_cabecera_banco(
                $idCartolaTemp,
                [
                    'estado' => 'CANCELADA'
                ]
            );

            return redirect()->to('Procesador_cartolas/detalle_xlsx_banco/' . $idCartolaTemp);
        }

        return redirect()->back()->with('error', 'Acción inválida');
    }

    public function detalle_xlsx_banco($id_cartola_cabecera){
        $data['contenido'] = 'Procesador_cartolas/detalle_cartola_banco';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;       
       
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $obtener_datos_cartola_cabecera = $ProcesadorCartolasModel->leer_cabecera_cartola_banco($id_cartola_cabecera);
        $data['obtener_datos_cartola_cabecera'] = $obtener_datos_cartola_cabecera;

        $obtener_movimientos_cartola = $ProcesadorCartolasModel->leer_movimientos_cartola_banco($id_cartola_cabecera);
        $data['obtener_movimientos_cartola'] = $obtener_movimientos_cartola;

        return view('dashboard', $data);


    }
    public function descargar_xlsx_banco($id_cartola_cabecera)
    {
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $archivo = $ProcesadorCartolasModel->leer_cabecera_cartola_banco($id_cartola_cabecera);

        if (!file_exists($archivo['ruta'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response->download($archivo['ruta'], null);
    }

     public function detalle_xlsx_banco_itau($id_cartola_cabecera){
        $data['contenido'] = 'Procesador_cartolas/detalle_cartola_banco_itau';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;       
       
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $obtener_datos_cartola_cabecera = $ProcesadorCartolasModel->leer_cabecera_cartola_banco_itau($id_cartola_cabecera);
        $data['obtener_datos_cartola_cabecera'] = $obtener_datos_cartola_cabecera;

        $obtener_movimientos_cartola = $ProcesadorCartolasModel->leer_movimientos_cartola_banco_itau($id_cartola_cabecera);
        $data['obtener_movimientos_cartola'] = $obtener_movimientos_cartola;

        return view('dashboard', $data);


    }

    public function listado_cartolas(){
        $data['contenido'] = 'Procesador_cartolas/listado_cartola';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus; 

        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $lista_bancos = $ProcesadorCartolasModel->lista_bancos();
        $data['lista_bancos'] = $lista_bancos;
        
        $obtener_listado_cartolas = $ProcesadorCartolasModel->obtener_listado_cartolas();
        $data['obtener_listado_cartolas'] = $obtener_listado_cartolas;
        return view('dashboard', $data);
    }

    private function convertirFechaMovimientoItau($fechaMovimiento,$fechaDesdeCartola)
    {
        if (empty($fechaMovimiento)) {
            return null;
        }

        $anio = date(
            'Y',
            strtotime(
                $this->convertirFechaItau($fechaDesdeCartola)
            )
        );

        $fechaObj = \DateTime::createFromFormat(
            'd/m/Y',
            $fechaMovimiento . '/' . $anio
        );

        return $fechaObj
            ? $fechaObj->format('Y-m-d')
            : null;
    }

    private function convertirFechaItau($fecha)
    {
        if (empty($fecha)) {
            return null;
        }

        $fechaObj = \DateTime::createFromFormat('d/m/Y', trim($fecha));

        return $fechaObj
            ? $fechaObj->format('Y-m-d')
            : null;
    }

    function convertirFecha($fecha)
    {
        $fecha = trim(strtolower($fecha));

        // 1. Ya viene en formato correcto YYYY-MM-DD
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return $fecha;
        }

        // 2. Formato 07/05/2026
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $fecha, $m)) {
            return "{$m[3]}-{$m[2]}-{$m[1]}";
        }

        // 3. Formato "31 de marzo de 2026"
        $meses = [
            'enero' => '01','febrero' => '02','marzo' => '03','abril' => '04',
            'mayo' => '05','junio' => '06','julio' => '07','agosto' => '08',
            'septiembre' => '09','setiembre' => '09','octubre' => '10',
            'noviembre' => '11','diciembre' => '12'
        ];

        preg_match('/(\d{1,2}) de ([a-z]+) de (\d{4})/', $fecha, $matches);

        if (!$matches) {
            return null;
        }

        $dia = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        $mes = $meses[$matches[2]] ?? null;
        $anio = $matches[3];

        if (!$mes) {
            return null;
        }

        return "$anio-$mes-$dia";
    }

    /*function convertirFecha($fecha)
    {
        $meses = [
            'enero' => '01',
            'febrero' => '02',
            'marzo' => '03',
            'abril' => '04',
            'mayo' => '05',
            'junio' => '06',
            'julio' => '07',
            'agosto' => '08',
            'septiembre' => '09',
            'setiembre' => '09',
            'octubre' => '10',
            'noviembre' => '11',
            'diciembre' => '12'
        ];

        $fecha = strtolower(trim($fecha));

        // ejemplo: 31 de marzo de 2026
        preg_match('/(\d{1,2}) de ([a-z]+) de (\d{4})/', $fecha, $matches);

        if (!$matches) {
            return null;
        }

        $dia = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        $mes = $meses[$matches[2]] ?? null;
        $anio = $matches[3];

        if (!$mes) {
            return null;
        }

        return "$anio-$mes-$dia";
    }*/

    private function ProcesarXlxs($rutaArchivo, $n_cuenta, $id_banco, $extension, $idconfiguracion){
        //////////BUSCAR INFORMACION DE LA CONFIGURACION //////////////////
        ////////// DEL BANCO Y LA EXTENCION CABECERA MOVIMIENTOS RESUMEN ///////////
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        //tipo row 
        $datos_cabecera = $ProcesadorCartolasModel->leer_configuracion_cabecera($idconfiguracion);
        if (!$datos_cabecera) {
            die('No existe configuración de cabecera');
        }
        $id_cabecera = $datos_cabecera['id'];
        //tipo row
        
        $datos_movimiento = $ProcesadorCartolasModel->leer_configuracion_movimiento($idconfiguracion);
        //tipo row
        if (!$datos_movimiento) {
            die('No existe configuración de movimientos');
        }       
    

        $metaCabecera = [
            'id' => $datos_cabecera['id'],
            'estado' => $datos_cabecera['estado'],
            'fecha_creacion' => $datos_cabecera['fecha_creacion'],
            'id_banco' => $datos_cabecera['id_banco'],
            'id_ncuenta' => $datos_cabecera['id_ncuenta'],
            'tipo_archivo' => $datos_cabecera['tipo_archivo']
        ];

        unset(
            $datos_cabecera['id'],
            $datos_cabecera['estado'],
            $datos_cabecera['fecha_creacion'],
            $datos_cabecera['id_banco'],
            $datos_cabecera['id_ncuenta'],
            $datos_cabecera['tipo_archivo']
        );

        $metaMovimiento = [
            'id' => $datos_movimiento['id'],
            'estado' => $datos_movimiento['estado'],
            'fecha_creacion' => $datos_movimiento['fecha_creacion'],
            'tipo_archivo' => $datos_movimiento['tipo_archivo'],
            'id_cabecera' => $datos_movimiento['id_cabecera']
        ];

         unset(
            $datos_movimiento['id'],
            $datos_movimiento['estado'],
            $datos_movimiento['fecha_creacion'],
            $datos_movimiento['tipo_archivo'],
            $datos_movimiento['id_cabecera']
        );
       
        $spreadsheet = IOFactory::load($rutaArchivo);
        $sheet = $spreadsheet->getActiveSheet();

        /*$cabeceraLeida = [];

        foreach ($datos_cabecera as $campo => $celda) {
            $cabeceraLeida[$campo] = $sheet->getCell($celda)->getValue();
        }*/
      /*  $cabeceraLeida = [];

        foreach ($datos_cabecera as $campo => $celda) {

            if (empty($celda)) {
                $cabeceraLeida[$campo] = null;
                continue;
            }

            $cabeceraLeida[$campo] = $sheet->getCell($celda)->getValue();
        }

        ///SE PASA LOS DATOS PARA QUE LOS PUEDA LIMPIAR ///

        $cabeceraLeida = $this->limpiar_cabecera_xlsx($cabeceraLeida);*/
       // var_dump($datos_cabecera);
       // exit;
       
        $cabeceraLeida = [];

        foreach ($datos_cabecera as $campo => $celda) {

            if (empty($celda)) {
                $cabeceraLeida[$campo] = null;
                continue;
            }

          /* $cell = $sheet->getCell($celda);

            if (in_array($campo, ['fecha_desde', 'fecha_hasta'])) {

                $valor = $cell->getValue();

                if (is_numeric($valor)) {
                    $valor = Date::excelToDateTimeObject($valor)
                                ->format('Y-m-d');
                }
            } else {
                $valor = $cell->getValue();
            }*/
            $cell = $sheet->getCell($celda);
            $valor = $cell->getValue();



            // Convertir RichText a string
            if ($valor instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                $valor = $valor->getPlainText();
            }

            $cabeceraLeida[$campo] = $valor;
        }

       
       
       
        // limpiar ya con datos normales
        $cabeceraLeida = $this->limpiar_cabecera_xlsx($cabeceraLeida);
      // var_dump($cabeceraLeida);
       // exit;

        if ($id_banco == '3') {

            $movimientosLeidos = $this->configuracion_personalizada(
                $datos_movimiento,
                $rutaArchivo
            );

            return [
                'num_cartola' => $cabeceraLeida['numero_cartola'],
                'cliente' => $cabeceraLeida['nombre_cliente'],
                'cuenta' => $cabeceraLeida['cuenta'],
                'saldo_inicial' => $cabeceraLeida['saldo_inicial'],
                'saldo_final' => $cabeceraLeida['saldo_final'],
                'fecha_desde' => $cabeceraLeida['fecha_desde'],
                'fecha_hasta' => $cabeceraLeida['fecha_hasta'],
                'movimientos' => $movimientosLeidos
            ];
        }

       // $datos_movimiento = $this->limpiar_configuracion_movimientos($datos_movimiento, $id_banco);
        $filaDesde = $datos_movimiento['desde'];
       // $filaHasta = $datos_movimiento['hasta'];

        $colFecha = $datos_movimiento['fecha'];
        $colDocumento = $datos_movimiento['documento'];
        $colDescripcion = $datos_movimiento['descripcion'];
        $colCargo = $datos_movimiento['cargos'];
        $colAbono = $datos_movimiento['abonos'];
        $colSaldo = $datos_movimiento['saldos_contables'];

        

        $movimientosLeidos = [];



      /*  for ($fila = $filaDesde; $fila <= $filaHasta; $fila++) {

            $movimiento = [
                'fecha' => $sheet->getCell($colFecha . $fila)->getValue(),
                'documento' => $sheet->getCell($colDocumento . $fila)->getValue(),
                'descripcion' => $sheet->getCell($colDescripcion . $fila)->getValue(),
                'cargos' => $sheet->getCell($colCargo . $fila)->getValue(),
                'abonos' => $sheet->getCell($colAbono . $fila)->getValue(),
                'saldos_contables' => $sheet->getCell($colSaldo . $fila)->getValue(),
            ];

            $movimientosLeidos[] = $movimiento;
        }*/
        $fila = $filaDesde;

        while (true) {

            $fecha = null;

            if (!empty($colFecha)) {

                $cell = $sheet->getCell($colFecha . $fila);
                $valor = $cell->getValue();

                if (is_numeric($valor)) {
                    $fecha = Date::excelToDateTimeObject($valor)->format('Y-m-d');
                } else {
                    $fecha = $valor;
                }
            }

            $movimiento = [
               /* 'fecha' => !empty($colFecha)
                    ? $sheet->getCell($colFecha . $fila)->getValue()
                    : null,*/
                
                'fecha' => $fecha,

                'documento' => !empty($colDocumento)
                    ? $sheet->getCell($colDocumento . $fila)->getValue()
                    : null,

                'descripcion' => !empty($colDescripcion)
                    ? $sheet->getCell($colDescripcion . $fila)->getValue()
                    : null,

                'cargos' => !empty($colCargo)
                    ? $sheet->getCell($colCargo . $fila)->getValue()
                    : null,

                'abonos' => !empty($colAbono)
                    ? $sheet->getCell($colAbono . $fila)->getValue()
                    : null,

                'saldos_contables' => !empty($colSaldo)
                    ? $sheet->getCell($colSaldo . $fila)->getValue()
                    : null,
            ];

            // 🔴 si fila completamente vacía → termina
            if (
                empty($movimiento['fecha']) &&
                empty($movimiento['documento']) &&
                empty($movimiento['descripcion']) &&
                empty($movimiento['cargos']) &&
                empty($movimiento['abonos']) &&
                empty($movimiento['saldos_contables'])
            ) {
                break;
            }

            // 🔴 si aparece "RESUMEN" en cualquier columna → termina
            $detenerPorResumen = false;

            foreach ($movimiento as $valor) {

                if (strpos(strtoupper(trim((string)$valor)), 'RESUMEN') !== false) {
                    $detenerPorResumen = true;
                    break;
                }
            }

            if ($detenerPorResumen) {
                break;
            }

            $movimientosLeidos[] = $movimiento;

            $fila++;
        }



       // var_dump($cabeceraLeida);
      //  exit;

        return [
            'num_cartola' => $cabeceraLeida['numero_cartola'],
            'cliente'       => $cabeceraLeida['nombre_cliente'],
            'cuenta'        => $cabeceraLeida['cuenta'],
            'saldo_inicial' => $cabeceraLeida['saldo_inicial'],
            'saldo_final'   => $cabeceraLeida['saldo_final'],
            'fecha_desde'   => $cabeceraLeida['fecha_desde'],
            'fecha_hasta'   => $cabeceraLeida['fecha_hasta'],
            'movimientos'   => $movimientosLeidos
        ];


    }

   
    public function configuracion_personalizada(array $datos_movimiento, $rutaArchivo){

            $spreadsheet = IOFactory::load($rutaArchivo);
            $sheet = $spreadsheet->getActiveSheet();
            $movimientosLeidos = [];

            $filaDesde = $datos_movimiento['desde'];          
            $colFecha = $datos_movimiento['fecha'];
            $colDocumento = $datos_movimiento['documento'];
            $colDescripcion = $datos_movimiento['descripcion'];
            $colCargo = $datos_movimiento['cargos'];
            $colAbono = $datos_movimiento['abonos'];
            $colSaldo = $datos_movimiento['saldos_contables'];
            
            $fila = $filaDesde;
 

            while (true) {

            $indicador = trim($sheet->getCell($colCargo . $fila)->getValue());

           // $monto = $sheet->getCell($colSaldo . $fila)->getValue();
           $rawMonto = $sheet->getCell($colSaldo . $fila)->getValue();

            // 1. limpiar espacios
            $rawMonto = trim((string)$rawMonto);

            // 2. manejar negativos con paréntesis (ej: (1000))
            $rawMonto = str_replace(['(', ')'], ['-', ''], $rawMonto);

            // 3. limpiar separadores de miles típicos
            $rawMonto = str_replace(['.', ','], ['', '.'], $rawMonto);

            // 4. convertir a float real
            $monto = (float) $rawMonto;

            $cargo = null;
            $abono = null;
            $saldoContable = $monto; // comportamiento normal

            if ($indicador === 'C') {
                $cargo = -$monto;
              

                //$cargo = -abs($monto);
              // $saldoContable = null;
            }

            if ($indicador === 'A') {
                $abono = $monto;
                //$saldoContable = null;
            }

            $movimiento = [
                'fecha' => !empty($colFecha)
                    ? $sheet->getCell($colFecha . $fila)->getValue()
                    : null,

                'documento' => !empty($colDocumento)
                    ? $sheet->getCell($colDocumento . $fila)->getValue()
                    : null,

                'descripcion' => !empty($colDescripcion)
                    ? $sheet->getCell($colDescripcion . $fila)->getValue()
                    : null,

                'cargos' => $cargo,

                'abonos' => $abono,

                'saldos_contables' => null,
            ];

               if (
                empty($movimiento['fecha']) &&
                empty($movimiento['documento']) &&
                empty($movimiento['descripcion']) &&
                empty($movimiento['cargos']) &&
                empty($movimiento['abonos']) &&
                empty($movimiento['saldos_contables'])
            ) {
                break;
            }

            // 🔴 si aparece "RESUMEN" en cualquier columna → termina
            $detenerPorResumen = false;

            foreach ($movimiento as $valor) {

                if (strpos(strtoupper(trim((string)$valor)), 'RESUMEN') !== false) {
                    $detenerPorResumen = true;
                    break;
                }
            }

            if ($detenerPorResumen) {
                break;
            }

            $movimientosLeidos[] = $movimiento;

            $fila++;
        }

        return $movimientosLeidos;

    }



    public function limpiar_cabecera_xlsx(array $cabecera)
    {
        //var_dump($cabecera);
       // exit;
        $limpio = [];

        foreach ($cabecera as $campo => $valor) {

            switch ($campo) {

                case 'numero_cartola':
                    $limpio[$campo] = $this->limpiarNumeroCartola($valor);
                break;

                

                case 'nombre_cliente':
                      $limpio[$campo] = $this->limpiarNombreCliente($valor);
                break;

                case 'cuenta':
                     $limpio[$campo] = $this->limpiarCuenta($valor);
                break;
                   
                // 1. sacar solo lo que parece cuenta (números y guiones)
             /*   preg_match('/([0-9\-]+)/', $valor, $match);

                $cuenta = $match[1] ?? '';

                // 2. quitar guiones y espacios
                $cuenta = str_replace(['-', ' '], '', $cuenta);

                $limpio[$campo] = $cuenta;*/

                break;
                    
                

                case 'saldo_inicial':
                case 'saldo_final':
                    $limpio[$campo] = $this->limpiar_saldo($valor);
                  //  $limpio[$campo] = (int) $valor;
                    break;

                case 'fecha_desde':
                case 'fecha_hasta':
                    // "Fecha desde: 07/05/2026"
                   // $limpio[$campo] = $this->limpiarFecha($valor);
                   $limpio[$campo] = $this->limpiarFecha((string)$valor);
                    break;

                

                default:
                    $limpio[$campo] = $valor;
                    break;
            }
        }
        //var_dump($limpio);
     // exit;
         return $limpio;
       // var_dump($limpio);
       // exit;
    }


    public function limpiarNumeroCartola($valor)
    {
        // sacar números y guiones
        preg_match('/([0-9\-]+)/', $valor, $match);

        $num_cartola = $match[1] ?? '';

        // quitar guiones y espacios
        $num_cartola = str_replace(['-', ' '], '', $num_cartola);

        return $num_cartola;
    }

   public function limpiarNombreCliente($valor)
    {
        return trim((string)$valor);
    }

    public function limpiarCuenta($valor)
    {
        $valor = trim((string)$valor);

        // dejar solo números
        preg_match_all('/\d+/', $valor, $match);

        return implode('', $match[0]);
    }

    public function limpiar_saldo($valor)
    {
        $valor = trim((string)$valor);

        // extraer solo número con separadores
        preg_match('/([0-9\.,]+)/', $valor, $match);

        $numero = $match[1] ?? '0';

        // normalizar formato europeo
        $numero = str_replace('.', '', $numero);
        $numero = str_replace(',', '.', $numero);

        // convertir a float y luego a int (quita decimales)
        return (int) floor((float)$numero);
    }
   /* public function limpiarFecha($valor)
    {
        $valor = trim((string)$valor);

        // dd/mm/yyyy dentro de texto
        if (preg_match('/(\d{2}\/\d{2}\/\d{4})/', $valor, $match)) {
            $fecha = \DateTime::createFromFormat('d/m/Y', $match[1]);

            return $fecha ? $fecha->format('Y-m-d') : null;
        }

        return null;
    }*/
    public function limpiarFecha($valor)
    {
        // Si es null o vacío
        if ($valor === null || $valor === '') {
            return null;
        }

        // Si es un objeto DateTime
        if ($valor instanceof \DateTime) {
            return $valor->format('Y-m-d');
        }

        // Si es un objeto de PhpSpreadsheet
        if (is_object($valor) && method_exists($valor, 'format')) {
            return $valor->format('Y-m-d');
        }

        // Convertir a string
        $valor = trim((string)$valor);

        // Si está vacío después de trim
        if ($valor === '') {
            return null;
        }

        // 1. Excel serial (si es numérico)
        if (is_numeric($valor) && class_exists('\PhpOffice\PhpSpreadsheet\Shared\Date')) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor)
                    ->format('Y-m-d');
            } catch (\Exception $e) {
                // Si falla, continuar con otros métodos
            }
        }

        // 2. Buscar fecha en formato dd/mm/yyyy o dd-mm-yyyy
        // Esto es más específico para tu caso
        if (preg_match('/(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})/', $valor, $matches)) {
            $dia = (int)$matches[1];
            $mes = (int)$matches[2];
            $anio = (int)$matches[3];
            
            // Verificar formato día/mes/año (español)
            if (checkdate($mes, $dia, $anio)) {
                return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
            }
            
            // Verificar formato mes/día/año (americano)
            if (checkdate($dia, $mes, $anio)) {
                return sprintf('%04d-%02d-%02d', $anio, $dia, $mes);
            }
        }

        // 3. Buscar fecha en formato YYYY-MM-DD
        if (preg_match('/(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})/', $valor, $matches)) {
            $anio = (int)$matches[1];
            $mes = (int)$matches[2];
            $dia = (int)$matches[3];
            
            if (checkdate($mes, $dia, $anio)) {
                return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
            }
        }

        // 4. Intentar con DateTime (fallback)
        try {
            $dt = new \DateTime($valor);
            if ($dt) {
                return $dt->format('Y-m-d');
            }
        } catch (\Exception $e) {
            // Si falla, retornar null
        }

        // 5. Si nada funciona, devolver null
        return null;
    }
    
   

  

    public function get_menu_by_perfil(){

            $menuModel = new MenuModel();

            $menus = $menuModel->obtenerMenusPadres(
                session('perfil_id')
            );

            foreach($menus as $key => $menu){

                $menus[$key]['hijos'] = $menuModel->obtenerMenusHijos(
                    $menu['id']
                );
            }
            
            return $menus;
            
    }

}