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

            // Usar BASE_URL desde .env si existe, sino usar el host de la petición
            if (!empty($_ENV['BASE_URL'])) {
                $base_url = rtrim($_ENV['BASE_URL'], '/');
            } else {
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                $host = $_SERVER['HTTP_HOST'];
                $base_url = $protocol . "://" . $host;
            }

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
                "notification_url" => $base_url . "/webhook",
                "payment_methods" => [
                    "excluded_payment_methods" => [
                        [
                            "id" => "visa"
                        ]
                    ],
                    "installments" => 6
                ],
                "external_reference" => $_ENV['MP_EXTERNAL_REFERENCE'] ?? "tu-correo@ejemplo.com"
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
        $paymentId = $_GET['payment_id'] ?? 'null';
        $status = $_GET['status'] ?? 'null';
        $merchantOrder = $_GET['merchant_order_id'] ?? 'null';
        $externalRef = $_GET['external_reference'] ?? 'null';

        // Determinar el mensaje según el status
        if ($status === 'approved') {
            $titulo = "¡Pago Aprobado!";
            $mensaje = "Tu pago se procesó con éxito.";
            $clase = "text-success";
        } elseif ($status === 'pending' || $status === 'in_process') {
            $titulo = "Pago Pendiente";
            $mensaje = "Tu pago está siendo procesado.";
            $clase = "text-warning";
        } else {
            $titulo = "Pago Fallido o Cancelado";
            $mensaje = "El pago no pudo procesarse o fue cancelado.";
            $clase = "text-danger";
        }

        // Mostrar HTML amigable en lugar de JSON
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Estado del Pago</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body class='bg-light d-flex align-items-center justify-content-center' style='height: 100vh;'>
            <div class='card shadow p-4 text-center' style='max-width: 500px; width: 100%;'>
                <h1 class='$clase mb-3'>$titulo</h1>
                <p class='fs-5 text-muted'>$mensaje</p>
                <hr>
                <div class='text-start mb-3'>
                    <p><strong>ID de Pago:</strong> $paymentId</p>
                    <p><strong>Estado:</strong> $status</p>
                    <p><strong>Orden Merchant:</strong> $merchantOrder</p>
                    <p><strong>Referencia:</strong> $externalRef</p>
                </div>
                <a href='/' class='btn btn-primary w-100'>Volver a la Tienda</a>
            </div>
        </body>
        </html>";
        break;
    
    case '/webhook':
        // Obtener headers de la solicitud
        $xSignature = $_SERVER['HTTP_X_SIGNATURE'] ?? '';
        $xRequestId = $_SERVER['HTTP_X_REQUEST_ID'] ?? '';
        
        // PHP convierte "data.id" en "data_id" en la variable $_GET
        $dataID = $_GET['data_id'] ?? '';
        
        // Secret configurado en el panel y en el archivo .env
        $secret = $_ENV['WEBHOOK_TOKEN'] ?? '';
        
        $topic = $_GET['topic'] ?? '';
        if ($topic === 'merchant_order') {
            // Las notificaciones de merchant_order (IPN) no siempre traen el formato v2 con data.id
            // Simplemente devolvemos 200 para que MercadoPago deje de reintentar.
            http_response_code(200);
            echo "OK";
            exit;
        }

        try {
            // Validar firma si el token existe
            if (!empty($secret) && !empty($xSignature)) {
                \MercadoPago\Webhook\WebhookSignatureValidator::validate(
                    $xSignature,
                    $xRequestId,
                    $dataID,
                    $secret
                );
            }
            
            // Retornar código HTTP 200 para confirmar la recepción
            http_response_code(200);
            echo "OK";
            
            /*
            // (Opcional) Lógica para procesar el pago:
            $type = $_GET['type'] ?? '';
            if ($type === 'payment' && !empty($dataID)) {
                $paymentClient = new \MercadoPago\Client\Payment\PaymentClient();
                $payment = $paymentClient->get($dataID);
                // Log o actualización en la DB...
            }
            */

        } catch (\MercadoPago\Exceptions\InvalidWebhookSignatureException $e) {
            http_response_code(401);
            echo "Firma de Webhook inválida";
        } catch (\Exception $e) {
            http_response_code(500);
            echo "Error interno: " . $e->getMessage();
        }
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
