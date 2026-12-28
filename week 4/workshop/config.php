<?php
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307'; // through the SSH tunnel
} else {
    $host = 'localhost';           // on the server
}
$db = 'np02cs4a250018';
$user = 'np02cs4a250018';
$pass = '3jVHb8DX25VE8K'; // from your login email
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
