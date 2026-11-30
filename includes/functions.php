<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'secure' => is_https_request(), 'samesite' => 'Lax']);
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
    $appConfig = $GLOBALS['app_config'] ?? [];
    $configuredPath = getenv('APP_BASE_PATH');
    if ($configuredPath === false || $configuredPath === '') {
        $configuredPath = $appConfig['APP_BASE_PATH'] ?? '';
    }
    if (($configuredPath === false || $configuredPath === '') && getenv('YMCA_BASE_PATH') !== false) {
        $configuredPath = getenv('YMCA_BASE_PATH');
    }
    if ($configuredPath !== false && $configuredPath !== '') {
        $path = '/' . trim($configuredPath, '/');
        return $path === '/' ? '' : $path;
    }

    $configuredUrlPath = parse_url($appConfig['APP_URL'] ?? '', PHP_URL_PATH);
    if (is_string($configuredUrlPath) && $configuredUrlPath !== '' && $configuredUrlPath !== '/') {
        return '/' . trim($configuredUrlPath, '/');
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

function is_https_request(): bool
{
    $https = strtolower(trim((string)($_SERVER['HTTPS'] ?? '')));
    if ($https !== '' && $https !== 'off' && $https !== '0') {
        return true;
    }

    $forwardedProtocol = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
    return $forwardedProtocol === 'https';
}

function site_url(string $path = ''): string
{
    $appConfig = $GLOBALS['app_config'] ?? [];
    $configuredUrl = rtrim((string)($appConfig['APP_URL'] ?? ''), '/');
    if ($configuredUrl !== '') {
        return $configuredUrl . '/' . ltrim($path, '/');
    }

    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    if ($host === '' || preg_match('/[\r\n\/?#]/', $host)) {
        return site_path($path);
    }

    $scheme = is_https_request() ? 'https' : 'http';
    return $scheme . '://' . $host . site_path($path);
}

function request_exceeds_post_max_size(): bool
{
    $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    $postMaxSize = trim((string)ini_get('post_max_size'));
    if ($contentLength <= 0 || $postMaxSize === '' || $postMaxSize === '0') {
        return false;
    }

    if (!preg_match('/\A(\d+(?:\.\d+)?)\s*([KMG]?)B?\z/i', $postMaxSize, $matches)) {
        return false;
    }

    $multiplier = match (strtoupper($matches[2])) {
        'G' => 1024 * 1024 * 1024,
        'M' => 1024 * 1024,
        'K' => 1024,
        default => 1,
    };

    return $contentLength > (int)((float)$matches[1] * $multiplier);
}

function store_uploaded_file(array $file, string $relativeDirectory, array $allowedTypes, int $maxBytes): string
{
    $uploadError = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
        throw new InvalidArgumentException('The file exceeds the server upload limit. Choose a smaller file.');
    }
    if ($uploadError !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The upload could not be completed. Please try again.');
    }
    if ((int)($file['size'] ?? 0) <= 0 || (int)$file['size'] > $maxBytes) {
        throw new InvalidArgumentException('The file must be no larger than ' . (int)($maxBytes / 1024 / 1024) . ' MB.');
    }

    $extension = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
    if (!isset($allowedTypes[$extension])) {
        throw new InvalidArgumentException('This file type is not allowed.');
    }
    if (!class_exists(finfo::class)) {
        throw new RuntimeException('Uploads are unavailable because PHP Fileinfo is not enabled.');
    }

    $temporaryPath = (string)($file['tmp_name'] ?? '');
    if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('The uploaded file could not be verified.');
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    if (!is_string($mimeType) || !in_array($mimeType, $allowedTypes[$extension], true)) {
        throw new InvalidArgumentException('The file contents do not match an allowed file type.');
    }

    $relativeDirectory = trim(str_replace('\\', '/', $relativeDirectory), '/');
    if ($relativeDirectory === '' || str_contains($relativeDirectory, '..')) {
        throw new InvalidArgumentException('The upload folder is invalid.');
    }

    $targetDirectory = dirname(__DIR__) . '/' . $relativeDirectory;
    if (!is_dir($targetDirectory) || !is_writable($targetDirectory)) {
        throw new RuntimeException('The upload folder is not writable. Please contact the site administrator.');
    }

    $storedExtension = $extension === 'jpeg' ? 'jpg' : $extension;
    $filename = bin2hex(random_bytes(16)) . '.' . $storedExtension;
    if (!move_uploaded_file($temporaryPath, $targetDirectory . '/' . $filename)) {
        throw new RuntimeException('The file could not be saved. Please try again.');
    }

    return $relativeDirectory . '/' . $filename;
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
