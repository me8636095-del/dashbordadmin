<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "boulangerie";

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");

if(!$conn){
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>