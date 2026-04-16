<?php
// app/services/MercadoPagoService.php
// Handles Mercado Pago REST API calls (Customers, Cards, Payments)

class MercadoPagoService {
    private $access_token;
    private $base_url = 'https://api.mercadopago.com';

    public function __construct($access_token) {
        $this->access_token = $access_token;
    }

    // ─── HTTP Client ─────────────────────────────────────────────────────────────
    private function request($method, $endpoint, $body = null) {
        $curl = curl_init();
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->access_token,
            'X-Idempotency-Key: ' . uniqid('ak-', true),
        ];
        $opts = [
            CURLOPT_URL             => $this->base_url . $endpoint,
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_CUSTOMREQUEST   => strtoupper($method),
            CURLOPT_HTTPHEADER      => $headers,
            CURLOPT_SSL_VERIFYPEER  => false,
            CURLOPT_SSL_VERIFYHOST  => false,
            CURLOPT_TIMEOUT         => 30,
        ];
        if ($body !== null) {
            $opts[CURLOPT_POSTFIELDS] = json_encode($body);
        }
        curl_setopt_array($curl, $opts);
        $response  = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err       = curl_error($curl);
        curl_close($curl);
        if ($err) return ['error' => $err, 'http_code' => 0];
        return ['data' => json_decode($response, true), 'http_code' => $http_code];
    }

    // ─── Customers API ────────────────────────────────────────────────────────────
    /**
     * Create a customer in MP. Returns the full customer object or null on failure.
     */
    public function createCustomer($email, $first_name = '', $last_name = '') {
        $body = ['email' => $email];
        if ($first_name) $body['first_name'] = $first_name;
        if ($last_name)  $body['last_name']  = $last_name;
        $res = $this->request('POST', '/v1/customers', $body);
        if (in_array($res['http_code'], [200, 201])) {
            return $res['data'];
        }
        return null;
    }

    /**
     * Search for an existing customer by email.
     * Returns customer object or null.
     */
    public function findCustomerByEmail($email) {
        $encoded = urlencode($email);
        $res = $this->request('GET', "/v1/customers/search?email={$encoded}");
        if ($res['http_code'] === 200 && !empty($res['data']['results'])) {
            return $res['data']['results'][0];
        }
        return null;
    }

    /**
     * Get or create a customer. Always returns a customer array with at least an 'id'.
     */
    public function getOrCreateCustomer($email, $first_name = '', $last_name = '') {
        $customer = $this->findCustomerByEmail($email);
        if ($customer) return $customer;
        return $this->createCustomer($email, $first_name, $last_name);
    }

    // ─── Cards API ────────────────────────────────────────────────────────────────
    /**
     * Save a card for a customer using a one-time card token.
     * Returns the saved card object or null.
     */
    public function saveCard($mp_customer_id, $card_token) {
        $res = $this->request('POST', "/v1/customers/{$mp_customer_id}/cards", ['token' => $card_token]);
        if (in_array($res['http_code'], [200, 201])) {
            return $res['data'];
        }
        return null;
    }

    /**
     * List all saved cards for a customer.
     */
    public function getCards($mp_customer_id) {
        $res = $this->request('GET', "/v1/customers/{$mp_customer_id}/cards");
        if ($res['http_code'] === 200) {
            return $res['data'] ?? [];
        }
        return [];
    }

    /**
     * Delete a saved card for a customer.
     */
    public function deleteCard($mp_customer_id, $card_id) {
        $res = $this->request('DELETE', "/v1/customers/{$mp_customer_id}/cards/{$card_id}");
        return $res['http_code'] === 200;
    }

    /**
     * Generate a single-use payment token from a saved card + CVV.
     * Returns the token object (with 'id') on success, or the raw error response on failure.
     */
    public function createCardToken($mp_customer_id, $card_id, $security_code) {
        // The correct MP endpoint for saved cards is POST /v1/card_tokens
        $body = [
            'card_id'       => (string)$card_id,
            'security_code' => (string)$security_code
        ];
        $res  = $this->request('POST', "/v1/card_tokens", $body);
        // Log for debugging
        file_put_contents('mp_error_log.txt', date('[Y-m-d H:i:s]') . " createCardToken HTTP={$res['http_code']} Body=" . json_encode($res['data']) . "\n", FILE_APPEND);
        return $res['data'] ?? null;
    }

    // ─── Payments API ─────────────────────────────────────────────────────────────
    /**
     * Process a payment — works for both new card tokens and saved card tokens.
     */
    public function createPayment($payload) {
        $res = $this->request('POST', '/v1/payments', $payload);
        file_put_contents('mp_error_log.txt', date('[Y-m-d H:i:s]') . " createPayment HTTP={$res['http_code']} Request=" . json_encode($payload) . " Response=" . json_encode($res['data']) . "\n", FILE_APPEND);
        return ['data' => $res['data'], 'http_code' => $res['http_code']];
    }
}
