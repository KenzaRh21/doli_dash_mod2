<?php
// C:\xampp\htdocs\doli\htdocs\custom\ai_scoring\test_api.php
$response = @file_get_contents('http://localhost:5000/api/scoring/health');
if ($response) {
    echo "<h2 style='color:green'>✅ API accessible !</h2>";
    echo "<pre>" . json_encode(json_decode($response), JSON_PRETTY_PRINT) . "</pre>";
} else {
    echo "<h2 style='color:red'>❌ API inaccessible</h2>";
    echo "<p>Vérifiez que scoring_api.py tourne sur le port 5000</p>";
    // Diagnostic
    $err = error_get_last();
    echo "<pre>" . print_r($err, true) . "</pre>";
}
?>