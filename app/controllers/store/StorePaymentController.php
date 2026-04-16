<?php
// app/controllers/StorePaymentController.php

class StorePaymentController {
    public function __construct() {
        if (!Utils::isModuleActive('module_ecommerce')) {
            require_once '../app/views/home/modulo_inactivo.php';
            exit;
        }
    }


    private function mpService() {
        $token = $_ENV['MP_ACCESS_TOKEN'] ?? '';
        return new MercadoPagoService($token);
    }

    // ─── process() — Standard new-card payment ────────────────────────────────
    public function process() {
        ini_set('display_errors', 0);
        header('Content-Type: application/json');

        if (!isset($_SESSION['identity'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            if (!$data) {
                echo json_encode(['status' => 'error', 'message' => 'No data received']);
                return;
            }

            // Server-side amount (security)
            $stats  = Utils::statsCarrito();
            $amount = (float)($stats['total_con_descuento'] ?? $stats['total']);
            $user   = $_SESSION['identity'];

            // Build the payer identification from the selected shipping address DNI
            $addr_dni = $data['additional_data']['dni_comprador'] ?? '';
            $safe_dni = (strlen($addr_dni) === 8) ? $addr_dni : '12345678';

            $payload = [
                'transaction_amount' => $amount,
                'token'              => $data['token'] ?? null,
                'description'        => 'Compra en Aitanas FabLab',
                'installments'       => (int)$data['installments'],
                'payment_method_id'  => $data['payment_method_id'],
                'issuer_id'          => (int)$data['issuer_id'],
                'payer'              => [
                    'email'          => $data['payer']['email'] ?? $user->email,
                    'identification' => ['type' => 'DNI', 'number' => $safe_dni],
                ],
            ];

            // ── If user wants to save card: attach their MP customer_id ────────
            $save_card = !empty($data['save_card']);
            $mp_customer_id = $user->mp_customer_id ?? null;

            if ($save_card || $mp_customer_id) {
                $mp = $this->mpService();
                // Ensure customer exists in MP
                if (!$mp_customer_id) {
                    $customer = $mp->getOrCreateCustomer($user->email);
                    if ($customer && !empty($customer['id'])) {
                        $mp_customer_id = $customer['id'];
                        $this->saveCustomerIdToUser($user->id, $mp_customer_id, $addr_dni);
                        $_SESSION['identity']->mp_customer_id = $mp_customer_id;
                    }
                }
                if ($mp_customer_id) {
                    $payload['payer']['id'] = $mp_customer_id;
                }
            }

            // ── Process payment via MP ─────────────────────────────────────────
            $mp    = $this->mpService();
            $res   = $mp->createPayment($payload);
            $mp_r  = $res['data'];
            $code  = $res['http_code'];

            if ($code == 201 && isset($mp_r['status']) && $mp_r['status'] === 'approved') {
                // ── If save_card requested: tokenize and link the card ──────────
                if ($save_card && $mp_customer_id && !empty($data['token'])) {
                    $saved = $mp->saveCard($mp_customer_id, $data['token']);
                    if (!$saved) {
                        // Non-fatal: payment succeeded, card save failed — just log it
                        error_log('MP saveCard failed for customer ' . $mp_customer_id);
                    }
                }

                // ── Save DNI to user profile (for future wallet use) ───────────
                if (!empty($addr_dni)) {
                    $this->saveDniToUser($user->id, $addr_dni);
                    $_SESSION['identity']->dni_principal = $addr_dni;
                }

                // ── Persist local order ───────────────────────────────────────
                $nombre_dest = $data['additional_data']['nombre_dest'] ?? '';
                $telefono    = $data['additional_data']['telefono']    ?? '';
                $provincia   = $data['additional_data']['provincia']   ?? '';
                $localidad   = $data['additional_data']['localidad']   ?? '';
                $direccion   = $data['additional_data']['direccion']   ?? '';

                $full_address = trim("$nombre_dest | $telefono | $direccion, $localidad, $provincia", " |,");
                if (empty($full_address)) $full_address = 'Dirección no especificada';

                $pedido = new StoreOrder();
                $pedido->setCliente_id($user->id);
                $pedido->setDireccionEnvio($full_address);
                $pedido->setTotal($amount);
                $pedido->setCosteEnvio(($amount >= 200) ? 0 : 10);
                $pedido->setMetodoPago('MercadoPago - ' . $data['payment_method_id']);
                $pedido->setPaymentId($mp_r['id']);
                $pedido->setPaymentStatus($mp_r['status']);
                $pedido->setPaymentType($mp_r['payment_type_id']);
                $pedido->setEstado('confirm');

                $save       = $pedido->save();
                $save_linea = $save ? $pedido->save_linea() : false;

                if ($save && $save_linea) {
                    unset($_SESSION['carrito'], $_SESSION['cupon']);
                    $_SESSION['pedido'] = 'complete';
                    echo json_encode([
                        'status'   => 'approved',
                        'id'       => $mp_r['id'],
                        'redirect' => base_url . 'storeorder/confirmado',
                    ]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Error al guardar pedido local.']);
                }
            } else {
                // Payment not approved — return MP raw response
                echo json_encode([
                    'status'  => $mp_r['status'] ?? 'error',
                    'message' => $mp_r['message'] ?? ($mp_r['status_detail'] ?? 'Pago rechazado.'),
                ]);
            }
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => 'Server Error: ' . $e->getMessage()]);
        }
    }

    // ─── getCards() — Return saved cards for the logged-in user (JSON) ────────
    public function getCards() {
        header('Content-Type: application/json');
        if (!isset($_SESSION['identity'])) {
            echo json_encode(['cards' => []]);
            return;
        }
        $mp_customer_id = $_SESSION['identity']->mp_customer_id ?? null;
        if (!$mp_customer_id) {
            echo json_encode(['cards' => []]);
            return;
        }
        $mp    = $this->mpService();
        $cards = $mp->getCards($mp_customer_id);
        echo json_encode(['cards' => $cards]);
    }

    // ─── deleteCard() — Delete a saved card ───────────────────────────────────
    public function deleteCard() {
        header('Content-Type: application/json');
        if (!isset($_SESSION['identity'])) {
            echo json_encode(['success' => false]);
            return;
        }
        $json    = file_get_contents('php://input');
        $data    = json_decode($json, true);
        $card_id = $data['card_id'] ?? null;
        $mp_cid  = $_SESSION['identity']->mp_customer_id ?? null;
        if (!$card_id || !$mp_cid) {
            echo json_encode(['success' => false]);
            return;
        }
        $mp      = $this->mpService();
        $deleted = $mp->deleteCard($mp_cid, $card_id);
        echo json_encode(['success' => $deleted]);
    }

    // ─── processWithSavedCard() — One-click payment with saved card ───────────
    public function processWithSavedCard() {
        ini_set('display_errors', 0);
        header('Content-Type: application/json');

        if (!isset($_SESSION['identity'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            $card_id     = $data['saved_card_id'] ?? null;
            $token       = $data['token'] ?? null;
            $mp_cid      = trim($_SESSION['identity']->mp_customer_id ?? '');
            $user        = $_SESSION['identity'];

            if (!$card_id || !$token || !$mp_cid) {
                echo json_encode(['status' => 'error', 'message' => 'Datos incompletos o token no generado.']);
                return;
            }

            $mp = $this->mpService();

            // Get the card details to build the payload
            $cards = $mp->getCards($mp_cid);
            $card  = null;
            foreach ($cards as $c) { if ($c['id'] == $card_id) { $card = $c; break; } }

            // Server-side amount
            $stats  = Utils::statsCarrito();
            $amount = (float)($stats['total_con_descuento'] ?? $stats['total']);

            // Step 2: Process payment
            $installments = (int)($data['installments'] ?? 1);
            if ($installments < 1) $installments = 1;
            $payload = [
                'transaction_amount' => $amount,
                'token'              => $token,
                'description'        => 'Compra en Aitanas FabLab',
                'installments'       => $installments,
                'payment_method_id'  => $card['payment_method']['id'] ?? 'master',
                'issuer_id'          => $card['issuer']['id'] ?? null,
                'payer'              => [
                    'type'           => 'customer',
                    'id'             => $mp_cid,
                ],
            ];

            $res  = $mp->createPayment($payload);
            $mp_r = $res['data'];
            $code = $res['http_code'];

            if ($code == 201 && isset($mp_r['status']) && $mp_r['status'] === 'approved') {
                // Build full address string
                $add = $data['additional_data'] ?? [];
                $nombre_dest = $add['nombre_dest'] ?? '';
                $telefono    = $add['telefono']    ?? '';
                $provincia   = $add['provincia']   ?? '';
                $localidad   = $add['localidad']   ?? '';
                $direccion   = $add['direccion']   ?? '';
                $full_address = trim("$nombre_dest | $telefono | $direccion, $localidad, $provincia", " |,");
                if (empty($full_address)) $full_address = 'Dirección no especificada';

                $pedido = new StoreOrder();
                $pedido->setCliente_id($user->id);
                $pedido->setDireccionEnvio($full_address);
                $pedido->setTotal($amount);
                $pedido->setCosteEnvio(($amount >= 200) ? 0 : 10);
                $pedido->setMetodoPago('MercadoPago - ' . ($card['payment_method']['id'] ?? 'saved_card'));
                $pedido->setPaymentId($mp_r['id']);
                $pedido->setPaymentStatus($mp_r['status']);
                $pedido->setPaymentType($mp_r['payment_type_id']);
                $pedido->setEstado('confirm');

                $save        = $pedido->save();
                $save_linea  = $save ? $pedido->save_linea() : false;

                if ($save && $save_linea) {
                    unset($_SESSION['carrito'], $_SESSION['cupon']);
                    $_SESSION['pedido'] = 'complete';
                    echo json_encode([
                        'status'   => 'approved',
                        'id'       => $mp_r['id'],
                        'redirect' => base_url . 'storeorder/confirmado',
                    ]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Error al guardar pedido local.']);
                }
            } else {
                echo json_encode([
                    'status'  => $mp_r['status'] ?? 'error',
                    'message' => $mp_r['message'] ?? ($mp_r['status_detail'] ?? 'Pago rechazado.'),
                ]);
            }
        } catch (Throwable $e) {
            echo json_encode(['status' => 'error', 'message' => 'Server Error: ' . $e->getMessage()]);
        }
    }

    // ─── Private helpers ──────────────────────────────────────────────────────
    private function saveCustomerIdToUser($user_id, $mp_customer_id, $dni = '') {
        require_once __DIR__ . '/../../core/DBAdapter.php';
        $db   = new Database();
        $conn = new DBAdapter($db->getConnection());
        $cid  = $conn->real_escape_string($mp_customer_id);
        $d    = $conn->real_escape_string($dni);
        $conn->query("UPDATE usuarios SET mp_customer_id='$cid', dni_principal='$d' WHERE id=" . (int)$user_id);
    }

    private function saveDniToUser($user_id, $dni) {
        require_once __DIR__ . '/../../core/DBAdapter.php';
        $db   = new Database();
        $conn = new DBAdapter($db->getConnection());
        $d    = $conn->real_escape_string($dni);
        $conn->query("UPDATE usuarios SET dni_principal='$d' WHERE id=" . (int)$user_id);
    }
}