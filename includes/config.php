<?php
$host = "localhost";
$user = "root";
$pass = "root";
$dbname = "biblioteca";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Erro ao conectar: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
