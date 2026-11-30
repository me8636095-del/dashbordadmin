<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "boulangerie"
);

if(!$conn){
    die("Erreur de connexion à la base de données");
}

?>