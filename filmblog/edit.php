<?php
include "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM filmler WHERE id=$id");
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Film Güncelle</title>
</head>
<body>
  <h2> Film Bilgilerini Güncelle</h2>
  <form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <label>Film Adı:</label><br>
    <input type="text" name="film_adi" value="<?= $data['film_adi'] ?>" required><br><br>
    <label>Türü:</label><br>
    <input type="text" name="tur" value="<?= $data['tur'] ?>" required><br><br>
    <label>IMDB:</label><br>
    <input type="number" name="imdb" step="0.1" value="<?= $data['imdb'] ?>" required><br><br>
    <input type="submit" value="Güncelle">
  </form>
</body>
</html>