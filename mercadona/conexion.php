<?php

$host = 'mysql';
$database = 'bdiaw';
$user = 'iawuser';
$password = 'iawpassword';

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

$pdo = new PDO($dsn, $user, $password);
