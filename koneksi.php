<?php 
require_once __DIR__ . '/helpers.php';

$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db = "db_motorbekas"; 
$conn = mysqli_connect($host, $user, $pass, $db); 
if (!$conn) { 
	$err = mysqli_connect_error();
	db_log("Koneksi gagal: " . $err);
	die("Koneksi gagal: " . $err); 
} 
?>