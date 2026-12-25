<?php
// Page de connexion de la Coupe de la Conjugaison.
// Le jeton attendu (empreinte de l'identifiant et du mot de passe) est écrit dans _auth.php au déploiement.
require __DIR__ . '/_auth.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['u'] ?? '');
  $p = $_POST['p'] ?? '';
  $t = hash('sha256', $u . ':' . $p . ':coupe-conjugaison');
  if (hash_equals(CC_TOKEN, $t)) {
    setcookie('ccauth', CC_TOKEN, [
      'expires' => time() + 400 * 24 * 3600,
      'path' => CC_PATH,
      'secure' => true,
      'httponly' => true,
      'samesite' => 'Lax',
    ]);
    header('Location: ' . CC_PATH, true, 303);
    exit;
  }
  sleep(1);
  $err = 'Identifiant ou mot de passe incorrect.';
}
header('Cache-Control: no-store');
?><!doctype html>
<html lang="fr"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#0c3624">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Conjugaison">
<link rel="apple-touch-icon" sizes="180x180" href="icons/apple-touch-icon.png">
<link rel="manifest" href="manifest.webmanifest">
<title>Coupe de la Conjugaison</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;
    background:repeating-linear-gradient(90deg,#0c3624 0 72px,#104430 72px 144px);color:#f2f6ec;
    padding:max(16px,env(safe-area-inset-top)) max(16px,env(safe-area-inset-right)) max(16px,env(safe-area-inset-bottom)) max(16px,env(safe-area-inset-left))}
  .card{background:#fbfaf2;color:#13281c;border-radius:20px;padding:24px 20px;width:100%;max-width:360px;box-shadow:0 6px 0 rgba(0,0,0,.3);text-align:center}
  img{width:96px;height:96px;border-radius:22px}
  h1{font-size:22px;margin:12px 0 4px}
  p{margin:0 0 16px;color:#5b7264;font-size:15px}
  label{display:block;text-align:left;font-weight:700;font-size:14px;margin:10px 0 4px}
  input{width:100%;font-size:18px;padding:11px 12px;border-radius:12px;border:2px solid #c7d5cb;background:#fff;color:#13281c}
  button{margin-top:16px;width:100%;border:0;border-radius:12px;padding:13px;font-size:18px;font-weight:700;background:#ffd23f;color:#13281c;box-shadow:0 4px 0 #b8901a}
  .err{background:#ffe9e6;color:#8a1f12;border-radius:10px;padding:8px;margin-bottom:6px;font-size:14px}
</style></head>
<body><form class="card" method="post" autocomplete="on">
  <img src="icons/icon-192.png" alt="">
  <h1>Coupe de la Conjugaison</h1>
  <p>Entre l'identifiant et le mot de passe pour jouer.</p>
  <?php if ($err) echo '<div class="err">' . htmlspecialchars($err) . '</div>'; ?>
  <label for="u">Identifiant</label>
  <input id="u" name="u" autocapitalize="off" autocorrect="off" autocomplete="username" required>
  <label for="p">Mot de passe</label>
  <input id="p" name="p" type="password" autocomplete="current-password" required>
  <button type="submit">Entrer sur le terrain</button>
</form></body></html>
