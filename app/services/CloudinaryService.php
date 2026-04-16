<?php
// app/services/CloudinaryService.php

class CloudinaryService {
    private $cloudName;
    private $apiKey;
    private $apiSecret;

    public function __construct() {
        $this->cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'] ?? '';
        $this->apiKey = $_ENV['CLOUDINARY_API_KEY'] ?? '';
        $this->apiSecret = $_ENV['CLOUDINARY_API_SECRET'] ?? '';
    }

    public function uploadImage($filePath) {
        $timestamp = time();
        $params = [
            'timestamp' => $timestamp,
            // 'folder' => 'productos', // Optional: organize in folder
        ];

        // Generate Signature
        // 1. Sort parameters by name
        ksort($params);
        // 2. Create string: key=value&key=value
        $stringToSign = "";
        foreach ($params as $key => $value) {
            $stringToSign .= "{$key}={$value}&";
        }
        // Remove trailing & and append API Secret
        $stringToSign = rtrim($stringToSign, '&');
        $stringToSign .= $this->apiSecret;
        
        // 3. SHA1
        $signature = sha1($stringToSign);

        // Prepare POST data
        $postFields = [
            'file' => new CURLFile($filePath),
            'api_key' => $this->apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
            // 'folder' => 'productos' 
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Disable SSL verify if local env has issues (common in Laragon/XAMPP)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200) {
            $data = json_decode($response, true);
            return $data['secure_url']; // Return the HTTPS URL
        } else {
            // Log error or return null
            error_log("Cloudinary Upload Error: " . $response);
            return null;
        }
    }
}
