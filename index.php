<?php
// C:\xampp\htdocs\doli\htdocs\custom\ai_scoring\index.php
require_once dirname(__FILE__).'/../../main.inc.php';
llxHeader('', 'CréditIQ — Scoring IA Credit Risk');

// ── Appel API Flask ──
$api_url  = 'http://localhost:5000/api/scoring/dashboard';
$response = @file_get_contents($api_url);

if (!$response) {
    print '
    <div style="padding:60px 20px; text-align:center; font-family:sans-serif;">
        <div style="display:inline-block; background:#1E293B; border-left:4px solid #F43F5E;
                    border-radius:8px; padding:32px 48px; max-width:480px;">
            <div style="font-size:48px; margin-bottom:16px;">&#9888;&#65039;</div>
            <h2 style="color:#F1F5F9; margin:0 0 12px; font-size:18px;">Service de scoring indisponible</h2>
            <p style="color:#94A3B8; font-size:14px; line-height:1.6; margin:0 0 20px;">
                Lancez le serveur Flask avant d\'accéder au dashboard.
            </p>
            <code style="display:block; background:#0F172A; color:#10B981;
                         padding:12px 16px; border-radius:6px; font-size:13px;">
                python scoring_api.py
            </code>
            <p style="color:#64748B; font-size:12px; margin-top:12px;">
                API attendue sur <strong style="color:#06B6D4;">localhost:5000</strong>
            </p>
        </div>
    </div>';
    llxFooter();
    exit;
}

$json    = json_decode($response, true);
$json    = json_decode($response, true);
// DEBUG TEMPORAIRE
echo '<!-- JSON keys: ' . implode(', ', array_keys($json)) . ' -->';
echo '<!-- DATA keys: ' . implode(', ', array_keys($json['data'] ?? [])) . ' -->';
$data    = $json['data'];
$js_data = json_encode(
    $data,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE
);

// ── Trouver le nom du bundle Vite (hash dans le nom de fichier) ──
$assets_dir = dirname(__FILE__).'/assets/';
$js_file    = '';
$css_file   = '';

if (is_dir($assets_dir)) {
    foreach (glob($assets_dir.'*.js') as $f) {
        // On prend le fichier JS principal (index-XXXXX.js)
        if (strpos(basename($f), 'index-') === 0) {
            $js_file = basename($f);
        }
    }
    foreach (glob($assets_dir.'*.css') as $f) {
        if (strpos(basename($f), 'index-') === 0) {
            $css_file = basename($f);
        }
    }
}

$base_url = '/doli/htdocs/custom/ai_scoring/assets/';
?>

<?php if ($css_file): ?>
<link rel="stylesheet" href="<?= $base_url . $css_file ?>">
<?php endif; ?>
<style>
  /* Conteneur principal Dolibarr */
  #id-right,
  .id-right,
  div#id-right,
  .fiche,
  .fichecenter,
  div.fiche {
    margin: 0 !important;
    padding: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
  }

  /* Wrapper global de la page */
  #id-container,
  .id-container {
    padding: 0 !important;
    margin: 0 !important;
  }

  /* Titre de page llxHeader */
  .titre,
  h1.pagetitle,
  div.titre {
    display: none !important;
  }

  /* Breadcrumb éventuel */
  .breadcrumbs,
  #breadcrumb,
  .breadcrumb {
    display: none !important;
  }

  /* Le mount point prend toute la place */
  #creditiq-root {
    width: 100%;
    margin: 0;
    padding: 0;
  }
</style>
<!-- Données injectées par PHP avant le bundle React -->
<script>
  window.__D = <?= $js_data ?>;
</script>

<!-- Mount point React -->
<div id="creditiq-root"></div>

<?php if ($js_file): ?>
<script type="module" src="<?= $base_url . $js_file ?>"></script>
<?php else: ?>
<div style="padding:40px; text-align:center; font-family:sans-serif; color:#64748B;">
    <p>&#9888; Bundle React introuvable dans <code>custom/ai_scoring/assets/</code></p>
    <p style="margin-top:8px; font-size:13px;">
        Compilez d'abord le projet Vite :<br>
        <code style="background:#F1F5F9; padding:4px 8px; border-radius:4px;">npm run build</code><br>
        puis copiez le contenu de <code>dist/assets/</code> dans <code>custom/ai_scoring/assets/</code>
    </p>
</div>
<?php endif; ?>

<?php llxFooter(); ?>