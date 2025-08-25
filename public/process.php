<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

define('HUGGINGFACE_API_KEY', 'tu_api_key_aqui');
define('HUGGINGFACE_MODEL', 'google/vit-base-patch16-224'); // Modelo para clasificación de imágenes

if (!isset($_FILES['image']) || $_FILES['image']['error'] != UPLOAD_ERR_OK) {
    echo json_encode(['error' => 'No se ha subido ninguna imagen o ha ocurrido un error.']);
    exit;
}

$image_tmp_name = $_FILES['image']['tmp_name'];

// Lee el contenido del archivo
$image_data = file_get_contents($image_tmp_name);

// Endpoint de la API
$url = 'https://api-inference.huggingface.co/models/' . HUGGINGFACE_MODEL;

// Prepara la solicitud HTTP
$headers = [
    'Authorization: Bearer ' . HUGGINGFACE_API_KEY,
    'Content-Type: application/octet-stream',
];

// Configura la solicitud cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $image_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Ejecuta la solicitud
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

// Procesa la respuesta de la API
if ($http_code == 200 && $response) {
    $result = json_decode($response, true);
    if ($result) {
        echo json_encode($result);
    } else {
        echo json_encode(['error' => 'La respuesta de la API no es válida.']);
    }
} else {
    // Manejo de errores
    $error_message = "Error en la solicitud a la API. Código HTTP: {$http_code}.";
    if (!empty($curl_error)) {
        $error_message .= " Error cURL: {$curl_error}.";
    }
    // Intenta decodificar la respuesta para obtener más detalles si es posible
    $api_response_decoded = json_decode($response, true);
    if (isset($api_response_decoded['error'])) {
        $error_message .= " Detalles de la API: " . $api_response_decoded['error'];
    }
    echo json_encode(['error' => $error_message]);
}
?>