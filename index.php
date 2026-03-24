<?php
require_once dirname(__FILE__).'/../../main.inc.php';
llxHeader('', 'Scoring IA — Crédit Risk');

// ── Appel API Flask via cURL (plus fiable que file_get_contents sous XAMPP) ──
function call_flask_api($url) {
    if (!function_exists('curl_init')) return false;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    ]);
    $response = curl_exec($ch);
    $err      = curl_error($ch);
    curl_close($ch);
    return ($response !== false && $response !== '') ? $response : false;
}

$response = call_flask_api('http://127.0.0.1:5000/api/scoring/dashboard');

if ($response === false) {
    $response = call_flask_api('http://localhost:5000/api/scoring/dashboard');
}

// Fallback file_get_contents si cURL absent
if ($response === false) {
    $ctx      = stream_context_create(['http' => ['timeout' => 20, 'ignore_errors' => true]]);
    $response = @file_get_contents('http://127.0.0.1:5000/api/scoring/dashboard', false, $ctx);
}

if (!$response) {
    $err = error_get_last();
    print '
    <div style="padding:60px 20px;text-align:center;font-family:system-ui,sans-serif;">
        <div style="display:inline-block;background:#fff;border:0.5px solid #e2e8f0;
                    border-left:3px solid #dc2626;border-radius:8px;
                    padding:32px 48px;max-width:560px;text-align:left;">
            <div style="font-size:13px;font-weight:500;color:#1e293b;margin-bottom:8px;">
                Service de scoring indisponible
            </div>
            <p style="color:#64748b;font-size:12px;line-height:1.6;margin:0 0 16px;">
                Lancez le serveur Flask avant d\'accéder au dashboard.
            </p>
            <code style="display:block;background:#f8fafc;color:#1d4ed8;border:0.5px solid #e2e8f0;
                         padding:10px 14px;border-radius:6px;font-size:12px;margin-bottom:12px;">
                python scoring_api.py
            </code>
            <p style="color:#94a3b8;font-size:11px;margin:0;">
                API attendue sur <strong style="color:#0e7490;">127.0.0.1:5000</strong>
                · cURL : ' . (function_exists('curl_init') ? '✅' : '❌ non disponible') . '
            </p>';
    if ($err && isset($err['message'])) {
        print '<details style="margin-top:10px;">
            <summary style="font-size:11px;color:#64748b;cursor:pointer;">Détail erreur</summary>
            <pre style="font-size:10px;color:#dc2626;background:#fef2f2;padding:8px;border-radius:4px;margin-top:6px;overflow:auto;">'
            . htmlspecialchars($err['message']) . '</pre></details>';
    }
    print '</div></div>';
    llxFooter();
    exit;
}

$json = json_decode($response, true);

if (!isset($json['data']) || $json['status'] !== 'ok') {
    print '<div style="padding:40px;font-family:system-ui,sans-serif;color:#dc2626;">
        Erreur API : ' . htmlspecialchars($json['message'] ?? 'Réponse invalide') . '
        <pre style="font-size:11px;color:#64748b;margin-top:8px;">' . htmlspecialchars(substr($response, 0, 500)) . '</pre>
    </div>';
    llxFooter();
    exit;
}

$data    = $json['data'];
$js_data = json_encode(
    $data,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE
);

$assets_dir = dirname(__FILE__).'/assets/';
$js_file    = '';
$css_file   = '';

if (is_dir($assets_dir)) {
    foreach (glob($assets_dir.'*.js') as $f) {
        if (strpos(basename($f), 'index-') === 0) { $js_file = basename($f); }
    }
    foreach (glob($assets_dir.'*.css') as $f) {
        if (strpos(basename($f), 'index-') === 0) { $css_file = basename($f); }
    }
}

$base_url = '/doli/htdocs/custom/ai_scoring/assets/';
?>

<?php if ($css_file): ?>
<link rel="stylesheet" href="<?= $base_url . $css_file ?>">
<?php endif; ?>

<style>
  #id-right,.id-right,div#id-right,.fiche,.fichecenter,div.fiche {
    margin:0!important;padding:0!important;width:100%!important;max-width:100%!important;
  }
  #id-container,.id-container { padding:0!important;margin:0!important; }
  .titre,h1.pagetitle,div.titre,.breadcrumbs,#breadcrumb,.breadcrumb { display:none!important; }
  #scoring-root { width:100%;margin:0;padding:0; }
</style>

<script>window.__D = <?= $js_data ?>;</script>
<div id="scoring-root"></div>

<?php if ($js_file): ?>
<script type="module" src="<?= $base_url . $js_file ?>"></script>
<?php else: ?>
<div style="padding:40px;text-align:center;font-family:system-ui,sans-serif;color:#64748b;">
    <p>Bundle React introuvable dans <code>custom/ai_scoring/assets/</code></p>
    <p style="font-size:12px;margin-top:8px;">
        <code>npm run build</code> puis copiez <code>dist/assets/</code> → <code>custom/ai_scoring/assets/</code>
    </p>
</div>
<?php endif; ?>

<?php llxFooter(); ?>