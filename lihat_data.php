<?php
$koneksi = new mysqli("localhost", "root", "root", "sinyalkata");
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Proses Hapus Terpilih
if (isset($_POST['hapus_terpilih'])) {
  if (!empty($_POST['pilih_hapus'])) {
    $ids = implode(",", array_map('intval', $_POST['pilih_hapus']));
    $query = "DELETE FROM data_huruf WHERE id IN ($ids)";
    if (!$koneksi->query($query)) {
      die("Error menghapus data: " . $koneksi->error);
    }
  }
}

$query = "SELECT id, huruf, waktu FROM data_huruf ORDER BY waktu DESC";
$result = $koneksi->query($query);
if (!$result) {
  die("Query error: " . $koneksi->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Huruf</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9ff;
      color: #333;
      padding: 2rem;
    }

    h1 {
      text-align: center;
      color: #CDB6E4;
      margin-bottom: 2rem;
    }

    .table-wrapper {
      width: 90%;
      margin: 0 auto; /* Tengah */
    }

    .actions-container {
      display: flex;
      flex-direction: column;
      align-items: flex-start; /* Rata kiri sesuai tabel */
      gap: 10px;
      margin-bottom: 1rem;
    }

    .hapus-btn {
      background-color: #CDB6E4;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }

    .hapus-btn:hover {
      background-color: #4B0082;
    }

    .select-all {
      display: flex;
      align-items: center;
    }

    .select-all input {
      margin-right: 8px;
    }

    table {
      width: 100%; /* Full lebar di wrapper */
      border-collapse: collapse;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 1rem;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: #CDB6E4;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f1f1f1;
    }

    .action-btn {
      display: inline-block;
      padding: 0.5rem 1rem;
      text-decoration: none;
      border-radius: 5px;
      font-weight: 500;
      transition: all 0.3s;
      margin: 0 3px;
    }

    .edit-btn {
      background-color: #4CAF50;
      color: white;
    }

    .edit-btn:hover {
      background-color: #3e8e41;
    }

    .hapus-satuan {
      background-color: #f44336;
      color: white;
    }

    .hapus-satuan:hover {
      background-color: #d32f2f;
    }

    .center {
      text-align: center;
      margin-top: 2rem;
    }

    a.back-btn {
      display: inline-block;
      text-align: center;
      padding: 0.8rem 1.5rem;
      background-color: #CDB6E4;
      color: white;
      text-decoration: none;
      font-weight: bold;
      border-radius: 10px;
      transition: background 0.3s;
      font-size: 1rem;
    }

    a.back-btn:hover {
      background-color: #4B0082;
    }
  </style>
</head>
<body>

  <h1>Data Huruf yang Tersimpan</h1>

  <form id="formHapus" method="POST">
    <div class="table-wrapper">
      <div class="actions-container">
        <label class="select-all">
          <input type="checkbox" id="pilih-semua"> Pilih Semua
        </label>
        <button type="submit" name="hapus_terpilih" class="hapus-btn">Hapus Terpilih</button>
      </div>

      <table>
        <tr>
          <th></th>
          <th>No</th>
          <th>Huruf</th>
          <th>Waktu</th>
          <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td><input type='checkbox' name='pilih_hapus[]' value='" . $row['id'] . "'></td>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['huruf']) . "</td>";
            echo "<td>" . $row['waktu'] . "</td>";
            echo "<td>";
            echo "<a href='edit_huruf.php?id=" . $row['id'] . "' class='action-btn edit-btn'>Edit</a>";
            echo "<a href='#' data-id='" . $row['id'] . "' class='action-btn hapus-satuan'>Hapus</a>";
            echo "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5' style='text-align:center'>Tidak ada data</td></tr>";
        }
        ?>
      </table>
    </div>
  </form>

  <div class="center">
    <a class="back-btn" href="menu.php">← Kembali ke Menu</a>
  </div>

  <script>
    // Pilih Semua
    document.getElementById('pilih-semua').addEventListener('click', function() {
      const checkboxes = document.querySelectorAll('input[name="pilih_hapus[]"]');
      checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
      });
    });

    // Konfirmasi hapus satuan
    document.querySelectorAll('.hapus-satuan').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.getAttribute('data-id');
        if (confirm('Yakin ingin menghapus data ini?')) {
          fetch(`hapus_huruf.php?id=${id}`)
            .then(response => {
              if (response.ok) {
                location.reload();
              } else {
                alert('Gagal menghapus data');
              }
            });
        }
      });
    });

    // Konfirmasi hapus terpilih
    document.getElementById('formHapus').addEventListener('submit', function(e) {
      const checkboxes = document.querySelectorAll('input[name="pilih_hapus[]"]:checked');
      if (checkboxes.length === 0) {
        alert('Pilih minimal satu data untuk dihapus!');
        e.preventDefault();
        return;
      }
      if (!confirm(`Yakin ingin menghapus ${checkboxes.length} data terpilih?`)) {
        e.preventDefault();
      }
    });
  </script>

</body>
</html>
