<?php
declare(strict_types=1);

// ============================================================================
// SERVER-SIDE AUTH GATE (TRAILRUNNING 2027)
// Einmalig auf dem Server in Zeile 10 das gewünschte Passwort eintragen.
// Dieses Passwort bleibt nur auf dem Server (niemals in Git committen).
// ============================================================================
$AUTH_USER = 'trail';
$AUTH_PASS = 'CHANGE_ME_ON_SERVER';

$COOKIE_NAME = 'trail_auth';
$COOKIE_DAYS = 90;

header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex');

function buildAuthToken(string $user, string $pass): string {
    return hash_hmac('sha256', $user . '|' . __FILE__, $pass);
}

$isConfigured = ($AUTH_PASS !== '' && $AUTH_PASS !== 'CHANGE_ME_ON_SERVER');
$expectedToken = $isConfigured ? buildAuthToken($AUTH_USER, $AUTH_PASS) : '';

// Logout-Option (?logout=1)
if (isset($_GET['logout'])) {
    setcookie($COOKIE_NAME, '', [
        'expires'  => time() - 3600,
        'path'     => '/trail/',
        'secure'   => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    header('Location: ./');
    exit;
}

// 1. Bestehendes Auth-Cookie prüfen
$cookieVal = isset($_COOKIE[$COOKIE_NAME]) ? (string)$_COOKIE[$COOKIE_NAME] : '';
$isAuthenticated = $isConfigured && $cookieVal !== '' && hash_equals($expectedToken, $cookieVal);

// 2. Login-Formular auswerten
$errorMsg = '';
if (!$isAuthenticated && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedUser = trim((string)($_POST['username'] ?? ''));
    $submittedPass = (string)($_POST['password'] ?? '');

    if (!$isConfigured) {
        $errorMsg = 'Passwort in index.php auf dem Server noch nicht gesetzt.';
    } elseif (
        hash_equals(strtolower($AUTH_USER), strtolower($submittedUser)) &&
        hash_equals($AUTH_PASS, $submittedPass)
    ) {
        setcookie($COOKIE_NAME, $expectedToken, [
            'expires'  => time() + ($COOKIE_DAYS * 86400),
            'path'     => '/trail/',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        header('Location: ./');
        exit;
    } else {
        usleep(300000);
        $errorMsg = 'Benutzername oder Passwort falsch.';
    }
}

// 3. Authentifiziert -> index.html direkt vom Server ausliefern (immer frisch)
if ($isAuthenticated) {
    $htmlFile = __DIR__ . '/index.html';
    if (!is_readable($htmlFile)) {
        http_response_code(500);
        echo 'index.html nicht gefunden.';
        exit;
    }
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    readfile($htmlFile);
    exit;
}

// 4. Nicht authentifiziert -> schlichtes Apple-HIG-Login-Formular (Face ID / Schlüsselbund-kompatibel)
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
?><!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Trailrunning 2027 · Anmeldung</title>
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="Coach">
  <meta name="theme-color" content="#0B0B10">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <link rel="icon" type="image/png" href="apple-touch-icon.png">
  <link rel="manifest" href="manifest.json">
  <link rel="stylesheet" href="tokens.css?v=12.29">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      height: 100%;
      background: var(--color-bg-app, #0B0B10);
      color: var(--color-text-white, #FFFFFF);
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Segoe UI", Roboto, sans-serif;
      -webkit-font-smoothing: antialiased;
    }
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: max(20px, env(safe-area-inset-top)) 20px max(20px, env(safe-area-inset-bottom));
    }
    .login-card {
      width: 100%;
      max-width: 340px;
      background: var(--color-bg-card, rgba(22, 22, 30, 0.92));
      border: 1px solid var(--color-border-card, rgba(255, 255, 255, 0.08));
      border-top: 1px solid var(--color-border-card-top, rgba(255, 255, 255, 0.22));
      border-radius: 22px;
      padding: 28px 24px 24px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.7);
    }
    .login-micro {
      display: block;
      font-size: 0.68rem;
      font-weight: 800;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--color-brand-green, #32D74B);
      margin-bottom: 6px;
    }
    .login-title {
      font-size: 1.35rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 20px;
    }
    .login-form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .login-label {
      display: block;
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--color-text-secondary, #A1A1A6);
      margin-bottom: 5px;
    }
    .login-input {
      width: 100%;
      background: var(--color-bg-input, rgba(255, 255, 255, 0.06));
      border: 1px solid var(--color-border-input, rgba(255, 255, 255, 0.14));
      border-radius: 12px;
      padding: 12px 14px;
      font-size: 1rem;
      color: var(--color-text-white, #FFFFFF);
      outline: none;
    }
    .login-input:focus {
      border-color: var(--color-brand-green, #32D74B);
    }
    .login-error {
      background: rgba(255, 69, 58, 0.14);
      border: 1px solid rgba(255, 69, 58, 0.35);
      color: #FF6961;
      font-size: 0.82rem;
      font-weight: 600;
      padding: 9px 12px;
      border-radius: 10px;
    }
    .login-btn {
      margin-top: 6px;
      width: 100%;
      background: var(--color-brand-green, #32D74B);
      color: #0B0B10;
      border: 0;
      border-radius: 12px;
      padding: 13px 16px;
      font-size: 0.95rem;
      font-weight: 800;
      cursor: pointer;
    }
    .login-btn:active {
      opacity: 0.85;
    }
  </style>
</head>
<body>
  <main class="login-card">
    <span class="login-micro">TRAILRUNNING 2027</span>
    <h1 class="login-title">Anmelden</h1>
    <form class="login-form" method="post" action="./">
      <div>
        <label class="login-label" for="username">Benutzername</label>
        <input class="login-input" id="username" name="username" type="text" value="trail" autocomplete="username" autocapitalize="none" autocorrect="off" required>
      </div>
      <div>
        <label class="login-label" for="password">Passwort</label>
        <input class="login-input" id="password" name="password" type="password" autocomplete="current-password" autofocus required>
      </div>
      <?php if ($errorMsg !== ''): ?>
        <div class="login-error"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
      <button class="login-btn" type="submit">Anmelden</button>
    </form>
  </main>
</body>
</html>
