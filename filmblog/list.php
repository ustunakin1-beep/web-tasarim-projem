<?php
include "db.php";
$result = $conn->query("SELECT * FROM filmler");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Film Listesi</title>
</head>
<body>
  <h2>🎞️ Eklenen Filmler</h2>
  <a href="index.html">+ Yeni Film Ekle</a>
  <table border ="1" cellpadding="10" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Film Adı</th>
      <th>Tür</th>
      <th>IMDB</th>
      <th>İşlem</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['film_adi'] ?></td>
      <td><?= $row['tur'] ?></td>
      <td><?= $row['imdb'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id'] ?>"> Güncelle</a> | 
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')"> Sil</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>