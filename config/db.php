<?php
$localConfigFile = __DIR__ . '/config.local.php';
$productionConfigFile = __DIR__ . '/config.production.php';
$requestedEnvironment = getenv('APP_ENV');
$appEnvironment = $requestedEnvironment === false
    ? (is_file($productionConfigFile) ? 'production' : 'local')
    : strtolower(trim($requestedEnvironment));

if (!in_array($appEnvironment, ['local', 'production'], true)) {
    throw new RuntimeException('APP_ENV must be local or production.');
}

define('APP_ENV', $appEnvironment);
error_reporting(E_ALL);

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');

    $logDirectory = sys_get_temp_dir();
    if (!is_dir($logDirectory) || !is_writable($logDirectory)) {
        $logDirectory = __DIR__;
    }
    $logPath = is_writable($logDirectory)
        ? rtrim($logDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'ymca-sl-portal-error.log'
        : '';
    ini_set('error_log', $logPath);

    set_exception_handler(static function (Throwable $exception): void {
        error_log($exception->__toString());
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Something went wrong</title></head><body><main><h1>We could not load this page</h1><p>Please try again later.</p></main></body></html>';
    });
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    ini_set('log_errors', '1');
}

$configFile = $appEnvironment === 'production'
    ? $productionConfigFile
    : (is_file($localConfigFile) ? $localConfigFile : __DIR__ . '/config.sample.php');

if (!is_file($configFile)) {
    throw new RuntimeException('The selected application configuration file is missing.');
}

$config = require $configFile;
if (!is_array($config) || ($config['APP_ENV'] ?? $appEnvironment) !== $appEnvironment) {
    throw new RuntimeException('The selected application configuration is invalid.');
}

$GLOBALS['app_config'] = $config;

if (APP_ENV === 'production' && !empty($config['ERROR_LOG'])) {
    $configuredLogPath = (string)$config['ERROR_LOG'];
    $configuredLogDirectory = dirname($configuredLogPath);
    if (is_dir($configuredLogDirectory) && is_writable($configuredLogDirectory)) {
        ini_set('error_log', $configuredLogPath);
    }
}

foreach (['db_host', 'db_name', 'db_user', 'db_pass'] as $requiredKey) {
    if (!array_key_exists($requiredKey, $config)) {
        throw new RuntimeException('The selected application configuration is incomplete.');
    }
}

try {
    $pdo = new PDO(
        'mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4',
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log($exception->__toString());
    if (APP_ENV === 'local') {
        throw $exception;
    }

    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    exit('<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Database unavailable</title></head><body><main><h1>We could not connect right now</h1><p>Please try again later.</p></main></body></html>');
}
