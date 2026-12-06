<?php
/**
 * XlsxWriter
 * Crea archivos .xlsx reales sin librerías externas (usa ZipArchive, que ya
 * viene activo en WampServer). Soporta varias hojas, anchos de columna y
 * unos pocos estilos.
 *
 * Cada celda puede ser un valor suelto (texto o número) o un arreglo
 * ['v' => valor, 's' => estilo] con uno de los estilos de esta clase.
 */
class XlsxWriter
{
    public const ESTILO_NORMAL     = 0;
    public const ESTILO_TITULO     = 1;
    public const ESTILO_ENCABEZADO = 2;
    public const ESTILO_PORCENTAJE = 3;
    public const ESTILO_DECIMAL    = 4;
    public const ESTILO_ETIQUETA   = 5;

    private const CABECERA = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
    private const NS       = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    /** @var array<int, array{nombre:string, filas:array, anchos:array}> */
    private array $hojas = [];

    /** Agrega una hoja. $filas es un arreglo de filas; cada fila, un arreglo de celdas */
    public function agregarHoja(string $nombre, array $filas, array $anchos = []): void
    {
        // Excel no permite estos caracteres ni más de 31 letras en el nombre de la hoja
        $nombre = preg_replace('/[\[\]\:\*\?\/\\\\]/u', ' ', $nombre);
        $nombre = mb_substr(trim($nombre), 0, 31, 'UTF-8');

        $this->hojas[] = ['nombre' => $nombre, 'filas' => $filas, 'anchos' => $anchos];
    }

    /** Arma el archivo y lo manda al navegador para descargarlo */
    public function descargar(string $nombreArchivo): void
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException(
                'Falta la extensión zip de PHP. En WampServer: PHP > Extensiones PHP > php_zip.'
            );
        }
        if (empty($this->hojas)) {
            throw new LogicException('El libro de Excel no tiene hojas.');
        }

        $temporal = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip      = new ZipArchive();

        if ($zip->open($temporal, ZipArchive::OVERWRITE | ZipArchive::CREATE) !== true) {
            throw new RuntimeException('No se pudo crear el archivo temporal del reporte.');
        }

        $zip->addFromString('[Content_Types].xml', $this->xmlTipos());
        $zip->addFromString('_rels/.rels', $this->xmlRelacionesRaiz());
        $zip->addFromString('xl/workbook.xml', $this->xmlLibro());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->xmlRelacionesLibro());
        $zip->addFromString('xl/styles.xml', $this->xmlEstilos());

        foreach ($this->hojas as $i => $hoja) {
            $zip->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', $this->xmlHoja($hoja));
        }
        $zip->close();

        // Limpia cualquier salida previa para que el archivo no se dañe
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Content-Length: ' . filesize($temporal));
        header('Cache-Control: max-age=0');

        readfile($temporal);
        unlink($temporal);
    }

    /* ===================== PARTES DEL ARCHIVO ===================== */

    private function xmlTipos(): string
    {
        $x  = self::CABECERA . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
        $x .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
        $x .= '<Default Extension="xml" ContentType="application/xml"/>';
        $x .= '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
        $x .= '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        foreach ($this->hojas as $i => $_) {
            $x .= '<Override PartName="/xl/worksheets/sheet' . ($i + 1) . '.xml" '
                . 'ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return $x . '</Types>';
    }

    private function xmlRelacionesRaiz(): string
    {
        return self::CABECERA
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function xmlLibro(): string
    {
        $x  = self::CABECERA . '<workbook xmlns="' . self::NS . '" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>';
        foreach ($this->hojas as $i => $hoja) {
            $x .= '<sheet name="' . $this->xml($hoja['nombre']) . '" sheetId="' . ($i + 1) . '" r:id="rId' . ($i + 1) . '"/>';
        }
        return $x . '</sheets></workbook>';
    }

    private function xmlRelacionesLibro(): string
    {
        $x = self::CABECERA . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        foreach ($this->hojas as $i => $_) {
            $x .= '<Relationship Id="rId' . ($i + 1) . '" '
                . 'Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" '
                . 'Target="worksheets/sheet' . ($i + 1) . '.xml"/>';
        }
        $x .= '<Relationship Id="rId' . (count($this->hojas) + 1) . '" '
            . 'Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        return $x . '</Relationships>';
    }

    private function xmlEstilos(): string
    {
        $x  = self::CABECERA . '<styleSheet xmlns="' . self::NS . '">';
        $x .= '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="0.0"/>'
            . '<numFmt numFmtId="165" formatCode="0&quot;%&quot;"/>'
            . '</numFmts>';
        $x .= '<fonts count="4">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>';
        $x .= '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F4E78"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>';
        $x .= '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>';
        $x .= '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>';
        $x .= '<cellXfs count="6">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1">'
            .   '<alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '</cellXfs>';
        $x .= '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>';
        return $x . '</styleSheet>';
    }

    private function xmlHoja(array $hoja): string
    {
        $x = self::CABECERA . '<worksheet xmlns="' . self::NS . '">';

        if (!empty($hoja['anchos'])) {
            $x .= '<cols>';
            foreach (array_values($hoja['anchos']) as $i => $ancho) {
                $n  = $i + 1;
                $x .= '<col min="' . $n . '" max="' . $n . '" width="' . (float) $ancho . '" customWidth="1"/>';
            }
            $x .= '</cols>';
        }

        $x .= '<sheetData>';
        foreach (array_values($hoja['filas']) as $f => $fila) {
            $numFila = $f + 1;
            $x .= '<row r="' . $numFila . '">';

            foreach (array_values($fila) as $c => $celda) {
                $valor  = $celda;
                $estilo = self::ESTILO_NORMAL;

                if (is_array($celda)) {
                    $valor  = $celda['v'] ?? null;
                    $estilo = (int) ($celda['s'] ?? self::ESTILO_NORMAL);
                }
                if ($valor === null || $valor === '') {
                    continue;   // celda vacía: no se escribe
                }

                $ref = $this->letraColumna($c) . $numFila;
                $s   = $estilo > 0 ? ' s="' . $estilo . '"' : '';

                if (is_int($valor) || is_float($valor)) {
                    $numero = rtrim(rtrim(sprintf('%.4F', $valor), '0'), '.');
                    $x .= '<c r="' . $ref . '"' . $s . '><v>' . $numero . '</v></c>';
                } else {
                    $x .= '<c r="' . $ref . '" t="inlineStr"' . $s . '><is><t xml:space="preserve">'
                        . $this->xml((string) $valor) . '</t></is></c>';
                }
            }
            $x .= '</row>';
        }
        return $x . '</sheetData></worksheet>';
    }

    /* ===================== AYUDAS ===================== */

    /** 0 -> A, 25 -> Z, 26 -> AA */
    private function letraColumna(int $indice): string
    {
        $letras = '';
        for ($n = $indice + 1; $n > 0; $n = intdiv($n - 1, 26)) {
            $letras = chr(65 + ($n - 1) % 26) . $letras;
        }
        return $letras;
    }

    /** Escapa texto para XML y quita caracteres de control que Excel no acepta */
    private function xml(string $texto): string
    {
        $texto = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $texto) ?? '';
        return htmlspecialchars($texto, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}