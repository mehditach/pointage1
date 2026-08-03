<?php
// fetch_from_camera.php - Gets plates from camera database

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Camera credentials
$camera_ip = '41.214.255.33:8081';
$username = 'admin';
$password = '123456';

// Get date range from request (optional)
$from_date = isset($_GET['from']) ? $_GET['from'] : date('Y-m-d', strtotime('-7 days'));
$to_date = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

// Build API URL to get results from camera
// ZKTeco cameras typically expose results via their web interface API
$api_url = "http://{$camera_ip}/cgi-bin/js/results.js?from={$from_date}&to={$to_date}";

// Alternative: Try to get XML/JSON export
$export_url = "http://{$camera_ip}/ISAPI/Traffic/channels/1/vehicleDetect/plates?format=json";

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

// Execute request
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Connection error: ' . curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

// Try to parse response
if ($http_code == 200) {
    // Try JSON first
    $data = json_decode($response, true);
    
    if (json_last_error() === JSON_ERROR_NONE) {
        echo json_encode([
            'status' => 'success',
            'data' => $data,
            'count' => count($data)
        ]);
    } else {
        // If not JSON, return raw response
        echo json_encode([
            'status' => 'success',
            'raw_data' => $response,
            'message' => 'Raw data from camera'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => "HTTP Error: {$http_code}",
        'response' => $response
    ]);
}
?>