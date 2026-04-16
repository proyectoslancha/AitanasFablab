<?php
// app/controllers/AuthController.php

class AuthController {

    public function index() {
        // REDIRECCIÓN DIRECTA AL LOGIN UNIFICADO
        header('Location: ' . BASE_URL . '/storeuser/login');
        return;
    }

    public function acceder() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $usuarioModel = new Usuario();
            $usuario = $usuarioModel->login($correo, $password);

            if ($usuario) {
                $_SESSION['user_id'] = $usuario['id'];
                $_SESSION['user_nombre'] = $usuario['nombre'];
                $_SESSION['user_rol'] = $usuario['rol'];

                // CAMBIO: Redirigir al Panel Principal tras loguearse
                header('Location: ' . BASE_URL . '/reporte/index');
            } else {
                header('Location: ' . BASE_URL . '/auth/index?error=true');
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/index');
    }
}