<?php
// app/controllers/StoreAddressController.php


class StoreAddressController {

    /**
     * DELETE: Remove a saved address (ownership verified)
     * URL: storeaddress/delete?id=X
     */
    public function delete() {
        if (!isset($_SESSION['identity'])) {
            header("Location:" . base_url . "storeuser/login");
            return;
        }

        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $addrModel = new StoreAddress();
            $addrModel->delete($id, $_SESSION['identity']->id);
        }
        $redirect = isset($_GET['redirect']) ? trim($_GET['redirect'], '/') : 'storeuser/mis_datos';
        // Whitelist allowed redirects to prevent open redirect
        $allowed = ['storeuser/mis_datos', 'storeorder/hacer'];
        if (!in_array($redirect, $allowed)) $redirect = 'storeuser/mis_datos';
        header("Location:" . base_url . $redirect);
    }

    /**
     * POST: Save address via AJAX from the checkout flow
     * URL: storeaddress/saveAjax
     */
    public function saveAjax() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['identity'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);

            if (isset($data['nombre_destinatario'], $data['telefono'], $data['direccion'], $data['provincia'], $data['localidad'])) {
                $addrModel = new StoreAddress();
                
                // If the user wants to save it globally
                if (isset($data['guardar_direccion']) && $data['guardar_direccion']) {
                    $addrModel->save(
                        $_SESSION['identity']->id,
                        $data['dni_comprador'] ?? '', // Add DNI here
                        $data['nombre_destinatario'],
                        $data['telefono'],
                        $data['direccion'],
                        $data['localidad'],
                        $data['provincia'],
                        $data['codigo_postal'] ?? null,
                        true // es_principal
                    );
                }

                $_SESSION['checkout_shipping'] = $data;

                echo json_encode(['success' => true]);
                return;
            }
        }
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
    }
}