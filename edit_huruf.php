<?php
$koneksi = new mysqli("localhost", "root", "root", "sinyalkata");
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $query = $koneksi->query("SELECT * FROM data_huruf WHERE id = $id");
  if ($query->num_rows > 0) {
    $data = $query->fetch_assoc();
  } else {
    echo "Data tidak ditemukan.";
    exit;
  }
} else {
  header("Location: lihat_data.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Huruf</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #CDB6E4, #CDB6E4);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }

    .form-box {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #CDB6E4;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #CDB6E4;
    }

    input[type="text"] {
      width: 100%;
      padding: 12px;
      border: 2px solid #CDB6E4;
      border-radius: 10px;
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      text-transform: uppercase;
      color: #4B0082;
      margin-bottom: 20px;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: bold;
      text-decoration: none;
      text-align: center;
      margin: 5px;
    }

    .btn-simpan {
      background-color: #CDB6E4;
      color: white;
      border: none;
    }

    .btn-simpan:hover {
      background-color: #350062;
    }

    .btn-kembali {
      background-color: #ccc;
      color: #333;
    }

    .btn-kembali:hover {
      background-color: #bbb;
    }
  </style>
</head>
<body>

<div class="form-box">
  <h2>Edit Huruf</h2>
  <form method="POST" action="simpan_data.php">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <label for="huruf">Huruf:</label>
    <input type="text" name="huruf" id="huruf" maxlength="1" value="<?= htmlspecialchars($data['huruf']) ?>" required>
    
    <button type="submit" class="btn btn-simpan">Simpan</button>
    <a href="lihat_data.php" class="btn btn-kembali">Kembali</a>
  </form>
</div>

</body>
</html>
