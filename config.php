```php
<?php

// =====================================
// SESSION START
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// DATABASE CONFIGURATION
// =====================================

$host = 'x8s-wh.h.filess.io';
$user = 'smart_campus_ancientmix';
$pass = '76079f7203beb41e18eac7dce73268beb04f605a';
$db   = 'smart_campus_ancientmix';
$port = 61032;

// =====================================
// DATABASE CONNECTION
// =====================================

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// =====================================
// CHARACTER SET
// =====================================

$conn->set_charset('utf8mb4');

?>
```












