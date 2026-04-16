<?php

class StoreApiController {

    public function getProductJson() {
        header('Content-Type: application/json');
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if(!$id) { echo json_encode(['success' => false]); exit; }

        $model = new StoreProduct();
        $model->setId($id);
        $pro = $model->getOne();
        if(!$pro) { echo json_encode(['success' => false]); exit; }

        // Tallas/variantes
        $tallas = [];
        $stocks_raw = $model->getStocksTallas();
        if(is_array($stocks_raw)) {
            foreach($stocks_raw as $talla => $data) {
                $tallas[] = ['talla' => $talla, 'stock' => (int)$data['stock']];
            }
        }

        // Imágenes adicionales
        $imagenes = [];
        $imgs_result = $model->getImages();
        if($imgs_result) {
            while($img = $imgs_result->fetch_object()) {
                $src = (strpos($img->imagen, 'http') === 0) ? $img->imagen : base_url . 'assets/img/' . $img->imagen;
                $imagenes[] = $src;
            }
        }

        // Imagen principal
        $img_principal = (strpos($pro->imagen ?? '', 'http') === 0)
            ? $pro->imagen
            : base_url . 'assets/img/' . ($pro->imagen ?? '');
        // Anteponer imagen principal si no está en la galería
        if(!empty($pro->imagen) && !in_array($img_principal, $imagenes)) {
            array_unshift($imagenes, $img_principal);
        }
        if(empty($imagenes)) $imagenes = [$img_principal];

        $precio = (float)($pro->precio ?? $pro->precio_venta ?? 0);
        $stock  = (int)($pro->stock ?? 0);

        echo json_encode([
            'success'          => true,
            'id'               => (int)$pro->id,
            'nombre'           => $pro->nombre ?? '',
            'descripcion'      => $pro->descripcion ?? '',
            'precio'           => $precio,
            'precio_formatted' => 'S/ ' . number_format($precio, 2),
            'stock'            => $stock,
            'imagen'           => $img_principal,
            'imagenes'         => $imagenes,
            'tallas'           => $tallas,
            'oferta'           => ($pro->oferta ?? '') === 'SI',
            'url'              => base_url . 'storeproduct/ver?id=' . (int)$pro->id,
        ]);
        exit;
    }


    public function consultadni() {
        header('Content-Type: application/json');
        
        $dni = $_GET['dni'] ?? '';
        if(strlen($dni) !== 8) {
            echo json_encode(['success' => false, 'message' => 'DNI inválido']);
            return;
        }

        $token = "47361858975f22a383c976f90de2a88726531773695f10c25047102f9da996a5";
        
        // ConsultasPeru uses POST with JSON body for DNI
        $url = "https://api.consultasperu.com/api/v1/query";
        $payload = json_encode([
            "token" => $token,
            "type_document" => "dni",
            "document_number" => $dni
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);
        
        if ($httpcode == 200 && isset($data['success']) && $data['success'] == true) {
            $nombre_completo = $data['data']['full_name'] ?? '';
            $nombres = $data['data']['name'] ?? '';
            $apellidos = $data['data']['surname'] ?? '';
            
            echo json_encode([
                'success' => true,
                'nombre_completo' => $nombre_completo,
                'nombres' => $nombres,
                'apellidos' => $apellidos
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'DNI no encontrado o error en la API',
                'api_response' => $data
            ]);
        }
    }
}