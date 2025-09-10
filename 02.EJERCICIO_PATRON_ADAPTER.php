<?php

interface Windows10Interface
{
    public function abrirArchivoWindows10($archivo);
}

class ArchivoWindows7
{
    private $nombre;
    private $tipo;

    public function __construct($nombre, $tipo)
    {
        $this->nombre = $nombre;
        $this->tipo = $tipo;
    }

    public function abrirArchivoLegacy()
    {
        return "Abriendo archivo {$this->nombre}.{$this->tipo} con formato Windows 7";
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getTipo()
    {
        return $this->tipo;
    }
}

class AdapterWindows7AWindows10 implements Windows10Interface
{
    private $archivoWindows7;

    public function __construct(ArchivoWindows7 $archivoWindows7)
    {
        $this->archivoWindows7 = $archivoWindows7;
    }

    public function abrirArchivoWindows10($archivo)
    {
        $contenidoLegacy = $this->archivoWindows7->abrirArchivoLegacy();
        $nombre = $this->archivoWindows7->getNombre();
        $tipo = $this->archivoWindows7->getTipo();

        return "ADAPTADOR: Convirtiendo archivo legacy...\n" .
            "Original: {$contenidoLegacy}\n" .
            "Resultado: Archivo {$nombre}.{$tipo} ahora compatible con Windows 10\n" .
            "Estado: ✓ Archivo abierto exitosamente en Windows 10";
    }
}

class Windows10
{

    public function procesarArchivo(Windows10Interface $archivo, $nombreArchivo)
    {
        echo "Windows 10 intentando abrir: {$nombreArchivo}\n";
        echo $archivo->abrirArchivoWindows10($nombreArchivo) . "\n\n";
    }
}


echo "=== EJERCICIO 2: PATRÓN ADAPTER ===\n";
echo "Compatibilidad entre archivos de Windows 7 y Windows 10\n\n";


$windows10 = new Windows10();

$archivoWord = new ArchivoWindows7("documento", "doc");
$archivoExcel = new ArchivoWindows7("hoja_calculo", "xls");
$archivoPowerPoint = new ArchivoWindows7("presentacion", "ppt");


$adapterWord = new AdapterWindows7AWindows10($archivoWord);
$adapterExcel = new AdapterWindows7AWindows10($archivoExcel);
$adapterPowerPoint = new AdapterWindows7AWindows10($archivoPowerPoint);

echo "Abriendo archivos de Windows 7 en Windows 10:\n\n";

$windows10->procesarArchivo($adapterWord, "documento.doc");
$windows10->procesarArchivo($adapterExcel, "hoja_calculo.xls");
$windows10->procesarArchivo($adapterPowerPoint, "presentacion.ppt");
