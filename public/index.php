<?php

require __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// SDK de Mercado Pago
use MercadoPago\MercadoPagoConfig;
// Agrega credenciales desde .env
MercadoPagoConfig::setAccessToken($_ENV['MP_ACCESS_TOKEN']);
if (isset($_ENV['MP_INTEGRATOR_ID'])) {
    MercadoPagoConfig::setIntegratorId($_ENV['MP_INTEGRATOR_ID']);
}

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
                        "id" => $data->id,
                        "title" => $data->title,
                        "description" => $data->description,
                        "picture_url" => $data->picture_url,
                        "quantity" => (int)$data->quantity,
                        "unit_price" => (float)$data->price
                    ]
                ],
                "back_urls" => [
                    "success" => $base_url . "/feedback",
                    "failure" => $base_url . "/feedback", 
                    "pending" => $base_url . "/feedback"
                ],
                "payment_methods" => [
                    "excluded_payment_methods" => [
                        [
                            "id" => "visa"
                        ]
                    ],
                    "installments" => 6
                ]
            ];

            // Configurar auto_return (Para que esto no dé error en MercadoPago, el host NO debe ser localhost,
            // se recomienda usar ngrok o un dominio público como se indica en la documentación oficial).
            $preference_data["auto_return"] = "approved";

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
