<?php
// Temporary diagnostic script — DELETE this file after fixing the 500 error.
header('Content-Type: text/html; charset=UTF-8');
ini_set('display_errors', '1');
error_reporting(E_ALL);

$root = realpath(__DIR__ . '/..') ?: dirname(__DIR__);

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function maskSecrets(string $text): string
{
    $text = preg_replace('/(APP_KEY|DB_PASSWORD|MAIL_PASSWORD|PASSWORD|SECRET|TOKEN)\s*=\s*[^\r\n]*/i', '$1=***HIDDEN***', $text);
    return $text;
}

function tailFile(string $path, int $lines = 45): ?string
{
    if (!is_file($path) || !is_readable($path)) {
        return null;
    }
    $size = filesize($path);
    $read = min($size, 32768);
    $fp = fopen($path, 'rb');
    if (!$fp) {
        return null;
    }
    if ($size > $read) {
        fseek($fp, $size - $read);
    }
    $chunk = fread($fp, $read);
    fclose($fp);
    $arr = preg_split('/\r\n|\r|\n/', (string) $chunk);
    return implode("\n", array_slice($arr, -$lines));
}

$checks = [];

// 1. PHP Version
$checks[] = [
    'name' => 'PHP Version',
    'ok' => version_compare(PHP_VERSION, '8.1.0', '>='),
    'detail' => PHP_VERSION . ' (SAPI: ' . PHP_SAPI . ')',
];

// 2. Extensions
$exts = ['pdo', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'curl', 'fileinfo'];
$missingExts = array_filter($exts, fn ($e) => !extension_loaded($e));
$checks[] = [
    'name' => 'PHP Extensions',
    'ok' => empty($missingExts),
    'detail' => empty($missingExts) ? 'All required extensions loaded' : 'Missing: ' . implode(', ', $missingExts),
];

// 3. Key files
$files = [
    '.env',
    'vendor/autoload.php',
    'bootstrap/app.php',
    'config/app.php',
    'config/auth.php',
    'config/database.php',
    'config/mail.php',
    'config/session.php',
    'routes/web.php',
];
foreach ($files as $rel) {
    $p = $root . '/' . $rel;
    $checks[] = [
        'name' => 'File: ' . $rel,
        'ok' => is_file($p) && is_readable($p),
        'detail' => is_file($p) ? (is_readable($p) ? 'Exists & readable' : 'Exists but NOT readable') : 'MISSING',
    ];
}

// 4. Writable directories
$dirs = [
    'storage',
    'storage/logs',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'bootstrap/cache',
];
foreach ($dirs as $rel) {
    $p = $root . '/' . $rel;
    $exists = is_dir($p);
    $writable = $exists && is_writable($p);
    $checks[] = [
        'name' => 'Dir: ' . $rel,
        'ok' => $writable,
        'detail' => !$exists ? 'MISSING' : ($writable ? 'Writable' : 'NOT WRITABLE (chmod 775 needed)'),
    ];
}

// 5. Cached files check
$cachedFiles = glob($root . '/bootstrap/cache/*.php') ?: [];
$cachedList = array_map('basename', $cachedFiles);
$checks[] = [
    'name' => 'Bootstrap Cache Files',
    'ok' => true,
    'detail' => empty($cachedList) ? 'None (clean)' : implode(', ', $cachedList),
];

// 6. Test Dotenv + Laravel Boot + GET /
$bootError = null;
$homeResult = null;
$dbResult = null;
$envSummary = [];

try {
    if (!is_file($root . '/vendor/autoload.php')) {
        throw new RuntimeException('vendor/autoload.php is missing.');
    }
    require_once $root . '/vendor/autoload.php';

    // Check .env parse separately
    if (class_exists('Dotenv\Dotenv') && is_file($root . '/.env')) {
        $dotenv = Dotenv\Dotenv::createImmutable($root);
        $vars = $dotenv->safeLoad();
        $envSummary = [
            'APP_ENV' => $vars['APP_ENV'] ?? '(not set)',
            'APP_DEBUG' => $vars['APP_DEBUG'] ?? '(not set)',
            'APP_KEY' => !empty($vars['APP_KEY']) ? 'SET (' . strlen($vars['APP_KEY']) . ' chars)' : 'MISSING!',
            'APP_URL' => $vars['APP_URL'] ?? '(not set)',
            'DB_CONNECTION' => $vars['DB_CONNECTION'] ?? '(not set)',
            'DB_HOST' => $vars['DB_HOST'] ?? '(not set)',
            'DB_DATABASE' => $vars['DB_DATABASE'] ?? '(not set)',
            'DB_PASSWORD' => isset($vars['DB_PASSWORD']) && $vars['DB_PASSWORD'] !== '' ? 'SET' : 'EMPTY',
            'MAIL_MAILER' => $vars['MAIL_MAILER'] ?? '(not set)',
            'MAIL_HOST' => $vars['MAIL_HOST'] ?? '(not set)',
            'MAIL_PORT' => $vars['MAIL_PORT'] ?? '(not set)',
            'MAIL_ENCRYPTION' => $vars['MAIL_ENCRYPTION'] ?? '(not set)',
            'MAIL_FROM_ADDRESS' => $vars['MAIL_FROM_ADDRESS'] ?? '(not set)',
            'ADMIN_EMAIL' => $vars['ADMIN_EMAIL'] ?? '(not set)',
        ];
    }

    $app = require $root . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

    $request = Illuminate\Http\Request::create('/', 'GET', [], [], [], [
        'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        'HTTP_USER_AGENT' => 'PearlconDebugCheck/1.0',
    ]);
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $homeResult = 'HTTP ' . $status;

    if ($status >= 400) {
        $body = (string) $response->getContent();
        if (property_exists($response, 'exception') && $response->exception instanceof Throwable) {
            $e = $response->exception;
            $bootError = get_class($e) . ': ' . $e->getMessage() . "\n"
                . 'File: ' . $e->getFile() . ':' . $e->getLine() . "\n\n"
                . implode("\n", array_slice(explode("\n", $e->getTraceAsString()), 0, 15));
        } else {
            $bootError = 'Response body snippet: ' . substr(strip_tags($body), 0, 1200);
        }
    }

    // DB Connection test
    try {
        Illuminate\Support\Facades\DB::connection()->getPdo();
        $dbResult = 'OK (' . config('database.default') . ')';
    } catch (Throwable $de) {
        $dbResult = 'FAIL: ' . $de->getMessage();
    }
} catch (Throwable $e) {
    $bootError = get_class($e) . ': ' . $e->getMessage() . "\n"
        . 'File: ' . $e->getFile() . ':' . $e->getLine() . "\n\n"
        . implode("\n", array_slice(explode("\n", $e->getTraceAsString()), 0, 15));
}

