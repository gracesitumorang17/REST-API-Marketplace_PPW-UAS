<?php

// Test Authentication Script
// Jalankan: php test_auth.php

$baseUrl = 'http://127.0.0.1:8000/api';

// 1. LOGIN
echo "=== TESTING LOGIN ===\n";
$loginData = [
    'email' => 'test@example.com',
    'password' => 'password'
];

$ch = curl_init($baseUrl . '/login');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status Code: $httpCode\n";
echo "Response: $response\n\n";

$loginResponse = json_decode($response, true);

if (isset($loginResponse['access_token'])) {
    $token = $loginResponse['access_token'];
    echo "Token berhasil didapat!\n";
    echo "Token: $token\n\n";
    
    // 2. TEST LOGOUT
    echo "=== TESTING LOGOUT ===\n";
    $ch = curl_init($baseUrl . '/logout');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    $logoutResponse = curl_exec($ch);
    $logoutHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "Status Code: $logoutHttpCode\n";
    echo "Response: $logoutResponse\n\n";
    
    if ($logoutHttpCode == 200) {
        echo "✅ LOGOUT BERHASIL!\n";
    } else {
        echo "❌ LOGOUT GAGAL!\n";
    }
} else {
    echo "❌ Login gagal, tidak dapat token!\n";
}
