<?php
namespace App\controllers;

class LibroController {
    public function index() {
        echo "GET all libros";
    }

    public function show($isbn) {
        echo "GET libro $isbn";
    }

    public function store() {
        echo "POST libro";
    }

    public function update($isbn) {
        echo "PUT libro $isbn";
    }

    public function destroy($isbn) {
        echo "DELETE libro $isbn";
    }
}