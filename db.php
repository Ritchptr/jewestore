<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "JewStore";

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'JewStore');


function get_db(){
  $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

  if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
  }
  return $conn;
}
?>
