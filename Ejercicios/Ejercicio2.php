<?php


// Interfaz que el sistema moderno espera
interface ModernFileInterface {
    public function open();
}

// Clase que representa un archivo creado en Windows7 (método distinto)
class OldFile {
    private $name;
    private $format; // doc, xls, ppt
    public function __construct($name, $format) {
        $this->name = $name;
        $this->format = $format;
    }
    // Método legado / incompatible
    public function openOld() {
        return "Abriendo (legacy) archivo {$this->name}.{$this->format}";
    }
    public function getFormat() {
        return $this->format;
    }
    public function getName() {
        return $this->name;
    }
}

// Adapter: adapta OldFile a ModernFileInterface
class FileAdapter implements ModernFileInterface {
    private $oldFile;
    public function __construct($oldFile) {
        $this->oldFile = $oldFile;
    }
    public function open() {
        // Simular conversión o adaptación de formato
        $name = $this->oldFile->getName();
        $format = $this->oldFile->getFormat();
        // Mapeo simple para mostrar adaptación (doc -> docx etc.)
        $map = ['doc' => 'docx', 'xls' => 'xlsx', 'ppt' => 'pptx'];
        $newFormat = isset($map[$format]) ? $map[$format] : $format;
        return "Windows10 abrió: {$name}.{$newFormat} (adaptado desde {$format})";
    }
}

// Sistema que usa ModernFileInterface
class Windows10System {
    public function openFile(ModernFileInterface $file) {
        echo $file->open() . "\n";
    }
}

// Ejemplo de uso
echo "=== Ejercicio 2: Adapter (principiante) ===\n";
$oldDoc = new OldFile('informe', 'doc');
$oldSheet = new OldFile('datos', 'xls');
$oldPpt = new OldFile('presentacion', 'ppt');

$win10 = new Windows10System();
$win10->openFile(new FileAdapter($oldDoc));
$win10->openFile(new FileAdapter($oldSheet));
$win10->openFile(new FileAdapter($oldPpt));
