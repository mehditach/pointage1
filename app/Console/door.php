
<?php

// ===============================
// Configuration API ZKBio
// ===============================
$api_base_url = "https://197.253.131.192:8098/api";
$endpoint = "/door/list";

// Token d'accès API
$access_token = "806218DFB7FCCB4887CC852ACF04E76FF178C0823C23119CDF34A53C84E7783C";

// Paramètres pagination
$pageNo   = 1;
$pageSize = 50;

// URL complète avec access_token (OBLIGATOIRE)
$url = $api_base_url . $endpoint
     . "?pageNo=" . $pageNo
     . "&pageSize=" . $pageSize
     . "&access_token=" . $access_token;

// ===============================
// Initialisation cURL
// ===============================
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false, // utile en local
    CURLOPT_SSL_VERIFYHOST => false
]);

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    die("Erreur cURL : " . curl_error($ch));
}

curl_close($ch);

// ===============================
// Décodage JSON
// ===============================
$result = json_decode($response, true);

// Vérification HTTP
if ($http_code != 200) {
    die("Erreur HTTP ($http_code) : $response");
}

// Vérification API
if (!isset($result['code']) || $result['code'] != 0) {
    die("Erreur API : " . ($result['message'] ?? 'Erreur inconnue'));
}

// ===============================
// Affichage des portes
// ===============================
echo "<pre>";

foreach ($result['data'] as $door) {

    echo "DOOR ID   : " . ($door['id'] ?? '') . PHP_EOL;
    echo "NAME      : " . ($door['name'] ?? '') . PHP_EOL;
    echo "DEVICE ID : " . ($door['deviceId'] ?? '') . PHP_EOL;
    echo "-----------------------------" . PHP_EOL;
}

echo "</pre>";
