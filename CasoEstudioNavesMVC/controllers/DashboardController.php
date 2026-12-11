<?php
class DashboardController {

    public function index() {
        validarSesion();

        $titulo = "Inicio";
        $scripts = [];
        require "views/layout/header.php";
        require "views/dashboard/dashboard.php";
        require "views/layout/footer.php";
    }
}
