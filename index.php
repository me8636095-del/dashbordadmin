<?php
require "connexion.php";

/* ================================= */
/* AJOUT PRODUIT                     */
/* ================================= */

if(isset($_POST['ajouter'])){

    $nom         = $_POST['nom'];
    $prix        = $_POST['prix'];
    $image       = $_POST['image'];
    $categorie   = $_POST['categorie'];
    $description = $_POST['description'];
    $stock       = $_POST['stock'];

    $sql = "INSERT INTO produits
    (
        nom,
        prix,
        image,
        categorie,
        description,
        stock
    )
    VALUES
    (
        '$nom',
        '$prix',
        '$image',
        '$categorie',
        '$description',
        '$stock'
    )";

    mysqli_query($conn, $sql);

    /* Redirection pour eviter la resoumission du formulaire */
    header("Location: dashbord.php");
    exit;
}

/* ================================= */
/* SUPPRIMER PRODUIT                 */
/* ================================= */

if(isset($_GET['supprimer'])){

    $id = $_GET['supprimer'];

    $delete = "DELETE FROM produits WHERE id = $id";

    mysqli_query($conn, $delete);

    header("Location: dashbord.php");
    exit;
}

/* ================================= */
/* MODIFIER PRODUIT                  */
/* ================================= */

if(isset($_POST['modifier'])){

    $id          = $_POST['id'];
    $nom         = $_POST['nom'];
    $prix        = $_POST['prix'];
    $image       = $_POST['image'];
    $categorie   = $_POST['categorie'];
    $description = $_POST['description'];
    $stock       = $_POST['stock'];

    $update = "UPDATE produits SET
        nom         = '$nom',
        prix        = '$prix',
        image       = '$image',
        categorie   = '$categorie',
        description = '$description',
        stock       = '$stock'
    WHERE id = $id";

    mysqli_query($conn, $update);

    header("Location: dashbord.php");
    exit;
}

/* ================================= */
/* AFFICHER PRODUITS                 */
/* ================================= */

$produits = mysqli_query($conn, "SELECT * FROM produits ORDER BY id DESC");

/* ================================= */
/* TOTAL PRODUITS                    */
/* ================================= */

$total_produits = mysqli_num_rows($produits);

/* ================================= */
/* TOTAL COMMANDES                   */
/* (adapte selon ta table commandes) */
/* ================================= */

$total_commandes = 0;
if($res = mysqli_query($conn, "SELECT COUNT(*) as total FROM commandes")){
    $row = mysqli_fetch_assoc($res);
    $total_commandes = $row['total'];
}

/* ================================= */
/* TOTAL RESERVATIONS                */
/* ================================= */

$total_reservations = 0;
if($res = mysqli_query($conn, "SELECT COUNT(*) as total FROM reservations")){
    $row = mysqli_fetch_assoc($res);
    $total_reservations = $row['total'];
}

/* ================================= */
/* TOTAL REVENUS                     */
/* Calcule la somme de (prix * stock) */
/* directement depuis la table produits */
/* ================================= */

$total_revenus = 0;
if($res = mysqli_query($conn, "SELECT SUM(prix * stock) as total FROM produits")){
    $row = mysqli_fetch_assoc($res);
    $total_revenus = $row['total'] ?? 0;
}
?>