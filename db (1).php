<?php
$host = 'localhost';
$dbname = 'sarangdimsum';
$user = 'postgres';
$password = 'aaelbasdat312';
$conn = pg_connect("host=$host dbname=$dbname user=$user
password=$password");
if (!$conn) {
die("Koneksi gagal: " . pg_last_error());
}
pg_query($conn, "SET search_path TO public");
?>
