<?php

/**
 * Debug Script untuk Test Login
 */

$baseUrl = 'http://127.0.0.1:8000/api';

function makeRequest($url, $method = 'GET', $data = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => json_decode($response, true),
        'error' => $error,
        'raw' => $response
    ];
}

echo "=== DEBUG LOGIN ISSUE ===\n\n";

// Test 1: Check if server is running
echo "1. Testing server connection...\n";
$response = makeRequest($baseUrl . '/news');
echo "   Status: " . $response['code'] . "\n";
echo "   Error: " . ($response['error'] ?: 'None') . "\n";
echo "   Response: " . substr($response['raw'], 0, 100) . "...\n\n";

// Test 2: Try to register a test user
echo "2. Testing registration...\n";
$registerData = [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => 'password123',
    'role' => 'admin'
];

$response = makeRequest($baseUrl . '/register', 'POST', $registerData);
echo "   Status: " . $response['code'] . "\n";
echo "   Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";

// Test 3: Try to login
echo "3. Testing login...\n";
$loginData = [
    'email' => 'test@example.com',
    'password' => 'password123'
];

$response = makeRequest($baseUrl . '/login', 'POST', $loginData);
echo "   Status: " . $response['code'] . "\n";
echo "   Response: " . json_encode($response['body'], JSON_PRETTY_PRINT) . "\n\n";

// Test 4: Check database
echo "4. Testing database connection...\n";
$response = makeRequest($baseUrl . '/news');
if ($response['code'] === 200) {
    echo "   ✅ Database connection OK\n";
} else {
    echo "   ❌ Database connection failed\n";
}

echo "\n=== DEBUG COMPLETE ===\n";
