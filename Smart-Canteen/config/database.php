<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'smart_canteen';
$port = (int)(getenv('DB_PORT') ?: 3306);

try {
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

    $isRemote = !in_array($host, ['localhost', '127.0.0.1']);

    if ($isRemote) {
        $caPath = getenv('DB_SSL_CA')
            ?: '/etc/ssl/certs/ca-certificates.crt';

        if (!is_file($caPath)) {
            throw new RuntimeException('SSL CA certificate not found.');
        }

        $conn->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
        $conn->ssl_set(null, null, $caPath, null, null);

        $conn->real_connect(
            $host, $username, $password, $database,
            $port, null, MYSQLI_CLIENT_SSL
        );
    } else {
        $conn->real_connect(
            $host, $username, $password, $database, $port
        );
    }

    $conn->set_charset('utf8mb4');

} catch (Throwable $e) {
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please check the database configuration.');
}
