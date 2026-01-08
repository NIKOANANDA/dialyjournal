<?php
require_once 'config.php';
require_once 'helpers.php';

$query = $_POST['query'] ?? '';

$sql = "SELECT * FROM items WHERE title LIKE ? OR description LIKE ? ORDER BY id ASC";
$stmt = $mysqli->prepare($sql);
$searchTerm = "%$query%";
$stmt->bind_param('ss', $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table class='table'>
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
            <tbody>";
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>". $no++ ."</td>
                <td>". e($row['title']) ."</td>
                <td>". e($row['description']) ."</td>
                <td>";
        if ($row['image']) {
            echo "<img src='". e($row['image']) ."' style='max-width:100px;'>";
        } else {
            echo "<em>Tidak ada gambar</em>";
        }
        echo "</td>
              <td>". e($row['created_at']) ."</td>
              <td>
                <a class='btn' href='edit.php?id=". e($row['id']) ."'>Edit</a>
                <a class='btn danger' href='delete.php?id=". e($row['id']) ."' onclick='return confirm(\"Hapus item ini?\")'>Hapus</a>
              </td>
            </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>Tidak ada hasil ditemukan.</p>";
}
?>
