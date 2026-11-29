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
function require_login(): void { if (empty($_SESSION['user_id'])) redirect('login.php'); }
function require_admin(): void { require_login(); if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Access denied.'); } }
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