$logs = [
    'storage/logs/laravel.log' => tailFile($root . '/storage/logs/laravel.log', 45),
    'public/error_log' => tailFile(__DIR__ . '/error_log', 35),
    'error_log' => tailFile($root . '/error_log', 35),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pearlcon Rail — 500 Diagnostic Check</title>
  <style>
    * { box-sizing: border-box; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }
    body { background: #0D1F3C; color: #E2E8F0; margin: 0; padding: 28px 18px; }
    .wrap { max-width: 980px; margin: 0 auto; }
    .card { background: #13284A; border: 1px solid #24406B; border-radius: 12px; padding: 22px; margin-bottom: 18px; }
    h1 { margin: 0 0 6px; font-size: 20px; color: #FFFFFF; }
    h2 { margin: 0 0 12px; font-size: 14px; color: #E98423; text-transform: uppercase; letter-spacing: 0.06em; }
    .warn { background: rgba(233,132,35,0.16); border: 1px solid #E98423; color: #FDE68A; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 18px; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #24406B; vertical-align: top; }
    .ok { color: #4ADE80; font-weight: 700; }
    .fail { color: #F87171; font-weight: 700; }
    pre { background: #091529; border: 1px solid #24406B; border-radius: 8px; padding: 14px; overflow-x: auto; font-size: 12px; line-height: 1.5; white-space: pre-wrap; word-break: break-word; color: #F8FAFC; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="warn">
      <strong>Security Reminder:</strong> Error fix hone ke baad <code>public/debug-check.php</code> file server se delete kar dena.
    </div>

    <div class="card">
      <h1>Pearlcon Rail — HTTP 500 Diagnostic</h1>
      <p style="font-size:13px;color:#94A3B8;margin:6px 0 0;">
        Root: <code><?= h($root) ?></code> |
        Home Test: <strong class="<?= $homeResult === 'HTTP 200' ? 'ok' : 'fail' ?>"><?= h($homeResult ?? 'CRASHED') ?></strong> |
        DB: <strong class="<?= ($dbResult && str_starts_with($dbResult, 'OK')) ? 'ok' : 'fail' ?>"><?= h($dbResult ?? 'NOT TESTED') ?></strong>
      </p>
    </div>

    <?php if ($bootError): ?>
      <div class="card" style="border-color:#EF4444;">
        <h2 style="color:#F87171;">EXACT ERROR / EXCEPTION FOUND</h2>
        <pre><?= h(maskSecrets($bootError)) ?></pre>
      </div>
    <?php endif; ?>

    <div class="card">
      <h2>Environment &amp; Permission Checks</h2>
      <table>
        <thead><tr><th>Check</th><th>Status</th><th>Details</th></tr></thead>
        <tbody>
          <?php foreach ($checks as $c): ?>
            <tr>
              <td><?= h($c['name']) ?></td>
              <td class="<?= $c['ok'] ? 'ok' : 'fail' ?>"><?= $c['ok'] ? 'OK' : 'FAIL' ?></td>
              <td><?= h($c['detail']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if (!empty($envSummary)): ?>
      <div class="card">
        <h2>.env Summary (Secrets Masked)</h2>
        <table>
          <tbody>
            <?php foreach ($envSummary as $k => $v): ?>
              <tr><th style="width:220px;color:#CBD5E1;"><?= h($k) ?></th><td><?= h((string) $v) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <?php foreach ($logs as $label => $content): ?>
      <?php if ($content !== null && trim($content) !== ''): ?>
        <div class="card">
          <h2>Latest Log: <?= h($label) ?></h2>
          <pre><?= h(maskSecrets($content)) ?></pre>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</body>
</html>
