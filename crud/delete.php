<?php

include_once '../database/koneksi.php';

$id = $_GET['id'];
$conn->query("DELETE FROM login WHERE id = '$id'");
header('location: index.php');
exit();
