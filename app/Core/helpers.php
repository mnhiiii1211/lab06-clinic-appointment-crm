<?php
function app_config(?string $key = null, mixed $default = null): mixed
{
    $config = $GLOBALS['appConfig'] ?? [];
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? $default;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header("Location: {$path}");
    exit;
}

function render(string $view, array $data = [], string $layout = 'layouts/main'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require BASE_PATH . '/app/Views/' . $view . '.php';
    $content = ob_get_clean();
    require BASE_PATH . '/app/Views/' . $layout . '.php';
}

function partial(string $partial, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require BASE_PATH . '/app/Views/partials/' . $partial . '.php';
}

function flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (empty($_SESSION['flash'][$key])) {
        return null;
    }
    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

function old(string $key, array $old = [], mixed $default = ''): string
{
    return (string)($old[$key] ?? $default);
}

function selected(string $value, mixed $current): string
{
    return (string)$current === $value ? 'selected' : '';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function require_login(): void
{
    check_session_timeout();
    if (!is_logged_in()) {
        flash('error', 'Vui lòng đăng nhập để truy cập chức năng này.');
        redirect('/login');
    }
}

function check_session_timeout(): void
{
    if (empty($_SESSION['user_id'])) {
        return;
    }
    $timeout = (int)app_config('idle_timeout', 900);
    $last = (int)($_SESSION['last_activity'] ?? time());
    if (time() - $last > $timeout) {
        logout_clean();
        flash('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        redirect('/login');
    }
    $_SESSION['last_activity'] = time();
}

function logout_clean(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', $params['secure'] ?? false, $params['httponly'] ?? true);
    }
    session_destroy();
}

function log_error(Throwable $e): void
{
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $e::class . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
    $logFile = BASE_PATH . '/storage/logs/app.log';
    @file_put_contents($logFile, $line, FILE_APPEND);
}

function build_query(array $params): string
{
    return http_build_query(array_filter($params, fn($value) => $value !== null && $value !== ''));
}
