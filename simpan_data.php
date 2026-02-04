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

// Cek apakah data dikirim lewat POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tangkap input
    $huruf = $conn->real_escape_string($_POST['huruf'] ?? '');

    // Cek apakah ini UPDATE atau INSERT
    if (isset($_POST['id']) && $_POST['id'] != '') {
        // ==== PROSES UPDATE ====
        $id = intval($_POST['id']);
        $sql = "UPDATE data_huruf SET huruf = '$huruf' WHERE id = $id";

        if ($conn->query($sql) === TRUE) {
            header("Location: lihat_data.php?pesan=update_berhasil");
            exit;
        } else {
            echo "Gagal update: " . $conn->error;
        }
    } else {
        // ==== PROSES INSERT ====
        $sql = "INSERT INTO data_huruf (huruf) VALUES ('$huruf')";

        if ($conn->query($sql) === TRUE) {
            header("Location: lihat_data.php?pesan=tambah_berhasil");
            exit;
        } else {
            echo "Gagal simpan data: " . $conn->error;
        }
    }
}

$conn->close();
?>
