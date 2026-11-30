<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'secure' => isset($_SERVER['HTTPS']), 'samesite' => 'Lax']);
    session_start();
}

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): bool { return isset($_POST['csrf_token'], $_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']); }
function flash($key, $message = null) { if ($message !== null) { $_SESSION['flash'][$key] = $message; return; } $value = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $value; }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function require_login(): void { if (empty($_SESSION['user_id'])) redirect(site_path('login.php')); }
function require_admin(): void { require_login(); if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Access denied.'); } }
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }

function site_base_path(): string
{
    $configuredPath = getenv('YMCA_BASE_PATH');
    if ($configuredPath !== false) {
        $path = '/' . trim($configuredPath, '/');
        return $path === '/' ? '' : $path;
    }

    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (basename($scriptDirectory) === 'admin') {
        $scriptDirectory = dirname($scriptDirectory);
    }

    return $scriptDirectory === '/' ? '' : rtrim($scriptDirectory, '/');
}

function site_path(string $path = ''): string
{
    return site_base_path() . '/' . ltrim($path, '/');
}

function site_image(string $key, bool $priority = false, string $class = ''): string
{
    static $images;
    $images ??= require __DIR__ . '/images.php';

    if (!isset($images[$key])) {
        throw new InvalidArgumentException('Unknown image key: ' . $key);
    }

    $image = $images[$key];
    $loading = $priority ? 'eager' : 'lazy';
    $fetchPriority = $priority ? ' fetchpriority="high"' : '';
    $classAttribute = $class === '' ? '' : ' class="' . e($class) . '"';
    $src = str_starts_with($image['url'], 'https://images.unsplash.com/')
        ? $image['url']
        : site_path($image['url']);

    return '<img src="' . e($src) . '" data-fallback="' . e(site_path($image['fallback'])) . '" onerror="this.onerror=null;this.src=this.dataset.fallback"' . $classAttribute
        . ' alt="' . e($image['alt']) . '" width="' . (int)$image['width'] . '" height="' . (int)$image['height'] . '" loading="' . $loading . '" decoding="async"' . $fetchPriority . '>';
}
