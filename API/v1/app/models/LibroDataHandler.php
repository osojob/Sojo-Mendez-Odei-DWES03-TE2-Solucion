<?php
namespace App\models;

class LibroDataHandler {
    private $rutaCsv;

    public function __construct($rutaCsv) {
        $this->rutaCsv = $rutaCsv;
    }

    public function getAll() {
        $handle = fopen($this->rutaCsv, 'r');
        $header = fgetcsv($handle);
        $libros =[];
        while (($linea = fgetcsv($handle)) !== false) {
            $libros[] = array_combine($header, $linea);
        }
        fclose($handle);
        return $libros;
    }

    public function findByIsbn($isbn) {
        $libros = $this->getAll();
        foreach ($libros as $libro) {
            if ($libro['isbn'] === $isbn) {
                return $libro;
            }
        }
        return null;
    }

    public function create($datos) {
        $handle = fopen($this->rutaCsv, 'a');

        $contenido = file_get_contents($this->rutaCsv);
        if ($contenido !== '' && substr($contenido, -1) !== "\n") {
            fwrite($handle, "\n");
        }

        fputcsv($handle, [
            $datos['isbn'],
            $datos['titulo'],
            $datos['autor'],
            $datos['descripcion'],
            $datos['fecha_pub'],
        ]);
        fclose($handle);
        return true;
    }

    public function update($isbn, $datos) {
        $libros = $this->getAll();
        $encontrado = false;

        foreach ($libros as $i => $libro) {
            if ($libro['isbn'] === $isbn) {
                $libros[$i]['titulo'] = $datos['titulo'];
                $libros[$i]['autor'] = $datos['autor'];
                $libros[$i]['descripcion'] = $datos['descripcion'];
                $libros[$i]['fecha_pub'] = $datos['fecha_pub'];
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return false;
        }

        $handle = fopen($this->rutaCsv, 'w');
        fputcsv($handle, ['isbn', 'titulo', 'autor', 'descripcion', 'fecha_pub']);
        foreach ($libros as $libro) {
            fputcsv($handle, [
                $libro['isbn'],
                $libro['titulo'],
                $libro['autor'],
                $libro['descripcion'],
                $libro['fecha_pub'],
            ]);
        }
        fclose($handle);
        return true;
    }

    public function delete($isbn) {
        $libros = $this->getAll();
        $encontrado = false;
        foreach ($libros as $i => $libro) {
            if ($libro['isbn'] === $isbn) {
                unset($libros[$i]);
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return false;
        }

        $handle = fopen($this->rutaCsv, 'w');
        fputcsv($handle, ['isbn', 'titulo', 'autor', 'descripcion', 'fecha_pub']);
        foreach ($libros as $libro) {
            fputcsv($handle, [
                $libro['isbn'],
                $libro['titulo'],
                $libro['autor'],
                $libro['descripcion'],
                $libro['fecha_pub'],
            ]);
        }
        fclose($handle);
        return true;
    }
}