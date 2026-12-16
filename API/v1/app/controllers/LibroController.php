<?php
namespace App\controllers;
use App\models\LibroDataHandler;
use App\core\ApiResponse;

class LibroController {
    private $dataHandler;

    public function __construct() {
        $this->dataHandler = new LibroDataHandler(__DIR__ . '/../models/libros.csv');
    }

    public function index() {
        $libros = $this->dataHandler->getAll();
        ApiResponse::success(200, 'Libros obtenidos correctamente', $libros);
    }

    public function show($isbn) {
        $libro = $this->dataHandler->findByIsbn($isbn);
        if ($libro) {
            ApiResponse::success(200, 'Libro obtenido correctamente', $libro);
        } else {
            ApiResponse::error(404, 'Libro no encontrado');
        }
    }

    public function store() {
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        $this->dataHandler->create($datos);
        ApiResponse::success(201, 'Libro creado correctamente', $datos);
    }

    public function update($isbn) {
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        if ($this->dataHandler->update($isbn, $datos)) {
            ApiResponse::success(200, 'Libro actualizado correctamente', $isbn);
        } else {
            ApiResponse::error(404, 'Libro no encontrado');
        }
    }

    public function destroy($isbn) {
        if ($this->dataHandler->delete($isbn)) {
            ApiResponse::noContent();
        } else {
            ApiResponse::error(404, 'Libro no encontrado');
        }
    }
}