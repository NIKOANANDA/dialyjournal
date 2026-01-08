<?php
require_once 'config.php';
require_once 'helpers.php';

$errors = [];
$title = '';
$description = '';
$imagePath = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors[] = 'Judul wajib diisi.';

    // Upload gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_', true) . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = $targetPath;
        } else {
            $errors[] = 'Gagal upload gambar.';
        }
    }

    if (!$errors) {
        $stmt = $mysqli->prepare("INSERT INTO items (title, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $title, $description, $imagePath);
        if ($stmt->execute()) {
            header('Location: index.php'); exit;
        } else $errors[] = 'Gagal menyimpan data.';
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Item</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Tambah Item</h1>
    <a class="btn" href="index.php">← Kembali</a>
  </header>

  <?php if ($errors): ?>
    <div class="alert"><?php foreach ($errors as $err) echo "<p>".e($err)."</p>"; ?></div>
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
      <label>Gambar</label>
      <input type="file" name="image">
    </div>
    <div class="actions">
      <button class="btn primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
</body>
</html>
