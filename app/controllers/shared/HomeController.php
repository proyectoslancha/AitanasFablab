<?php
// app/controllers/HomeController.php

class HomeController {
    
    // Public Landing Page (Home)
    public function index(){
        $empresaModel = new Empresa();
        $empresa_data = $empresaModel->obtener();

        $cmsModel = new WebContent();
        $cms = $cmsModel->getPlano();
        
        $galeriaModel = new WebGaleria();
        $galeria = $galeriaModel->getActivas();
        
        $servicioModel = new WebServicio();
        $servicios = $servicioModel->getActivos();
        
        $sliderModel = new WebSlider();
        $slides = $sliderModel->getActivos();
        
        // Cargar vista con los datos
        require_once '../app/views/home/index.php';
    }
    
    // Projects Showcase
    public function projects(){
        $empresaModel = new Empresa();
        $empresa_data = $empresaModel->obtener();
        
        $proyectoModel = new WebProyecto();
        $proyectos = $proyectoModel->getPublicados();
        
        require_once '../app/views/home/projects.php';
    }
    
    // Blog / News
    public function blog(){
        $empresaModel = new Empresa();
        $empresa_data = $empresaModel->obtener();
        
        $articuloModel = new WebArticulo();
        $articulos = $articuloModel->getPublicados();
        
        require_once '../app/views/home/blog.php';
    }

    // Public Services Page
    public function servicios(){
        $empresaModel = new Empresa();
        $empresa_data = $empresaModel->obtener();

        $servicioModel = new WebServicio();
        $servicios = $servicioModel->getActivos();

        // WhatsApp number from company config (strip non-digits)
        $wa_num = preg_replace('/[^0-9]/', '', $empresa_data['telefono'] ?? '51925624456');

        require_once '../app/views/home/servicios.php';
    }
}