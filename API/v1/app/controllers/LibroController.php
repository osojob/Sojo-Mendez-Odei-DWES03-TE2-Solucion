<?php
namespace App\controllers;
use App\models\LibroDataHandler;

class LibroController {
    private $dataHandler;

    public function __construct() {
        $this->dataHandler = new LibroDataHandler(__DIR__ . '/../models/libros.csv');
    }

    public function index() {
        $libros = $this->dataHandler->getAll();
        echo json_encode($libros);
    }

    public function show($isbn) {
        $libro = $this->dataHandler->findByIsbn($isbn);
        echo json_encode($libro);
    }

    public function store() {
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $this->dataHandler->create($datos);
        echo "Libro creado";
    }

    public function update($isbn) {
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $this->dataHandler->update($isbn, $datos);
        echo "Libro actualizado";
    }

    public function destroy($isbn) {
        $this->dataHandler->delete($isbn);
        echo "Libro eliminado";
    }
}