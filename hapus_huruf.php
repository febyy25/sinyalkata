<?php
$koneksi = new mysqli("localhost", "root", "root", "sinyalkata");

if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $query = "DELETE FROM data_huruf WHERE id = $id";
  if ($koneksi->query($query)) {
    echo "Data berhasil dihapus";
  } else {
    http_response_code(500);
    echo "Error: " . $koneksi->error;
  }
} else {
  http_response_code(400);
  echo "ID tidak valid";
}
?>