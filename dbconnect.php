<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "cycling";
$port = 3306;

function getConnection()
{
    global $servername, $username, $password, $database, $port;

    return new PDO(
        "mysql:host=$servername;port=$port;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
?>