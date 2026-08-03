
<?php

// ===============================
// Configuration API ZKBio
// ===============================
$api_base_url = "https://197.253.131.192:8098/api";
$endpoint = "/device/accList";

// Token API
$access_token = "806218DFB7FCCB4887CC852ACF04E76FF178C0823C23119CDF34A53C84E7783C";

// Pagination
$pageNo = 1;
$pageSize = 50;

// URL avec access_token (IMPORTANT)
$url = $api_base_url . $endpoint
     . "?pageNo=" . $pageNo
     . "&pageSize=" . $pageSize
     . "&access_token=" . $access_token;

// ===============================
// cURL
// ===============================
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    die("Erreur cURL : " . curl_error($ch));
}

curl_close($ch);

// ===============================
// JSON
// ===============================
$result = json_decode($response, true);

if ($http_code != 200 || !isset($result['code'])) {
    die("Erreur HTTP ($http_code) : $response");
}

if ($result['code'] != 0) {
    die("Erreur API : " . ($result['message'] ?? 'Erreur inconnue'));
}

// ===============================
// Affichage TOUS les devices
// ===============================
echo "<pre>";

foreach ($result['data'] as $device) {

    echo "ID     : " . ($device['id'] ?? '') . PHP_EOL;
    echo "SN     : " . ($device['sn'] ?? '') . PHP_EOL;
    echo "NAME   : " . ($device['name'] ?? '') . PHP_EOL;
    echo "TYPE   : " . ($device['type'] ?? '') . PHP_EOL;
    echo "MODULE : " . ($device['module'] ?? '') . PHP_EOL;
    echo "----------------------------" . PHP_EOL;
}

echo "</pre>";
