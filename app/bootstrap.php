<?php

session_start();

function database(): mysqli
{
    static $connection;
    return $connection ??= require dirname(__DIR__) . '/config/database.php';
}

function requireAdmin(): void
{
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Access denied. Administrator access is required.');
    }
}
