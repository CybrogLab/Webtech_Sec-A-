<?php
require_once dirname(__DIR__, 2) . '/config/db.php';

require_once __DIR__ . '/../model/Account.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => findora_base_url() . '/',
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
    session_name('findora_session');
    session_start();
}

// All Findora forms use simple fields and a session token.
foreach (array_merge($_GET, $_POST) as $value) {
    if (!is_string($value)) {
        http_response_code(400);
        exit('Invalid form data.');
    }
}
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(24));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    http_response_code(403);
    exit('Form expired. Reload the page and try again.');
}
function validPhone($phone)
{
    $digits = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^[0-9+() -]{7,25}$/', $phone) && strlen($digits) >= 7 && strlen($digits) <= 15;
}

function tokenField()
{
    echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}

function findora_user(): ?array
{
    return isset($_SESSION['findora_user']) && is_array($_SESSION['findora_user'])
        ? $_SESSION['findora_user']
        : null;
}

function findora_require_role(array|string $roles): array
{
    $allowed = (array) $roles;
    $user = findora_user();
    if (!$user) {
        header('Location: ' . findora_base_url() . '/login.php');
        exit();
    }

    // Re-check the account on each protected request so a suspended account
    // cannot continue using an old browser session.
    $db = findora_db();
    $current = accountStatus($db, $user);
    if (!$current || $current['status'] !== 'active' || $current['role'] !== ($user['role'] ?? '')) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: ' . findora_base_url() . '/login.php');
        exit();
    }

    if (!in_array($user['role'] ?? '', $allowed, true)) {
        http_response_code(403);
        exit('Access denied. Your account does not have permission to open this page.');
    }
    return $user;
}

function findora_base_url(): string
{
    // Absolute URL path, including installations in a renamed XAMPP folder.
    $root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
    $project = str_replace('\\', '/', dirname(__DIR__, 2));
    return substr($project, strlen($root));
}

function open_dashboard()
{
    header('Location: ' . findora_base_url() . '/dashboard.php');
    exit();
}

function preference($key, $value)
{
    setcookie($key, $value, [
        'expires' => time() + 30 * 86400,
        'path' => findora_base_url() . '/',
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
}

function findora_log(string $action, string $entity, string $code, string $details): void
{
    try {
        $db = findora_db();
        $user = findora_user();
        $role = $user['role'] ?? 'system';
        recordActivity($db, $role, $action, $entity, $code, $details);
    } catch (Throwable $e) {
        error_log('[Findora activity log] ' . $e->getMessage());
    }
}

function findora_flash(string $message, string $type = 'success'): void
{
    $_SESSION['findora_flash'] = ['message' => $message, 'type' => $type];
}
function findora_take_flash(): ?array
{
    $flash = $_SESSION['findora_flash'] ?? null;
    unset($_SESSION['findora_flash']);
    return $flash;
}
?>
