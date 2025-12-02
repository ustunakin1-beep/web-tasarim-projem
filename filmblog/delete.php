<?php
include "db.php";

$id = $_GET['id'];
$conn->query("DELETE FROM filmler WHERE id=$id");

header("Location: list.php");
exit();
?>