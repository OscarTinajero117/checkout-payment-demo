<?php
require __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use MercadoPago\MercadoPagoConfig;
MercadoPagoConfig::setAccessToken($_ENV['MP_ACCESS_TOKEN']);
if (isset($_ENV['MP_INTEGRATOR_ID'])) {
    MercadoPagoConfig::setIntegratorId($_ENV['MP_INTEGRATOR_ID']);
}

$client = new \MercadoPago\Client\Preference\PreferenceClient();
try {
    $preference = $client->create([
        "items" => [
            [
                "id" => "item-ID-1234",
                "title" => "Some book",
                "quantity" => 1,
                "unit_price" => 10.0
            ]
        ],
        "back_urls" => array(
            "success" => "http://127.0.0.1:8080/feedback",
            "failure" => "http://127.0.0.1:8080/feedback",
            "pending" => "http://127.0.0.1:8080/feedback"
        ),
        "auto_return" => "approved"
    ]);
    echo "Success! ID: " . $preference->id;
} catch (\MercadoPago\Exceptions\MPApiException $e) {
    echo "API Error:\n";
    print_r($e->getApiResponse()->getContent());
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
