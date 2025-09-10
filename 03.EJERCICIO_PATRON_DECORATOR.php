<?php

interface PersonajeJuegoInterface {
    public function getDescripcion();
    public function getPoder();
    public function atacar();
}

class Guerrero implements PersonajeJuegoInterface {
    public function getDescripcion() {
        return "Guerrero";
    }
    
    public function getPoder() {
        return 50;
    }
    
    public function atacar() {
        return "Guerrero ataca con sus puños! Poder: " . $this->getPoder();
    }
}

class Mago implements PersonajeJuegoInterface {
    public function getDescripcion() {
        return "Mago";
    }
    
    public function getPoder() {
        return 40;
    }
    
    public function atacar() {
        return "Mago lanza un hechizo! Poder: " . $this->getPoder();
    }
}

abstract class ArmaDecorator implements PersonajeJuegoInterface {
    protected $personaje;
    
    public function __construct(PersonajeJuegoInterface $personaje) {
        $this->personaje = $personaje;
    }
    
    public function getDescripcion() {
        return $this->personaje->getDescripcion();
    }
    
    public function getPoder() {
        return $this->personaje->getPoder();
    }
    
    public function atacar() {
        return $this->personaje->atacar();
    }
}

class Espada extends ArmaDecorator {
    public function getDescripcion() {
        return $this->personaje->getDescripcion() . " + Espada";
    }
    
    public function getPoder() {
        return $this->personaje->getPoder() + 30;
    }
    
    public function atacar() {
        return str_replace(
            "Poder: " . $this->personaje->getPoder(),
            "Poder: " . $this->getPoder(),
            str_replace(
                ["puños!", "hechizo!"],
                ["espada afilada!",  "espada mágica!"],
                $this->personaje->atacar()
            )
        );
    }
}

class Arco extends ArmaDecorator {
    public function getDescripcion() {
        return $this->personaje->getDescripcion() . " + Arco";
    }
    
    public function getPoder() {
        return $this->personaje->getPoder() + 25;
    }
    
    public function atacar() {
        return str_replace(
            "Poder: " . $this->personaje->getPoder(),
            "Poder: " . $this->getPoder(),
            str_replace(
                ["puños!", "hechizo!", "espada afilada!", "espada mágica!"],
                ["arco y flechas!", "arco encantado!", "espada y arco!", "arco y magia!"],
                $this->personaje->atacar()
            )
        );
    }
}

class Escudo extends ArmaDecorator {
    public function getDescripcion() {
        return $this->personaje->getDescripcion() . " + Escudo";
    }
    
    public function getPoder() {
        return $this->personaje->getPoder() + 15; // Escudo añade menos poder pero más defensa
    }
    
    public function atacar() {
        return $this->personaje->atacar() . " (Con escudo para defensa)";
    }
}

class BaritaMagica extends ArmaDecorator {
    public function getDescripcion() {
        return $this->personaje->getDescripcion() . " + Barita Mágica";
    }
    
    public function getPoder() {
        return $this->personaje->getPoder() + 35;
    }
    
    public function atacar() {
        return str_replace(
            "Poder: " . $this->personaje->getPoder(),
            "Poder: " . $this->getPoder(),
            str_replace(
                ["hechizo!", "arco encantado!", "arco y magia!"],
                ["barita mágica poderosa!", "barita y arco!", "barita suprema!"],
                $this->personaje->atacar()
            )
        );
    }
}

echo "=== EJERCICIO 3: PATRÓN DECORATOR ===\n";
echo "Añadir diferentes armas a personajes de videojuegos\n\n";

$guerrero = new Guerrero();
$mago = new Mago();

echo "PERSONAJES BASE:\n";
echo "- " . $guerrero->getDescripcion() . " | " . $guerrero->atacar() . "\n";
echo "- " . $mago->getDescripcion() . " | " . $mago->atacar() . "\n\n";

echo "PERSONAJES CON ARMAS (usando Decorator):\n\n";


$guerreroConEspada = new Espada($guerrero);
echo "1. " . $guerreroConEspada->getDescripcion() . ":\n";
echo "   " . $guerreroConEspada->atacar() . "\n\n";


$guerreroConEspadaYEscudo = new Escudo($guerreroConEspada);
echo "2. " . $guerreroConEspadaYEscudo->getDescripcion() . ":\n";
echo "   " . $guerreroConEspadaYEscudo->atacar() . "\n\n";


$guerreroCompleto = new Arco($guerreroConEspadaYEscudo);
echo "3. " . $guerreroCompleto->getDescripcion() . ":\n";
echo "   " . $guerreroCompleto->atacar() . "\n\n";


$magoConBarita = new BaritaMagica($mago);
echo "4. " . $magoConBarita->getDescripcion() . ":\n";
echo "   " . $magoConBarita->atacar() . "\n\n";


$magoConBaritaYArco = new Arco($magoConBarita);
echo "5. " . $magoConBaritaYArco->getDescripcion() . ":\n";
echo "   " . $magoConBaritaYArco->atacar() . "\n\n";


echo "ESTADÍSTICAS DE PODER:\n";
echo "- Guerrero base: " . $guerrero->getPoder() . "\n";
echo "- Guerrero completo: " . $guerreroCompleto->getPoder() . "\n";
echo "- Mago base: " . $mago->getPoder() . "\n";
echo "- Mago con barita y arco: " . $magoConBaritaYArco->getPoder() . "\n";

?>