<?php
// ==============================================================================
// BASE CONTROLLER
// Kelas induk yang digunakan seluruh controller untuk memanggil Model dan View
// ==============================================================================

class Controller {
    // Fungsi memanggil file tampilan (View)
    public function view($view, $data = []) {
        require_once '../app/views/' . $view . '.php';
    }

    // Fungsi memanggil kelas logika data (Model)
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }
}