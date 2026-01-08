<?php
require_once 'config.php';
require_once 'helpers.php';

// Ambil semua data default (ASC agar item baru di bawah)
$result = $mysqli->query("SELECT id, title, description, image, created_at FROM items ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD PHP - Daftar Item</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container">
  <header>
    <h1>Daftar Item</h1>
    <a class="btn primary" href="create.php">+ Tambah Baru</a>
  </header>

  <!-- Input Pencarian -->
  <div class="search-box">
    <input type="text" id="search" placeholder="Cari judul atau deskripsi...">
  </div>

  <!-- Hasil pencarian akan muncul di sini -->
  <div id="result">
    <?php if ($result && $result->num_rows > 0): ?>
      <table class="table">
        <thead>
          <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($row['title']) ?></td>
              <td><?= e($row['description']) ?></td>
              <td>
                <?php if ($row['image']): ?>
                  <img src="<?= e($row['image']) ?>" style="max-width:100px;">
                <?php else: ?>
                  <em>Tidak ada gambar</em>
                <?php endif; ?>
              </td>
              <td><?= e($row['created_at']) ?></td>
              <td>
                <a class="btn" href="edit.php?id=<?= e($row['id']) ?>">Edit</a>
                <a class="btn danger" href="delete.php?id=<?= e($row['id']) ?>" onclick="return confirm('Hapus item ini?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="empty">
        <p>Belum ada data. Tambahkan item baru.</p>
        <a class="btn primary" href="create.php">Tambah Item</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
$(document).ready(function(){
  $('#search').on('keyup', function(){
    var query = $(this).val();
    $.ajax({
      url: 'search.php',
      method: 'POST',
      data: {query: query},
      success: function(data){
        $('#result').html(data);
      }
    });
  });
});
</script>
</body>
</html>
