<?php

$required = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
$config = [];
foreach ($required as $key) {
    $config[$key] = getenv($key);
}

try {
    // DirectAdmin keeps the private file above domains/<domain>/config.
    if (in_array(false, $config, true)
        || in_array('', $config, true)) {
        $file = dirname(__DIR__, 3) . '/private/openroad-db.php';
        if (is_readable($file)) {
            $config = require $file;
        }
    } else {
        $config['DB_PORT'] = getenv('DB_PORT');
    }

    foreach ($required as $key) {
        if (!is_string($config[$key] ?? null) || $config[$key] === '') {
            throw new RuntimeException("Missing $key");
        }
    }

    $port = $config['DB_PORT'] ?? false;
    if ($port === false || $port === '') {
        $port = 3306;
    }
    if (!filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]])) {
        throw new RuntimeException('Invalid DB_PORT');
    }

    $connection = new mysqli(
        $config['DB_HOST'], $config['DB_USER'], $config['DB_PASSWORD'], $config['DB_NAME'], (int) $port
    );
    $connection->set_charset('utf8mb4');
    return $connection;
} catch (Throwable $exception) {
    error_log('Database connection or configuration failed.');
    http_response_code(500);
    exit('Database connection failed.');
}
