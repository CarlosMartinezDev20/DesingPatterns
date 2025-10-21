<?php

// Interfaz de personaje
interface Personaje {
    public function getName();
    public function attack();
    public function getDamage();
}

// Personajes base
class Guerrero implements Personaje {
    public function getName() { return "Guerrero"; }
    public function attack() { return "golpe"; }
    public function getDamage() { return 5; }
}

class Arquero implements Personaje {
    public function getName() { return "Arquero"; }
    public function attack() { return "disparo"; }
    public function getDamage() { return 4; }
}

// Decorador base que envuelve un personaje
class WeaponDecorator implements Personaje {
    protected $personaje;
    public function __construct($personaje) {
        $this->personaje = $personaje;
    }
    public function getName() {
        return $this->personaje->getName();
    }
    public function attack() {
        return $this->personaje->attack();
    }
    public function getDamage() {
        return $this->personaje->getDamage();
    }
}

// Decoradores concretos (armas)
class Espada extends WeaponDecorator {
    public function getName() {
        return parent::getName() . " con Espada";
    }
    public function attack() {
        return parent::attack() . " (corte)";
    }
    public function getDamage() {
        return parent::getDamage() + 6;
    }
}

class ArcoMejorado extends WeaponDecorator {
    public function getName() {
        return parent::getName() . " con Arco Mejorado";
    }
    public function attack() {
        return parent::attack() . " (flecha penetrante)";
    }
    public function getDamage() {
        return parent::getDamage() + 5;
    }
}

class Escudo extends WeaponDecorator {
    public function getName() {
        return parent::getName() . " con Escudo";
    }
    public function attack() {
        return parent::attack() . " (con posibilidad de contraataque)";
    }
    public function getDamage() {
        return parent::getDamage() + 1; // pequeño bono
    }
}

// Ejemplo de uso
echo "=== Ejercicio 3: Decorator (principiante) ===\n";

$g = new Guerrero();
echo $g->getName() . " - " . $g->attack() . " - Daño: " . $g->getDamage() . "\n";

$gEspada = new Espada($g); // guerrero + espada
echo $gEspada->getName() . " - " . $gEspada->attack() . " - Daño: " . $gEspada->getDamage() . "\n";

$gFull = new Escudo($gEspada); // guerrero + espada + escudo
echo $gFull->getName() . " - " . $gFull->attack() . " - Daño: " . $gFull->getDamage() . "\n";

$a = new Arquero();
$aArco = new ArcoMejorado($a);
echo $aArco->getName() . " - " . $aArco->attack() . " - Daño: " . $aArco->getDamage() . "\n";
