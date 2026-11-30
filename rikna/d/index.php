<?php
/*
 * Link koji Rikna deli u porukama, sa svojom slikom: /rikna/d/?k=<oznaka>.
 *
 * Aplikacija pri deljenju „u poruci" uslika karticu (recenziju, policu, bedž)
 * položeno, 1200 × 630, i otpremi je na server kao <oznaka>.jpg. Viber, WhatsApp
 * i Messenger čitaju samo oznake og: ispod i od njih prave pregled linka – zato
 * ovde og:image pokazuje baš tu sliku. Ako slike nema (pogrešna oznaka ili je
 * prošlo 90 dana), ide opšta slika Rikne, kao na /rikna/app/.
 *
 * Čovek koji dodirne link odmah ide u svoju prodavnicu, isto kao sa /rikna/app/.
 */

$opsta = 'https://bookmarkstudio.rs/assets/rikna/og-rikna-app.png';
$slika = $opsta;
$adresa = 'https://bookmarkstudio.rs/rikna/app/';

$k = isset($_GET['k']) ? (string) $_GET['k'] : '';
if (preg_match('/^[a-z0-9]{16}$/', $k)) {
    // Kratka provera da slika postoji, preko servera na istoj mašini.
    $kontekst = stream_context_create(['http' => ['method' => 'HEAD', 'timeout' => 1.5, 'ignore_errors' => true]]);
    @file_get_contents('http://127.0.0.1:8000/storage/v1/object/public/deljenje/' . $k . '.jpg', false, $kontekst);
    $status = isset($http_response_header[0]) ? $http_response_header[0] : '';
    if (preg_match('/\s200\s/', $status . ' ')) {
        $slika = 'https://api.bookmarkstudio.rs/storage/v1/object/public/deljenje/' . $k . '.jpg';
        $adresa = 'https://bookmarkstudio.rs/rikna/d/?k=' . $k;
    }
}
$slika = htmlspecialchars($slika, ENT_QUOTES);
$adresa = htmlspecialchars($adresa, ENT_QUOTES);
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="sr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Rikna – preuzmi aplikaciju</title>
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Rikna">
  <meta property="og:locale" content="sr_RS">
  <meta property="og:title" content="Rikna – tvoja polica, tvoje navike, tvoja zajednica">
  <meta property="og:description" content="Beleži šta čitaš, složi svoju policu i prati šta čitaju prijatelji. Besplatno za Android i iPhone.">
  <meta property="og:url" content="<?= $adresa ?>">
  <meta property="og:image" content="<?= $slika ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Rikna – tvoja polica, tvoje navike, tvoja zajednica">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="robots" content="noindex">
  <link rel="icon" href="../../assets/rikna/ikona-64.png" type="image/png">
  <script>
    (function () {
      var PLAY = 'https://play.google.com/store/apps/details?id=rs.rikna.app';
      var APP_STORE = 'https://apps.apple.com/app/id6837666809';
      var ua = navigator.userAgent || '';
      // iPad se od iPadOS 13 predstavlja kao Mac, ali ima ekran na dodir.
      var ipad = /Macintosh/.test(ua) && navigator.maxTouchPoints > 1;
      if (/Android/i.test(ua)) location.replace(PLAY);
      else if (/iPhone|iPad|iPod/i.test(ua) || ipad) location.replace(APP_STORE);
    })();
  </script>
  <style>
    :root { color-scheme: light; }
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #F6EEDC; color: #2A1D21;
      font: 16px/1.5 Georgia, 'Times New Roman', serif; text-align: center; padding: 24px; box-sizing: border-box; }
    img.slika { width: 100%; max-width: 480px; border-radius: 12px; }
    img.ikona { width: 96px; height: 96px; border-radius: 22px; }
    h1 { font-size: 30px; margin: 16px 0 6px; color: #8B2B2B; }
    p { margin: 0 0 22px; color: #6B5A5E; }
    .dugmad { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    a { font-family: system-ui, -apple-system, sans-serif; font-weight: 600; text-decoration: none; padding: 12px 22px;
      border-radius: 999px; border: 1.5px solid #8B2B2B; color: #8B2B2B; }
    a.glavno { background: #8B2B2B; color: #fff; }
  </style>
</head>
<body>
  <main>
    <?php if ($slika !== htmlspecialchars($opsta, ENT_QUOTES)): ?>
      <img class="slika" src="<?= $slika ?>" alt="">
    <?php else: ?>
      <img class="ikona" src="../../assets/rikna/ikona-192.png" alt="">
    <?php endif; ?>
    <h1>Rikna</h1>
    <p>Tvoja polica, tvoje navike, tvoja zajednica.<br>Preuzmi aplikaciju na telefonu:</p>
    <div class="dugmad">
      <a class="glavno" href="https://play.google.com/store/apps/details?id=rs.rikna.app">Google Play</a>
      <a class="glavno" href="https://apps.apple.com/app/id6837666809">App Store</a>
      <a href="../">Više o Rikni</a>
    </div>
  </main>
</body>
</html>
