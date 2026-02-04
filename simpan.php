<?php
// Koneksi ke database
$host = "localhost";
$user = "root";        
$pass = "root";            
$db   = "sinyalkata"; 

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil huruf dari request
$huruf = $_POST['huruf'] ?? '';

// Insert ke tabel
$sql = "INSERT INTO data_huruf (huruf) VALUES ('$huruf')";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil disimpan!";
} else {
    echo "Gagal: " . $conn->error;
}


$conn->close();
?>
