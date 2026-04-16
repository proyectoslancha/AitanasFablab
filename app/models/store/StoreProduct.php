<?php
// app/models/StoreProduct.php

require_once '../app/core/DBAdapter.php'; 

class StoreProduct {
    private $id;
    private $categoria_id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $stock;
    private $oferta;
    private $fecha;
    private $imagen;
    private $activo;
    private $db;

    public function __construct() {
        // Use existing Database class from app/core
        // Note: Database class must be loaded by autoloader or required
        $db = new Database();
        $this->db = new DBAdapter($db->getConnection());
    }

    // Setters
    function setId($id) { $this->id = $id; }
    function setCategoria_id($categoria_id) { $this->categoria_id = $categoria_id; }
    function setNombre($nombre) { $this->nombre = $this->db->real_escape_string($nombre); }
    function setDescripcion($descripcion) { $this->descripcion = $this->db->real_escape_string($descripcion); }
    // Note: Schema uses precio_venta. Mapping precio -> precio_venta
    function setPrecio($precio) { $this->precio = $this->db->real_escape_string($precio); }
    function setStock($stock) { $this->stock = $this->db->real_escape_string($stock); }
    function setOferta($oferta) { $this->oferta = $this->db->real_escape_string($oferta); }
    function setFecha($fecha) { $this->fecha = $fecha; }
    function setImagen($imagen) { $this->imagen = $imagen; }
    function setActivo($activo) { $this->activo = $activo; }

    // Getters
    function getId() { return $this->id; }
    function getNombre() { return $this->nombre; }
    function getPrecio() { return $this->precio; }
    function getStock() { return $this->stock; }
    function getCategoria_id() { return $this->categoria_id; }
    function getDescripcion() { return $this->descripcion; }
    function getImagen() { return $this->imagen; }
    function getActivo() { return $this->activo; }
    function getOferta() { return $this->oferta; }

    public function getAll() {
        return $this->db->query("SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p ORDER BY p.id DESC");
    }

    public function getOne(){
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p WHERE p.id=?";
        $res = $this->db->query($sql, [$this->id]);
        return $res ? $res->fetch_object() : null;
    }

    public function getByIds($ids_array){
        // Ensure ids are integers to prevent injection
        $ids = array_map('intval', $ids_array);
        $ids_string = implode(",", $ids);
        if(empty($ids_string)) return false;
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p WHERE p.id IN ($ids_string) AND p.activo = 1";
        return $this->db->query($sql);
    }

    // Obtener tallas, stocks (Ignorando precio por variante por ahora, usando precio base)
    public function getStocksTallas(){
        // Mapping: productos_tallas -> producto_variantes
        $sql = "SELECT talla, stock FROM producto_variantes WHERE producto_id=?";
        $result = $this->db->query($sql, [$this->id]);
        
        $data = [];
        if($result){
            while($row = $result->fetch_object()){
                $data[$row->talla] = [
                    'stock' => $row->stock,
                    'precio' => $this->precio // Fallback to base price
                ];
            }
        }
        return $data; 
    }

    // Obtener datos específicos de una talla (Para el carrito)
    public function getInfoByTalla($talla){
        $sql = "SELECT stock FROM producto_variantes WHERE producto_id=? AND talla=?";
        $result = $this->db->query($sql, [$this->id, $talla]);
        
        if($result && $result->num_rows > 0){
            $obj = $result->fetch_object();
            $obj->precio = $this->precio; // Add base price manually
            return $obj;
        } 
        return false;
    }

    public function getImages(){
        $sql = "SELECT * FROM imagenes WHERE producto_id=?";
        return $this->db->query($sql, [$this->id]);
    }

    public function getRandom($limit) {
        $limit = (int)$limit;
        return $this->db->query("SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p WHERE p.activo = 1 ORDER BY RAND() LIMIT $limit");
    }

    public function getOfertas($limit = 3){
        // Now utilizing the 'oferta' column
        $limit = (int)$limit;
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p WHERE p.activo = 1 AND p.oferta = 'SI' LIMIT $limit";
        return $this->db->query($sql);
    }
    
    public function getDestacados($limit = 4){
        // Devuelve productos elegidos explícitamente por el admin para destacar en la web.
        $limit = (int)$limit;
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p WHERE p.activo = 1 AND p.destacado_web = 1 ORDER BY p.id DESC LIMIT $limit";
        return $this->db->query($sql);
    }

    public function getCount($min = null, $max = null, $categoria_id = null){
        $where = " WHERE activo = 1 ";
        $params = [];
        if($min != null && $min > 0) { $where .= " AND precio_venta >= ? "; $params[] = $min; }
        if($max != null && $max > 0) { $where .= " AND precio_venta <= ? "; $params[] = $max; }
        if($categoria_id != null && $categoria_id > 0) { $where .= " AND categoria_id = ? "; $params[] = $categoria_id; }
        $sql = "SELECT COUNT(id) as 'total' FROM productos $where";
        $result = $this->db->query($sql, $params);
        return $result->fetch_object()->total;
    }

    public function getPaginated($limit, $offset, $min = null, $max = null, $sort = 'new', $categoria_id = null){
        $where = " WHERE p.activo = 1 ";
        $params = [];
        if($min != null && $min > 0) { $where .= " AND p.precio_venta >= ? "; $params[] = $min; }
        if($max != null && $max > 0) { $where .= " AND p.precio_venta <= ? "; $params[] = $max; }
        if($categoria_id != null && $categoria_id > 0) { $where .= " AND p.categoria_id = ? "; $params[] = $categoria_id; }
        
        $orderBy = " ORDER BY p.id DESC ";
        if($sort == 'price_asc') $orderBy = " ORDER BY p.precio_venta ASC ";
        elseif($sort == 'price_desc') $orderBy = " ORDER BY p.precio_venta DESC ";
        elseif($sort == 'name_asc') $orderBy = " ORDER BY p.nombre ASC ";

        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p $where $orderBy LIMIT $offset, $limit";
        return $this->db->query($sql, $params);
    }

    public function getAllCategory(){
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock, c.nombre AS 'catnombre' FROM productos p "
             . "INNER JOIN categorias c ON c.id = p.categoria_id "
             . "WHERE p.categoria_id = ? AND p.activo = 1 "
             . "ORDER BY p.id DESC";
        return $this->db->query($sql, [$this->categoria_id]);
    }

    public function busqueda($texto){
        $sql = "SELECT p.*, p.precio_venta as precio, (SELECT SUM(stock) FROM producto_variantes WHERE producto_id = p.id) as stock FROM productos p WHERE p.nombre LIKE ? AND p.activo = 1 ORDER BY p.id DESC";
        return $this->db->query($sql, ["%$texto%"]);
    }
}
