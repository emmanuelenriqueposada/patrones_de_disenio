<?php


interface PersonajeInterface {
    public function atacar();
    public function getVelocidad();
    public function getNombre();
}

class Esqueleto implements PersonajeInterface {
    private $nombre = "Esqueleto";
    private $velocidad = 8;
    
    public function atacar() {
        return "{$this->nombre} ataca con sus huesos afilados! Daño: 15";
    }
    
    public function getVelocidad() {
        return $this->velocidad;
    }
    
    public function getNombre() {
        return $this->nombre;
    }
}

class Zombi implements PersonajeInterface {
    private $nombre = "Zombi";
    private $velocidad = 3;
    
    public function atacar() {
        return "{$this->nombre} ataca mordiendo! Daño: 25";
    }
    
    public function getVelocidad() {
        return $this->velocidad;
    }
    
    public function getNombre() {
        return $this->nombre;
    }
}

class PersonajeFactory {
    
    public static function crearPersonaje($nivel) {
        switch(strtolower($nivel)) {
            case 'facil':
                return new Esqueleto();
            case 'dificil':
                return new Zombi();
            default:
                throw new InvalidArgumentException("Nivel no válido: {$nivel}");
        }
    }
}

echo "=== EJERCICIO 1: PATRÓN FACTORY ===\n";
echo "Creación de personajes según el nivel del juego\n\n";

try {
    $personajeFacil = PersonajeFactory::crearPersonaje('facil');
    echo "NIVEL FÁCIL:\n";
    echo "Personaje: " . $personajeFacil->getNombre() . "\n";
    echo "Velocidad: " . $personajeFacil->getVelocidad() . "\n";
    echo "Ataque: " . $personajeFacil->atacar() . "\n\n";
    
    // Crear personaje para nivel difícil
    $personajeDificil = PersonajeFactory::crearPersonaje('dificil');
    echo "NIVEL DIFÍCIL:\n";
    echo "Personaje: " . $personajeDificil->getNombre() . "\n";
    echo "Velocidad: " . $personajeDificil->getVelocidad() . "\n";
    echo "Ataque: " . $personajeDificil->atacar() . "\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>