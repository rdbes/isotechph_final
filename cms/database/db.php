<?php


if (!function_exists('env_config')) {
    function env_config(string $key, string $default = ''): string
    {
        static $config = null;

        if ($config === null) {
            $envFile = dirname(__DIR__, 2) . '/.env';
            $config = [];

            if (is_readable($envFile)) {
                foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                        continue;
                    }

                    [$name, $value] = explode('=', $line, 2);
                    $config[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
                }
            }
        }

        $value = $config[$key] ?? getenv($key);
        return $value !== false && $value !== null ? (string)$value : $default;
    }
}

$host     = env_config('DB_HOST', '127.0.0.1');
$username = env_config('DB_USER', 'root');
$password = env_config('DB_PASSWORD', '');
$database = env_config('DB_NAME', 'isotechph_cms');
$port     = (int)env_config('DB_PORT', '3306');
$charset  = env_config('DB_CHARSET', 'utf8mb4');


$sslMode  = strtoupper(env_config('DB_SSL_MODE', ''));
$sslCa    = env_config('DB_SSL_CA_PATH', '');

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();
if (!$conn) {
    $db_connected = false;
    $db_error = 'Unable to initialize database connection.';
    $conn = null;
    return;
}

$flags = 0;
if ($sslMode === 'REQUIRED') {
    
    $flags |= MYSQLI_CLIENT_SSL;
    mysqli_ssl_set($conn, null, null, $sslCa !== '' ? $sslCa : null, null, null);
}

$connected = @mysqli_real_connect($conn, $host, $username, $password, $database, $port, null, $flags);
$db_connected = $conn instanceof mysqli;
$db_error = $connected ? '' : mysqli_connect_error();

if (!$connected) {
    $conn = null;
    return;
}

mysqli_set_charset($conn, $charset);
