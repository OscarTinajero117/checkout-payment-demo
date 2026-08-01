<?php

require __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// SDK de Mercado Pago
use MercadoPago\MercadoPagoConfig;
// Agrega credenciales desde .env
MercadoPagoConfig::setAccessToken($_ENV['MP_ACCESS_TOKEN']);

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// El enrutamiento de archivos estáticos (css, js, img) es manejado por Apache a través de .htaccess
switch($path){
    case '':
    case '/':
        require __DIR__ . '/checkout.php';
        break;
    
    case '/create_preference':
        header('Content-Type: application/json');
        
        try {
            $json = file_get_contents("php://input");
            $data = json_decode($json);

            // Usamos variables superglobales para construir la URL base dinámica
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $host = $_SERVER['HTTP_HOST'];
            $base_url = $protocol . "://" . $host;

            $client = new \MercadoPago\Client\Preference\PreferenceClient();
            
            $preference_data = [
                "items" => [
                    [
                        "id" => "item-ID-1234",
                        "title" => $data->description,
                        "quantity" => (int)$data->quantity,
                        "unit_price" => (float)$data->price
                    ]
                ],
                "back_urls" => [
                    "success" => $base_url . "/feedback",
                    "failure" => $base_url . "/feedback", 
                    "pending" => $base_url . "/feedback"
                ]
            ];

            // Mercado Pago's API rejects 'localhost' as a valid URL for auto_return.
            // We only add it if we are on a real domain or using ngrok.
            if (!str_contains($host, 'localhost') && !str_contains($host, '127.0.0.1')) {
                $preference_data["auto_return"] = "approved";
            }

            $preference = $client->create($preference_data);

            echo json_encode([
                'id' => $preference->id
            ]); 
        } catch (\MercadoPago\Exceptions\MPApiException $e) {
            http_response_code($e->getApiResponse()->getStatusCode());
            echo json_encode([
                "error" => "API Exception",
                "message" => $e->getMessage(),
                "content" => $e->getApiResponse()->getContent()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "error" => "General Exception",
                "message" => $e->getMessage()
            ]);
        }
        break;        
    
    case '/feedback':
        header('Content-Type: application/json');
        $respuesta = array(
            'Payment' => $_GET['payment_id'] ?? null,
            'Status' => $_GET['status'] ?? null,
            'MerchantOrder' => $_GET['merchant_order_id'] ?? null        
        ); 
        echo json_encode($respuesta);
        break;
    
    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
