<?php
// Copiez ce fichier dans C:\xampp\htdocs\doli\htdocs\custom\ai_scoring\test_api.php
// Puis ouvrez : http://localhost/doli/htdocs/custom/ai_scoring/test_api.php

echo "<h2>Diagnostic Flask API</h2>";

// Test 1 : allow_url_fopen
echo "<p><b>allow_url_fopen :</b> " . (ini_get('allow_url_fopen') ? '✅ ON' : '❌ OFF — activer dans php.ini') . "</p>";

// Test 2 : cURL disponible
echo "<p><b>cURL :</b> " . (function_exists('curl_init') ? '✅ disponible' : '❌ non disponible') . "</p>";

// Test 3 : file_get_contents sur 127.0.0.1
echo "<hr><h3>Test file_get_contents → 127.0.0.1:5000</h3>";
$ctx = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
$r = @file_get_contents('http://127.0.0.1:5000/api/scoring/health', false, $ctx);
if ($r !== false) {
    echo "<p style='color:green'>✅ Succès : " . htmlspecialchars($r) . "</p>";
} else {
    $err = error_get_last();
    echo "<p style='color:red'>❌ Échec : " . htmlspecialchars($err['message'] ?? 'erreur inconnue') . "</p>";
}

// Test 4 : cURL sur 127.0.0.1
echo "<h3>Test cURL → 127.0.0.1:5000</h3>";
if (function_exists('curl_init')) {
    $ch = curl_init('http://127.0.0.1:5000/api/scoring/health');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $r2 = curl_exec($ch);
    $err2 = curl_error($ch);
    curl_close($ch);
    if ($r2 !== false && $r2 !== '') {
        echo "<p style='color:green'>✅ cURL OK : " . htmlspecialchars($r2) . "</p>";
    } else {
        echo "<p style='color:red'>❌ cURL échec : " . htmlspecialchars($err2) . "</p>";
    }
} else {
    echo "<p style='color:orange'>⚠ cURL non disponible</p>";
}

// Test 5 : file_get_contents sur localhost
echo "<h3>Test file_get_contents → localhost:5000</h3>";
$r3 = @file_get_contents('http://localhost:5000/api/scoring/health', false, $ctx);
if ($r3 !== false) {
    echo "<p style='color:green'>✅ Succès : " . htmlspecialchars($r3) . "</p>";
} else {
    $err3 = error_get_last();
    echo "<p style='color:red'>❌ Échec : " . htmlspecialchars($err3['message'] ?? 'erreur inconnue') . "</p>";
}
?>