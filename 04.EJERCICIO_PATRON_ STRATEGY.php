<?php

interface EstrategiaSalidaInterface
{
    public function mostrarMensaje($mensaje, $datos = []);
}

class SalidaConsola implements EstrategiaSalidaInterface
{
    public function mostrarMensaje($mensaje, $datos = [])
    {
        $output = "\n=== SALIDA POR CONSOLA ===\n";
        $output .= "Mensaje: {$mensaje}\n";

        if (!empty($datos)) {
            $output .= "Datos adicionales:\n";
            foreach ($datos as $clave => $valor) {
                $output .= "  - {$clave}: {$valor}\n";
            }
        }

        $output .= "Timestamp: " . date('Y-m-d H:i:s') . "\n";
        $output .= "==========================\n";

        return $output;
    }
}

class SalidaJSON implements EstrategiaSalidaInterface
{
    public function mostrarMensaje($mensaje, $datos = [])
    {
        $jsonData = [
            'tipo_salida' => 'JSON',
            'mensaje' => $mensaje,
            'datos' => $datos,
            'timestamp' => date('Y-m-d H:i:s'),
            'formato' => 'application/json'
        ];

        return "\n=== SALIDA JSON ===\n" .
            json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) .
            "\n==================\n";
    }
}


class SalidaTXT implements EstrategiaSalidaInterface
{
    private $nombreArchivo;

    public function __construct($nombreArchivo = 'salida.txt')
    {
        $this->nombreArchivo = $nombreArchivo;
    }

    public function mostrarMensaje($mensaje, $datos = [])
    {
        $contenido = "=== REGISTRO DE MENSAJE ===\n";
        $contenido .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
        $contenido .= "Mensaje: {$mensaje}\n";

        if (!empty($datos)) {
            $contenido .= "\nDatos adicionales:\n";
            foreach ($datos as $clave => $valor) {
                $contenido .= "  {$clave}: {$valor}\n";
            }
        }

        $contenido .= "============================\n\n";

        $output = "\n=== SALIDA A ARCHIVO TXT ===\n";
        $output .= "Archivo: {$this->nombreArchivo}\n";
        $output .= "Contenido que se escribiría:\n";
        $output .= "----------------------------\n";
        $output .= $contenido;
        $output .= "----------------------------\n";
        $output .= "Estado: ✓ Archivo guardado exitosamente\n";
        $output .= "===========================\n";

        return $output;
    }
}

class GestorMensajes
{
    private $estrategiaSalida;

    public function __construct(EstrategiaSalidaInterface $estrategia)
    {
        $this->estrategiaSalida = $estrategia;
    }

    public function cambiarEstrategia(EstrategiaSalidaInterface $nuevaEstrategia)
    {
        $this->estrategiaSalida = $nuevaEstrategia;
    }

    public function procesarMensaje($mensaje, $datos = [])
    {
        return $this->estrategiaSalida->mostrarMensaje($mensaje, $datos);
    }

    public function getEstrategiaActual()
    {
        return get_class($this->estrategiaSalida);
    }
}


echo "=== EJERCICIO 4: PATRÓN STRATEGY ===\n";
echo "Sistema de mensajes con diferentes tipos de salida\n";


$mensaje = "Sistema iniciado correctamente";
$datosEjemplo = [
    'usuario' => 'admin',
    'sistema' => 'PHP Application',
    'version' => '1.0.0',
    'memoria_usada' => '64MB'
];


$estrategiaConsola = new SalidaConsola();
$estrategiaJSON = new SalidaJSON();
$estrategiaTXT = new SalidaTXT('log_sistema.txt');


$gestorMensajes = new GestorMensajes($estrategiaConsola);

echo "\n DEMOSTRACION DE CAMBIO DE ESTRATEGIAS:\n";


echo "\n1. Usando estrategia: " . $gestorMensajes->getEstrategiaActual();
echo $gestorMensajes->procesarMensaje($mensaje, $datosEjemplo);


$gestorMensajes->cambiarEstrategia($estrategiaJSON);
echo "\n2. Usando estrategia: " . $gestorMensajes->getEstrategiaActual();
echo $gestorMensajes->procesarMensaje($mensaje, $datosEjemplo);


$gestorMensajes->cambiarEstrategia($estrategiaTXT);
echo "\n3. Usando estrategia: " . $gestorMensajes->getEstrategiaActual();
echo $gestorMensajes->procesarMensaje($mensaje, $datosEjemplo);


echo "\n PROCESANDO DIFERENTES TIPOS DE MENSAJES:\n";

$mensajes = [
    ['mensaje' => 'Error de conexión a base de datos', 'datos' => ['codigo' => 500, 'db' => 'mysql']],
    ['mensaje' => 'Usuario logueado exitosamente', 'datos' => ['usuario' => 'juan.perez', 'ip' => '192.168.1.100']],
    ['mensaje' => 'Backup completado', 'datos' => ['archivos' => 1250, 'tamaño' => '2.5GB']]
];

foreach ($mensajes as $index => $info) {
    $estrategias = [$estrategiaConsola, $estrategiaJSON, $estrategiaTXT];
    $estrategia = $estrategias[$index % 3];

    $gestorMensajes->cambiarEstrategia($estrategia);
    echo "\nMensaje " . ($index + 1) . " con " . get_class($estrategia) . ":";
    echo $gestorMensajes->procesarMensaje($info['mensaje'], $info['datos']);
}
