<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'crud_app';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die('Koneksi gagal: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
