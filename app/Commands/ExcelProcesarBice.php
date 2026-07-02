<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ExcelProcesarBice extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'excel:procesarBice';
    protected $description = 'Procesa cartola bancaria BICE';

    public function run(array $params)
    {
        $archivo = FCPATH . 'assets/bancos/bice/xlsx/Bice_CartolaHistorica_Abril2026.xlsx';

        if (!file_exists($archivo)) {

            CLI::error('❌ Archivo no encontrado');
            return;
        }

        try {

            // =========================================
            // CARGAR EXCEL
            // =========================================

            $spreadsheet = IOFactory::load($archivo);

            $hoja = $spreadsheet->getActiveSheet();

            $ultimaFila = $hoja->getHighestRow();

            // =========================================
            // VARIABLES
            // =========================================

            $cliente       = '';
            $numeroCuenta  = '';
            $saldoInicial  = 0;
            $saldoFinal    = 0;
            $fechaDesde    = '';
            $fechaHasta    = '';

            $movimientos = [];

            $leyendoMovimientos = false;

            // =========================================
            // RECORRER FILAS
            // =========================================

            for ($fila = 1; $fila <= $ultimaFila; $fila++) {

                // =========================================
                // COLUMNAS TEXTO
                // =========================================

                $A = trim((string)$hoja->getCell('A' . $fila)->getFormattedValue());

                $B = trim((string)$hoja->getCell('B' . $fila)->getFormattedValue());

                $C = trim((string)$hoja->getCell('C' . $fila)->getFormattedValue());

                // =========================================
                // COLUMNAS NUMÉRICAS
                // =========================================

                $D = $hoja->getCell('D' . $fila)->getCalculatedValue();

                $E = $hoja->getCell('E' . $fila)->getCalculatedValue();

                $F = $hoja->getCell('F' . $fila)->getCalculatedValue();

                // =========================================
                // LIMPIAR TEXTO
                // =========================================

                $DTexto = trim((string)$D);
                $ETexto = trim((string)$E);
                $FTexto = trim((string)$F);

                // =========================================
                // SALTAR FILAS VACÍAS
                // =========================================

                if (
                    empty($A) &&
                    empty($B) &&
                    empty($C) &&
                    empty($DTexto) &&
                    empty($ETexto) &&
                    empty($FTexto)
                ) {
                    continue;
                }

                // =========================================
                // DETECTAR CLIENTE Y CUENTA
                // =========================================

                if (
                    empty($cliente) &&
                    !empty($A) &&
                    is_numeric($FTexto)
                ) {

                    $cliente = $A;

                    $numeroCuenta = $FTexto;
                }

                // =========================================
                // DETECTAR SALDOS
                // =========================================

                if (
                    is_numeric(str_replace('.', '', $A)) &&
                    is_numeric(str_replace('.', '', $C))
                ) {

                    $saldoInicial = (float)str_replace('.', '', $A);

                    $saldoFinal = (float)str_replace('.', '', $C);

                    $fechaDesde = $ETexto;

                    $fechaHasta = $FTexto;
                }

                // =========================================
                // DETECTAR INICIO MOVIMIENTOS
                // =========================================

                if (
                    $A === 'Fecha' &&
                    $B === 'Documento'
                ) {

                    $leyendoMovimientos = true;

                    continue;
                }

                // =========================================
                // DETECTAR FIN MOVIMIENTOS
                // =========================================

                if (
                    str_contains($B, 'Resumen')
                ) {

                    $leyendoMovimientos = false;
                }

                // =========================================
                // LEER MOVIMIENTOS
                // =========================================

                if ($leyendoMovimientos) {

                    // Saltar encabezado
                    if ($A === 'Fecha') {
                        continue;
                    }

                    // Saltar filas basura
                    if (
                        empty($A) &&
                        empty($C)
                    ) {
                        continue;
                    }

                    // =========================================
                    // CONVERTIR FECHA EXCEL
                    // =========================================

                    if (is_numeric($A)) {

                        try {

                            $A = Date::excelToDateTimeObject($A)
                                ->format('Y-m-d');

                        } catch (\Exception $e) {
                        }
                    }

                    // =========================================
                    // GUARDAR MOVIMIENTO
                    // =========================================

                    $movimientos[] = [

                        'fecha' => $A,

                        'documento' => $B,

                        'descripcion' => $C,

                        'cargo' => (float)$D,

                        'abono' => (float)$E,

                        'saldo' => (float)$F,
                    ];
                }
            }

            // =========================================
            // MOSTRAR RESULTADO
            // =========================================

            CLI::write('');
            CLI::write('========================================', 'yellow');
            CLI::write('CARTOLA BICE PROCESADA', 'green');
            CLI::write('========================================', 'yellow');

            CLI::write('');

            CLI::write('CLIENTE', 'cyan');
            CLI::write($cliente);

            CLI::write('');

            CLI::write('CUENTA', 'cyan');
            CLI::write($numeroCuenta);

            CLI::write('');

            CLI::write('SALDO INICIAL', 'cyan');

            CLI::write(
                number_format($saldoInicial, 0, ',', '.')
            );

            CLI::write('');

            CLI::write('SALDO FINAL', 'cyan');

            CLI::write(
                number_format($saldoFinal, 0, ',', '.')
            );

            CLI::write('');

            CLI::write('PERIODO', 'cyan');

            CLI::write(
                $fechaDesde . ' -> ' . $fechaHasta
            );

            CLI::write('');

            CLI::write('========================================', 'yellow');
            CLI::write('MOVIMIENTOS', 'green');
            CLI::write('========================================', 'yellow');

            foreach ($movimientos as $mov) {

                CLI::write('');

                CLI::write(
                    'Fecha: ' . $mov['fecha'],
                    'cyan'
                );

                CLI::write(
                    'Documento: ' . $mov['documento']
                );

                CLI::write(
                    'Descripción: ' . $mov['descripcion']
                );

                CLI::write(
                    'Cargo: ' .
                    number_format(
                        $mov['cargo'],
                        0,
                        ',',
                        '.'
                    )
                );

                CLI::write(
                    'Abono: ' .
                    number_format(
                        $mov['abono'],
                        0,
                        ',',
                        '.'
                    )
                );

                CLI::write(
                    'Saldo: ' .
                    number_format(
                        $mov['saldo'],
                        0,
                        ',',
                        '.'
                    )
                );
            }

            CLI::write('');

            CLI::write('========================================', 'yellow');

            CLI::write(
                'TOTAL MOVIMIENTOS: ' .
                count($movimientos),
                'green'
            );

            CLI::write('========================================', 'yellow');

            CLI::write('');

        } catch (\Exception $e) {

            CLI::error('');

            CLI::error('❌ ERROR AL PROCESAR EXCEL');

            CLI::error($e->getMessage());

            CLI::error('');
        }
    }
}