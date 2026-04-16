<?php

class ReporteController {

    public function __construct() {
        if (!Utils::isModuleActive('module_eco_reportes')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/auth/index');
            exit;
        }
    }

    public function index() {
        $reporteModel = new Reporte();
        
        // Obtener todos los datos necesarios
        $hoy = $reporteModel->ventasHoy();
        $historial = $reporteModel->ventasUltimos7Dias();
        $topProductos = $reporteModel->productosMasVendidos();

        // Convertir datos a formato JSON para que JavaScript los pueda leer fácilmente
        $dataHistorial = json_encode($historial);
        $dataTop = json_encode($topProductos);

        require_once '../app/views/admin/reportes/index.php';
    }
}