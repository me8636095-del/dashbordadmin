<?php
require_once "connexion.php";

/* ============================================
   INITIALISATION DES VARIABLES
============================================ */
$messageConfirmation = "";
$avisMessage         = "";

/* ============================================
   RÉSERVATION
============================================ */
if(isset($_POST['reserver'])){

    $nom       = mysqli_real_escape_string($conn, trim($_POST['nom']));
    $telephone = mysqli_real_escape_string($conn, trim($_POST['telephone']));
    $date      = mysqli_real_escape_string($conn, $_POST['date']);
    $heure     = mysqli_real_escape_string($conn, $_POST['heure']);
    $personnes = (int)$_POST['personnes'];

    if($nom && $telephone && $date && $heure && $personnes > 0){
        $sql = "INSERT INTO reservations
                    (nom, telephone, date_reservation, heure_reservation, nombre_personnes)
                VALUES
                    ('$nom', '$telephone', '$date', '$heure', $personnes)";
        $messageConfirmation = mysqli_query($conn, $sql) ? "success" : "error";
    } else {
        $messageConfirmation = "empty";
    }
}

/* ============================================
   AVIS CLIENT
============================================ */
if(isset($_POST['publier_avis'])){

    $nom_client  = mysqli_real_escape_string($conn, trim($_POST['nom_client']));
    $commentaire = mysqli_real_escape_string($conn, trim($_POST['commentaire']));
    $note        = (int)$_POST['note'];

    if($nom_client && $commentaire && $note >= 1 && $note <= 5){
        $sql = "INSERT INTO avis (nom_client, commentaire, note)
                VALUES ('$nom_client', '$commentaire', $note)";
        $avisMessage = mysqli_query($conn, $sql) ? "success" : "error";
    } else {
        $avisMessage = "empty";
    }
}

/* ============================================
   LECTURE DES AVIS
   — on vérifie que $conn est valide avant
     d'exécuter la requête
============================================ */
$tousLesAvis = null;

if($conn){
    $tousLesAvis = mysqli_query(
        $conn,
        "SELECT * FROM avis ORDER BY date_avis DESC"
    );
}
?>