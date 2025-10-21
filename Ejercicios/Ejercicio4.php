<?php

// Interfaz de salida
interface OutputStrategy {
    public function output($message);
}

// Salida por consola
class ConsoleOutput implements OutputStrategy {
    public function output($message) {
        echo $message . "\n";
    }
}

// Salida en formato JSON
class JsonOutput implements OutputStrategy {
    public function output($message) {
        $obj = array('time' => date('c'), 'message' => $message);
        echo json_encode($obj, JSON_UNESCAPED_UNICODE) . "\n";
    }
}

// Salida a archivo TXT
class TxtFileOutput implements OutputStrategy {
    private $file;
    public function __construct($file) {
        $this->file = $file;
    }
    public function output($message) {
        $line = "[" . date('Y-m-d H:i:s') . "] " . $message . "\n";
        file_put_contents($this->file, $line, FILE_APPEND);
        echo "Guardado en archivo: " . $this->file . "\n";
    }
}

// Contexto que usa la estrategia
class Printer {
    private $strategy;
    public function __construct($strategy) {
        $this->strategy = $strategy;
    }
    public function setStrategy($strategy) {
        $this->strategy = $strategy;
    }
    public function print($message) {
        $this->strategy->output($message);
    }
}

// DEMO
echo "=== Ejercicio 4: Strategy (principiante) ===\n";
$printer = new Printer(new ConsoleOutput());
$printer->print("Mensaje para consola");

$printer->setStrategy(new JsonOutput());
$printer->print("Mensaje en JSON");

$printer->setStrategy(new TxtFileOutput('salida_ej4.txt'));
$printer->print("Mensaje guardado en TXT");

// Mostrar contenido del archivo para ver que se escribió (si existe)
if (file_exists('salida_ej4.txt')) {
    echo "Contenido de salida_ej4.txt:\n";
    echo file_get_contents('salida_ej4.txt') . "\n";
}

