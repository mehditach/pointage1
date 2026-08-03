<?php
// get_plates.php - Extract plates from camera web interface

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$camera_ip = '41.214.255.33:8080'; // Changed back to 8080
$username = 'admin';
$password = '123456';

// Default dates - from January 1, 2026 to today
$from_date = isset($_GET['from']) ? $_GET['from'] : '2026-01-01';
$to_date = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

// URL encode dates properly (replace spaces with %20)
$from_datetime = urlencode($from_date . ' 00:00:00');
$to_datetime = urlencode($to_date . ' 23:59:59');

$attempts = [];

// Approach 1: Try export endpoint with JSON
$export_url = "http://{$camera_ip}/cgi-bin/export.cgi?action=getResults&from={$from_datetime}&to={$to_datetime}&format=json";
$result1 = test_url($export_url, $username, $password);
$attempts[] = ['url' => $export_url, 'code' => $result1['code'], 'response_length' => strlen($result1['data'])];

if ($result1['code'] == 200 && !empty($result1['data'])) {
    $data = json_decode($result1['data'], true);
    if (json_last_error() === JSON_ERROR_NONE && !empty($data)) {
        echo json_encode(['status' => 'success', 'source' => 'export_cgi', 'data' => $data, 'count' => count($data)]);
        exit;
    }
}

// Approach 2: Try playback export
$export_url2 = "http://{$camera_ip}/playback/export?from={$from_date}&to={$to_date}&format=json";
$result2 = test_url($export_url2, $username, $password);
$attempts[] = ['url' => $export_url2, 'code' => $result2['code'], 'response_length' => strlen($result2['data'])];

if ($result2['code'] == 200 && !empty($result2['data'])) {
    $data = json_decode($result2['data'], true);
    if (json_last_error() === JSON_ERROR_NONE && !empty($data)) {
        echo json_encode(['status' => 'success', 'source' => 'playback_export', 'data' => $data, 'count' => count($data)]);
        exit;
    }
}

// Approach 3: Try results endpoint without spaces
$results_url = "http://{$camera_ip}/cgi-bin/results.cgi?from={$from_date}&to={$to_date}";
$result3 = test_url($results_url, $username, $password);
$attempts[] = ['url' => $results_url, 'code' => $result3['code'], 'response_length' => strlen($result3['data'])];

if ($result3['code'] == 200 && !empty($result3['data'])) {
    $data = json_decode($result3['data'], true);
    if (json_last_error() === JSON_ERROR_NONE && !empty($data)) {
        echo json_encode(['status' => 'success', 'source' => 'results_cgi', 'data' => $data, 'count' => count($data)]);
        exit;
    }
}

// Approach 4: Try API endpoint
$api_url = "http://{$camera_ip}/api/results?from={$from_date}&to={$to_date}";
$result4 = test_url($api_url, $username, $password);
$attempts[] = ['url' => $api_url, 'code' => $result4['code'], 'response_length' => strlen($result4['data'])];

if ($result4['code'] == 200 && !empty($result4['data'])) {
    $data = json_decode($result4['data'], true);
    if (json_last_error() === JSON_ERROR_NONE && !empty($data)) {
        echo json_encode(['status' => 'success', 'source' => 'api_results', 'data' => $data, 'count' => count($data)]);
        exit;
    }
}

// Approach 5: Try GET request to main results page (scraping approach)
$main_url = "http://{$camera_ip}/";
$result5 = test_url($main_url, $username, $password);
$attempts[] = ['url' => $main_url, 'code' => $result5['code'], 'response_length' => strlen($result5['data'])];

// Approach 6: Try accessing data files directly
$data_url = "http://{$camera_ip}/data/plates.json";
$result6 = test_url($data_url, $username, $password);
$attempts[] = ['url' => $data_url, 'code' => $result6['code'], 'response_length' => strlen($result6['data'])];

if ($result6['code'] == 200 && !empty($result6['data'])) {
    $data = json_decode($result6['data'], true);
    if (json_last_error() === JSON_ERROR_NONE && !empty($data)) {
        echo json_encode(['status' => 'success', 'source' => 'data_json', 'data' => $data, 'count' => count($data)]);
        exit;
    }
}

// Approach 7: Try CSV format
$csv_url = "http://{$camera_ip}/cgi-bin/export.cgi?action=getResults&from={$from_date}&to={$to_date}&format=csv";
$result7 = test_url($csv_url, $username, $password);
$attempts[] = ['url' => $csv_url, 'code' => $result7['code'], 'response_length' => strlen($result7['data'])];

if ($result7['code'] == 200 && !empty($result7['data']) && strlen($result7['data']) > 50) {
    // Try to parse CSV
    $lines = explode("\n", $result7['data']);
    if (count($lines) > 1) {
        echo json_encode([
            'status' => 'success', 
            'source' => 'csv_export', 
            'csv_data' => $result7['data'],
            'lines' => count($lines)
        ]);
        exit;
    }
}

// If nothing worked, return detailed debug info
echo json_encode([
    'status' => 'error',
    'message' => 'Could not retrieve data from camera',
    'from_date' => $from_date,
    'to_date' => $to_date,
    'attempts' => $attempts,
    'debug' => [
        'approach_1_preview' => substr($result1['data'], 0, 500),
        'approach_2_preview' => substr($result2['data'], 0, 500),
        'approach_3_preview' => substr($result3['data'], 0, 500),
        'approach_4_preview' => substr($result4['data'], 0, 500),
        'approach_5_preview' => substr($result5['data'], 0, 500),
        'approach_6_preview' => substr($result6['data'], 0, 500),
        'approach_7_preview' => substr($result7['data'], 0, 500)
    ]
]);

function test_url($url, $user, $pass) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_USERPWD, "$user:$pass");
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/91.0');
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return ['code' => 0, 'data' => $error];
    }
    
    curl_close($ch);
    return ['code' => $http_code, 'data' => $response];
}
?>