<?php
include "db.php";

$id = $_POST['id'];
$film_adi = $_POST['film_adi'];
$tur = $_POST['tur'];
$imdb = $_POST['imdb'];

$sql = "UPDATE filmler SET film_adi='$film_adi', tur='$tur', imdb='$imdb' WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    echo "Güncelleme başarılı. <a href='list.php'>Listeye dön</a>";
} else {
    echo "Hata: " . $conn->error;
}
?>