<?php
// app/models/StoreOrder.php

require_once __DIR__ . '/../../core/DBAdapter.php'; 

class StoreOrder {
    private $id;
    private $cliente_id;
    private $direccion_envio;
    private $total;
    private $coste_envio;
    private $metodo_pago;
    private $estado;
    private $payment_id;
    private $payment_status;
    private $payment_type;
    private $created_at;
    private $envio_courier;
    private $envio_tracking;
    private $db;

    public function __construct() {
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    // Setters
    function setId($id) { $this->id = $id; }
    function setCliente_id($cliente_id) { $this->cliente_id = $cliente_id; }
    function setDireccionEnvio($direccion_envio) { $this->direccion_envio = $this->db->real_escape_string($direccion_envio); }
    function setTotal($total) { $this->total = $total; }
    function setCosteEnvio($coste_envio) { $this->coste_envio = $coste_envio; }
    function setMetodoPago($metodo_pago) { $this->metodo_pago = $this->db->real_escape_string($metodo_pago); }
    function setEstado($estado) { $this->estado = $estado; }
    function setPaymentId($payment_id) { $this->payment_id = $payment_id; }
    function setPaymentStatus($payment_status) { $this->payment_status = $payment_status; }
    function setPaymentType($payment_type) { $this->payment_type = $payment_type; }
    function setEnvioCourier($envio_courier) { $this->envio_courier = $this->db->real_escape_string($envio_courier); }
    function setEnvioTracking($envio_tracking) { $this->envio_tracking = $this->db->real_escape_string($envio_tracking); }

    // Getters
    function getId() { return $this->id; }
    function getCliente_id() { return $this->cliente_id; }
    function getDireccionEnvio() { return $this->direccion_envio; }
    function getTotal() { return $this->total; }
    function getCosteEnvio() { return $this->coste_envio; }
    function getMetodoPago() { return $this->metodo_pago; }
    function getEstado() { return $this->estado; }
    function getPaymentId() { return $this->payment_id; }
    function getPaymentStatus() { return $this->payment_status; }
    function getPaymentType() { return $this->payment_type; }
    function getCreatedAt() { return $this->created_at; }
    function getEnvioCourier() { return $this->envio_courier; }
    function getEnvioTracking() { return $this->envio_tracking; }

    public function save(){
        $estado = !empty($this->estado) ? $this->estado : 'confirm';
        $sql = "INSERT INTO pedidos (cliente_id, direccion_envio, estado, metodo_pago, total, coste_envio, payment_id, payment_status, payment_type, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $save = $this->db->query($sql, [$this->cliente_id, $this->direccion_envio, $estado, $this->metodo_pago, $this->total, $this->coste_envio, $this->payment_id, $this->payment_status, $this->payment_type]);
        return $save ? true : false;
    }

    public function save_linea(){
        $pedido_id = $this->db->insert_id;
        
        if(empty($pedido_id) || $pedido_id == 0){
            $sql_recovery = "SELECT id FROM pedidos WHERE cliente_id = ? ORDER BY id DESC LIMIT 1";
            $res = $this->db->query($sql_recovery, [$this->cliente_id]);
            if($res && $res->num_rows > 0){
                $pedido_id = $res->fetch_object()->id;
            } else {
                return false;
            }
        }

        if(empty($_SESSION['carrito'])) return false;

        foreach($_SESSION['carrito'] as $elemento){
            $producto  = $elemento['producto'];
            $talla     = $elemento['talla']; 
            $unidades  = $elemento['unidades'];
            $precio    = $elemento['precio']; 

            $talla_safe = $this->db->real_escape_string($talla);
            $sql_var = "SELECT id FROM producto_variantes WHERE producto_id = ? AND talla = ?";
            $res_var = $this->db->query($sql_var, [$producto->id, $talla]);
            
            $variante_id = 0;
            if($res_var && $res_var->num_rows > 0){
                $variante_id = $res_var->fetch_object()->id;
            } else {
                continue;
            }
            
            $insert = "INSERT INTO detalle_pedidos VALUES(NULL, ?, ?, ?, ?)";
            $this->db->query($insert, [$pedido_id, $variante_id, $unidades, $precio]);

            $this->db->query("UPDATE producto_variantes SET stock = stock - ? WHERE id=?", [$unidades, $variante_id]);
            $this->db->query("UPDATE productos SET stock_total = stock_total - ? WHERE id=?", [$unidades, $producto->id]);
        }
        return true;
    }

    public function getOneByUser(){
        $sql = "SELECT * FROM pedidos WHERE cliente_id = ? ORDER BY id DESC LIMIT 1";
        $pedido = $this->db->query($sql, [$this->cliente_id]);
        return $pedido ? $pedido->fetch_object() : null;
    }

    public function getAllByUser(){
        $sql = "SELECT * FROM pedidos WHERE cliente_id = ? ORDER BY id DESC";
        return $this->db->query($sql, [$this->cliente_id]);
    }

    public function getProductosByPedido($id){
        $sql = "SELECT pr.*, dp.cantidad as unidades, pv.talla, dp.precio_unitario 
                FROM productos pr 
                INNER JOIN producto_variantes pv ON pr.id = pv.producto_id 
                INNER JOIN detalle_pedidos dp ON pv.id = dp.variante_id 
                WHERE dp.pedido_id=?";
        return $this->db->query($sql, [$id]);
    }

    public function getOne(){
        $sql = "SELECT * FROM pedidos WHERE id = ?";
        $pedido = $this->db->query($sql, [$this->id]);
        return $pedido ? $pedido->fetch_object() : null;
    }

    public function getAll(){
        $sql = "SELECT * FROM pedidos ORDER BY id DESC";
        return $this->db->query($sql);
    }

    public function getById($id){
        $sql = "SELECT * FROM pedidos WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }

    public function getByStatus($estado){
        $sql = "SELECT * FROM pedidos WHERE estado = ?";
        return $this->db->query($sql, [$estado]);
    }

    public function edit(){
        $sql = "UPDATE pedidos SET estado=?";
        $params = [$this->estado];
        if($this->envio_courier !== null) {
            $sql .= ", envio_courier=?";
            $params[] = $this->envio_courier;
        }
        if($this->envio_tracking !== null) {
            $sql .= ", envio_tracking=?";
            $params[] = $this->envio_tracking;
        }
        
        $sql .= " WHERE id=?";
        $params[] = $this->id;
        
        $save = $this->db->query($sql, $params);
        if(!$save) return "SQL Error: " . $this->db->getError();
        return true;
    }
}
