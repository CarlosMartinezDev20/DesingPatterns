<?php

//* Interfaz que debe cumplir cada personaje
interface CharacterInterface {
    public function getName();
    public function attack();
    public function getSpeed();
}

//* Personaje Esqueleto*//
class Esqueleto implements CharacterInterface {
    public function getName() {
        return "Esqueleto";
    }
    public function attack() {
        return "Esqueleto: golpe rápido con hueso (daño bajo).";
    }
    public function getSpeed() {
        return 8;
    }
}

//* Personaje Zombi *//
class Zombi implements CharacterInterface {
    public function getName() {
        return "Zombi";
    }
    public function attack() {

        return "Zombi: mordisco lento (daño medio).";
    }
    public function getSpeed() {
        return 3; 
    }
}

//* Factory que crea personaje según nivel*//
class CharacterFactory {
    public static function create($level) {
        $level = strtolower($level);
        if ($level === 'facil' || $level === 'fácil') {
            return new Esqueleto();
        }
        if ($level === 'dificil' || $level === 'difícil') {
            return new Zombi();
        }
        return new Esqueleto();
    }
}

//* Ejecución de la demo *//
function demo($level) {
    $char = CharacterFactory::create($level);
    echo "Nivel pedido: $level\n";
    echo "Personaje creado: " . $char->getName() . "\n";
    echo "Ataque: " . $char->attack() . "\n";
    echo "Velocidad: " . $char->getSpeed() . "\n";
    echo "--------------------------\n";
}

echo "=== Ejercicio 1: Factory (principiante) ===\n";
demo('facil');
demo('dificil');
