<?php
// Aktifkan error reporting untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'helpers.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data item berdasarkan ID
$stmt = $mysqli->prepare("SELECT * FROM items WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    echo "<p style='padding:20px;'>Data tidak ditemukan.</p>";
    exit;
}

// Hitung posisi item berdasarkan urutan ID
$posisi = 1;
$result = $mysqli->query("SELECT id FROM items ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ((int)$row['id'] === $id) break;
        $posisi++;
    }
}

$errors = [];
$title = $item['title'];
$description = $item['description'];
$imagePath = $item['image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors[] = 'Judul wajib diisi.';

    // Upload gambar baru jika ada
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_', true) . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            // Hapus gambar lama jika ada
            if ($imagePath && file_exists($imagePath)) {
                unlink($imagePath);
            }
            $imagePath = $targetPath;
        } else {
            $errors[] = 'Gagal upload gambar.';
        }
    }

    if (!$errors) {
        $stmt = $mysqli->prepare("UPDATE items SET title = ?, description = ?, image = ? WHERE id = ?");
        $stmt->bind_param('sssi', $title, $description, $imagePath, $id);
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal update data.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Item</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Edit Item #<?= e($posisi) ?></h1>
    <a class="btn" href="index.php">← Kembali</a>
  </header>

  <?php if ($errors): ?>
    <div class="alert">
      <?php foreach ($errors as $err): ?>
        <p><?= e($err) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="card">
    <div class="field">
      <label>Judul</label>
      <input type="text" name="title" value="<?= e($title) ?>">
    </div>
    <div class="field">
      <label>Deskripsi</label>
      <textarea name="description"><?= e($description) ?></textarea>
    </div>
    <div class="field">
      <label>Gambar Saat Ini</label><br>
      <?php if ($imagePath): ?>
        <img src="<?= e($imagePath) ?>" style="max-width:120px;"><br><br>
      <?php else: ?>
        <em>Tidak ada gambar</em><br><br>
      <?php endif; ?>
      <label>Ganti Gambar</label>
      <input type="file" name="image">
    </div>
    <div class="actions">
      <button class="btn primary" type="submit">Update</button>
    </div>
  </form>
</div>
</body>
</html>
