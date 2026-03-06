<?php

$host = "localhost";
$user = "DB_USER";
$password = "DB_PASSWORD";
$dbname = "coffee_shop";

$conn = new mysqli($host,$user,$password,$dbname);

if ($conn->connect_error) {
die("Ошибка подключения");
}

?>