<?php
$email = $_GET['email'] ?? 'admin@ecobank.id';
$pass  = $_GET['pass']  ?? 'admin123';

$payload = json_encode(['email' => $email, 'password' => $pass]);

$ch = curl_init('http://localhost/ecobank/api/auth/login.php');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
]);
$res = curl_exec($ch);
curl_close($ch);

header('Content-Type: application/json');
echo $res;