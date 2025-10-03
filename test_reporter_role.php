<?php

/**
 * Test Script untuk Role Reporter
 * 
 * Jalankan script ini untuk test API endpoints
 * Pastikan server Laravel sudah berjalan (php artisan serve)
 */

// Base URL untuk API
$baseUrl = 'http://localhost:8000/api';

// Function untuk membuat HTTP request
function makeRequest($url, $method = 'GET', $data = null, $token = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

echo "=== Test Role Reporter ===\n\n";

// 1. Register reporter
echo "1. Register Reporter...\n";
$registerData = [
    'name' => 'John Reporter',
    'email' => 'reporter@test.com',
    'password' => 'password123',
    'role' => 'reporter'
];

$response = makeRequest($baseUrl . '/register', 'POST', $registerData);
echo "Status: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";

// 2. Login reporter
echo "2. Login Reporter...\n";
$loginData = [
    'email' => 'reporter@test.com',
    'password' => 'password123'
];

$response = makeRequest($baseUrl . '/login', 'POST', $loginData);
echo "Status: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";

if ($response['code'] === 200 && isset($response['body']['token'])) {
    $token = $response['body']['token'];
    $role = $response['body']['role'];
    
    echo "Token: " . $token . "\n";
    echo "Role: " . $role . "\n\n";
    
    // 3. Test reporter dashboard
    echo "3. Test Reporter Dashboard...\n";
    $response = makeRequest($baseUrl . '/reporter/dashboard', 'GET', null, $token);
    echo "Status: " . $response['code'] . "\n";
    echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";
    
    // 4. Test profile
    echo "4. Test Profile...\n";
    $response = makeRequest($baseUrl . '/profile', 'GET', null, $token);
    echo "Status: " . $response['code'] . "\n";
    echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";
    
    // 5. Create news
    echo "5. Create News...\n";
    $newsData = [
        'title' => 'Test News dari Reporter',
        'content' => 'Ini adalah berita test yang dibuat oleh reporter.',
        'category' => 'Teknologi'
    ];
    
    $response = makeRequest($baseUrl . '/news', 'POST', $newsData, $token);
    echo "Status: " . $response['code'] . "\n";
    echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";
    
    // 6. Test unauthorized access to admin dashboard
    echo "6. Test Unauthorized Access to Admin Dashboard...\n";
    $response = makeRequest($baseUrl . '/admin/dashboard', 'GET', null, $token);
    echo "Status: " . $response['code'] . "\n";
    echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";
    
} else {
    echo "Login gagal, tidak dapat melanjutkan test.\n";
}

echo "=== Test Selesai ===\n";


