<?php
include "db.php";

if($_SERVER["REQUEST_METHOD"]== "POST")
$film_adi = $_POST['film_adi'];
$tur = $_POST['tur'];
$imdb = $_POST['imdb'];

$sql = "INSERT INTO filmler (film_adi, tur, imdb) VALUES ('$film_adi', '$tur', '$imdb')";
if ($conn->query($sql) === TRUE) {
    echo "Film başarıyla eklendi. <a href='list.php'>Listeye dön</a>";
} else {
    echo "Hata: " . $conn->error;
}
$conn->close();
?>