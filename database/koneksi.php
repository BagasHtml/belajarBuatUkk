<?php

$local = "localhost";
$username = "root";
$password = "";
$db = "ukk";

$conn = new mysqli($local, $username, $password, $db);

if ($conn->connect_error) {
    die("KONEKSI ERROR");
    exit();
}