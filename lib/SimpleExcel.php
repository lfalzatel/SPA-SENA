<?php
/**
 * SimpleExcel - Generador simple de archivos Excel
 * Genera archivos .xls (Excel 2003) usando formato XML
 * Compatible con Excel, Google Sheets, LibreOffice
 */

class SimpleExcel {
    private $data = [];
    private $headers = [];
    private $title = 'Reporte';
    private $styles = [];
    
    /**
     * Establecer encabezados de columnas
     */
    public function setHeaders($headers) {
        $this->headers = $headers;
    }
    
    /**
     * Agregar fila de datos
     */
    public function addRow($row) {
        $this->data[] = $row;
    }
    
    /**
     * Establecer título de la hoja
     */
    public function setTitle($title) {
        $this->title = $title;
    }
    
    /**
     * Generar y descargar archivo Excel
     */
    public function download($filename = 'reporte.xls') {
        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");
        
        echo $this->generate();
    }
    
    /**
     * Generar contenido Excel en formato XML
     */
    private function generate() {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";
        
        // Estilos
        $xml .= $this->generateStyles();
        
        // Hoja de trabajo
        $xml .= '<Worksheet ss:Name="' . $this->xmlEncode($this->title) . '">' . "\n";
        $xml .= '<Table>' . "\n";
        
        // Columnas
        $colCount = count($this->headers);
        for ($i = 0; $i < $colCount; $i++) {
            $xml .= '<Column ss:AutoFitWidth="1"/>' . "\n";
        }
        
        // Encabezados
        if (!empty($this->headers)) {
            $xml .= '<Row ss:StyleID="HeaderStyle">' . "\n";
            foreach ($this->headers as $header) {
                $xml .= '<Cell><Data ss:Type="String">' . $this->xmlEncode($header) . '</Data></Cell>' . "\n";
            }
            $xml .= '</Row>' . "\n";
        }
        
        // Datos
        foreach ($this->data as $row) {
            $xml .= '<Row>' . "\n";
            foreach ($row as $cell) {
                $type = is_numeric($cell) ? 'Number' : 'String';
                $xml .= '<Cell><Data ss:Type="' . $type . '">' . $this->xmlEncode($cell) . '</Data></Cell>' . "\n";
            }
            $xml .= '</Row>' . "\n";
        }
        
        $xml .= '</Table>' . "\n";
        $xml .= '</Worksheet>' . "\n";
        $xml .= '</Workbook>';
        
        return $xml;
    }
    
    /**
     * Generar estilos CSS para Excel
     */
    private function generateStyles() {
        $styles = '<Styles>' . "\n";
        
        // Estilo para encabezados
        $styles .= '<Style ss:ID="HeaderStyle">' . "\n";
        $styles .= '<Font ss:Bold="1" ss:Size="11" ss:Color="#FFFFFF"/>' . "\n";
        $styles .= '<Interior ss:Color="#4CAF50" ss:Pattern="Solid"/>' . "\n";
        $styles .= '<Alignment ss:Horizontal="Center" ss:Vertical="Center"/>' . "\n";
        $styles .= '<Borders>' . "\n";
        $styles .= '<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>' . "\n";
        $styles .= '<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>' . "\n";
        $styles .= '<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>' . "\n";
        $styles .= '<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>' . "\n";
        $styles .= '</Borders>' . "\n";
        $styles .= '</Style>' . "\n";
        
        $styles .= '</Styles>' . "\n";
        
        return $styles;
    }
    
    /**
     * Codificar caracteres especiales para XML
     */
    private function xmlEncode($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Limpiar datos antes de agregar
     */
    public function clearData() {
        $this->data = [];
        $this->headers = [];
    }
}
