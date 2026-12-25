<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'x8s-wh.h.filess.io';
$user = 'smart_campus_ancientmix';
$pass = '76079f7203beb41e18eac7dce73268beb04f605a';
$db   = 'smart_campus_ancientmix';
$port = 61032;

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

// Auto-upgrade image column & clean duplicate reports
@$conn->query("ALTER TABLE items MODIFY image_name LONGTEXT");
@$conn->query("DELETE i1 FROM items i1 INNER JOIN items i2 WHERE i1.id > i2.id AND i1.user_id = i2.user_id AND i1.title = i2.title AND i1.item_type = i2.item_type AND i1.event_date = i2.event_date");

