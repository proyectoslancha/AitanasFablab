<?php
// app/controllers/ValoracionController.php

// Compatibility controller for cached pages
require_once 'StoreReviewController.php';

class ValoracionController {
    
    public function save(){
        // Forward to the new controller
        $controller = new StoreReviewController();
        $controller->save();
    }
}
