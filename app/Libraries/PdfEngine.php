<?php

namespace App\Libraries;

class PdfEngine
{
    private string $poppler;

    public function __construct()
    {
        // Ruta de desarrollo (Windows)
        $this->poppler = 'C:\\poppler-23.05.0\\Library\\bin\\';
    }

    /**
     * Extrae el texto del PDF respetando el layout.
     */
    public function obtenerTexto(string $archivo): string
    {
        $exe = $this->poppler . 'pdftotext.exe';

        $cmd = "\"{$exe}\" -layout \"{$archivo}\" -";

        return shell_exec($cmd) ?? '';
    }

    /**
     * Genera un HTML con coordenadas (bbox).
     */
    public function obtenerCoordenadas(string $archivo, string $salida): bool
    {
        $exe = $this->poppler . 'pdftotext.exe';

        $cmd = "\"{$exe}\" -bbox-layout \"{$archivo}\" \"{$salida}\"";

        shell_exec($cmd);

        return file_exists($salida);
    }

    /**
     * Obtiene información del PDF.
     */
    public function obtenerInfo(string $archivo): string
    {
        $exe = $this->poppler . 'pdfinfo.exe';

        $cmd = "\"{$exe}\" \"{$archivo}\"";

        return shell_exec($cmd) ?? '';
    }

     /**
     * 🔥 NUEVO: PDF → PNG (para OCR o análisis visual)
     */
    public function aImagenes(string $archivo, string $outputDir): string
    {
        $exe = $this->poppler . 'pdftoppm.exe';

        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0777, true);
        }

        // nombre base de salida
        $outputFile = rtrim($outputDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'pagina';

        $cmd = "\"{$exe}\" -png -r 300 \"{$archivo}\" \"{$outputFile}\"";

        shell_exec($cmd);

        return $outputDir;
    }
}