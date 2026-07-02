<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelProcesarConsorcio extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'excel:procesarConsorcio';
    protected $description = 'Procesa cartola Consorcio (estructura real)';

    public function run(array $params)
    {
        $archivo = ROOTPATH . 'public/assets/bancos/consorcio/xlsx/Consorcio_Cartola_historica_CLP_4210010221_Abril20260504.xls';

        if (!file_exists($archivo)) {
            CLI::error('❌ Archivo no encontrado');
            CLI::write($archivo);
            return;
        }

        try {

            // =========================================
            // CARGAR EXCEL (AUTO XLS / XLSX)
            // =========================================

            $type = IOFactory::identify($archivo);
            $reader = IOFactory::createReader($type);
            $spreadsheet = $reader->load($archivo);

            $sheet = $spreadsheet->getActiveSheet();
            $lastRow = $sheet->getHighestRow();

            // =========================================
            // VARIABLES
            // =========================================

            $cliente = '';
            $cuenta  = '';
            $movimientos = [];

            $leyendo = false;
            $map = [];

            // =========================================
            // LOOP
            // =========================================

            for ($i = 1; $i <= $lastRow; $i++) {

                $row = $sheet->rangeToArray(
                    'A'.$i.':K'.$i,
                    null,
                    true,
                    true,
                    true
                )[0];

                $row = array_values(array_filter($row, fn($v) => $v !== null && $v !== ''));

                if (empty($row)) continue;

                $textRow = implode(' ', $row);

                // =========================================
                // CLIENTE
                // =========================================

                if (empty($cliente) && str_contains($textRow, 'Cliente:')) {
                    $cliente = $this->extraerValor($textRow);
                }

                // =========================================
                // CUENTA
                // =========================================

                if (empty($cuenta) && str_contains($textRow, 'N° de Cuenta')) {
                    $cuenta = $this->extraerNumero($textRow);
                }

                // =========================================
                // INICIO TABLA
                // =========================================

                if (str_contains($textRow, 'Detalle Movimientos')) {
                    $leyendo = false;
                    continue;
                }

                // =========================================
                // HEADER REAL
                // =========================================

                if (
                    in_array('Num.', $row) ||
                    str_contains($textRow, 'Fecha Contable')
                ) {
                    $map = array_flip($row);
                    $leyendo = true;
                    continue;
                }

                // =========================================
                // MOVIMIENTOS
                // =========================================

                if ($leyendo && !empty($map)) {

                    $fecha = $row[$map['Fecha Contable']] ?? '';
                    $desc  = $row[$map['Descripción']] ?? '';
                    $cargo = $row[$map['Cargos']] ?? 0;
                    $abono = $row[$map['Abonos']] ?? 0;
                    $saldo = $row[$map['Saldo']] ?? 0;

                    if (empty($fecha) && empty($desc)) continue;

                    $movimientos[] = [
                        'fecha' => $fecha,
                        'descripcion' => $desc,
                        'cargo' => (float)$cargo,
                        'abono' => (float)$abono,
                        'saldo' => (float)$saldo,
                    ];
                }
            }

            // =========================================
            // OUTPUT
            // =========================================

            CLI::write('');
            CLI::write('========================================', 'yellow');
            CLI::write('CARTOLA CONSORCIO (PRO - REAL STRUCT)', 'green');
            CLI::write('========================================', 'yellow');

            CLI::write('');
            CLI::write("CLIENTE: $cliente");
            CLI::write("CUENTA: $cuenta");

            CLI::write('');
            CLI::write("MOVIMIENTOS: " . count($movimientos));

            CLI::write('');
            CLI::write('========================================', 'yellow');

            foreach ($movimientos as $m) {

                CLI::write('');
                CLI::write("Fecha: " . $m['fecha']);
                CLI::write("Desc: " . $m['descripcion']);
                CLI::write("Cargo: " . number_format($m['cargo'], 0, ',', '.'));
                CLI::write("Abono: " . number_format($m['abono'], 0, ',', '.'));
                CLI::write("Saldo: " . number_format($m['saldo'], 0, ',', '.'));
            }

            CLI::write('');
            CLI::write('========================================', 'yellow');

        } catch (\Exception $e) {

            CLI::error('❌ ERROR');
            CLI::error($e->getMessage());
        }
    }

    // =========================================
    // HELPERS
    // =========================================

    private function extraerValor($text)
    {
        $parts = explode(':', $text);
        return trim($parts[1] ?? '');
    }

    private function extraerNumero($text)
    {
        preg_match('/\d+/', $text, $m);
        return $m[0] ?? '';
    }
}