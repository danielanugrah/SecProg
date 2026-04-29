<?php

$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root';
$db   = getenv('DB_NAME') ?: 'db_restaurant';
$port = getenv('DB_PORT') ?: 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$maxRetries = 5;
$attempt = 0;

while ($attempt < $maxRetries) {
    try {
        $konek = new mysqli($host, $user, $pass, $db, $port);
        $konek->set_charset("utf8mb4");
        break;
    } catch (mysqli_sql_exception $e) {
        $attempt++;
        sleep(2);
        if ($attempt == $maxRetries) {
            die("Database connection failed after retries.");
        }
    }
}