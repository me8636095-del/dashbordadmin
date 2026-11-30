<?php
/* ================================= */
/* CONNEXION BASE DE DONNÉES         */
/* ================================= */

$host = "localhost";
$user = "root";
$password = "";
$database = "boulangerie";

// Connexion au serveur MySQL local
$conn = @mysqli_connect($host, $user, $password);

if (!$conn) {
    die("La connexion au serveur de base de données a échoué : " . mysqli_connect_error());
}

// Création de la base de données si elle n'existe pas encore
$db_create = mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

if (!$db_create) {
    die("Impossible de créer la base de données : " . mysqli_error($conn));
}

// Sélection de la base de données
if (!mysqli_select_db($conn, $database)) {
    die("Impossible de sélectionner la base de données : " . mysqli_error($conn));
}

/* ================================= */
/* INITIALISATION AUTO DES TABLES    */
/* ================================= */

// Table PRODUITS (ne pas la supprimer pour ne pas perdre les produits saisis)
$table_produits = "CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prix INT NOT NULL,
    image TEXT NULL,
    categorie VARCHAR(100) NOT NULL,
    description TEXT NULL,
    stock INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($conn, $table_produits);

// Table COMMANDES
$table_commandes = "CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(255) NOT NULL,
    client_telephone VARCHAR(50) NOT NULL,
    produits_details TEXT NOT NULL,
    total INT NOT NULL,
    statut VARCHAR(50) DEFAULT 'En attente',
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($conn, $table_commandes);

// Table RESERVATIONS
$table_reservations = "CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(255) NOT NULL,
    client_telephone VARCHAR(50) NOT NULL,
    date_reservation DATE NOT NULL,
    heure_reservation TIME NOT NULL,
    nombre_personnes INT NOT NULL DEFAULT 1,
    details TEXT NULL,
    statut VARCHAR(50) DEFAULT 'En attente',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($conn, $table_reservations);

// Table AVIS
$table_avis = "CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(255) NOT NULL,
    commentaire TEXT NOT NULL,
    note INT NOT NULL DEFAULT 5,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($conn, $table_avis);


/* ================================= */
/* SEEDING / DONNÉES DÉMO PAR DÉFAUT */
/* ================================= */

// Remplissage automatique des produits si vide
$check_empty_prod = mysqli_query($conn, "SELECT COUNT(*) as count FROM produits");
$row_prod = mysqli_fetch_assoc($check_empty_prod);
if ($row_prod['count'] == 0) {
    $seed_produits = "INSERT INTO produits (nom, prix, image, categorie, description, stock) VALUES
    ('Pain au levain', 2500, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&q=80', 'Pains', 'Un délicieux pain artisanal au levain naturel cuit au feu de bois.', 15),
    ('Croissant au beurre', 1500, 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80', 'Viennoiseries', 'Feuilletage croustillant pur beurre de baratte.', 45),
    ('Pain au chocolat', 600, 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?w=400&q=80', 'Viennoiseries', 'Un classique irrésistible garni de barres de chocolat noir.', 60),
    ('Tarte aux fraises', 3500, 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=400&q=80', 'Pâtisseries', 'Une tarte croustillante avec crème pâtissière onctueuse et fraises fraîches.', 8),
    ('Baguette de tradition', 150, 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400&q=80', 'Pains', 'La baguette de tradition française croustillante et alvéolée.', 120),
    ('Mille-feuille', 1200, 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400&q=80', 'Pâtisseries', 'Trois couches de pâte feuilletée caramélisée et crème pâtissière parfumée.', 12);";
    mysqli_query($conn, $seed_produits);
}

// Remplissage automatique des commandes si vide
$check_empty_cmd = mysqli_query($conn, "SELECT COUNT(*) as count FROM commandes");
$row_cmd = mysqli_fetch_assoc($check_empty_cmd);
if ($row_cmd['count'] == 0) {
    $seed_commandes = "INSERT INTO commandes (client_nom, client_telephone, produits_details, total, statut) VALUES
    ('Koffi Kouamé', '+225 0707070707', '2x Baguette de tradition (300 FCFA), 1x Croissant au beurre (1500 FCFA)', 1800, 'Confirmée'),
    ('Awa Diop', '+225 0505050505', '1x Tarte aux fraises (3500 FCFA)', 3500, 'Confirmée'),
    ('Jean-Marc Yao', '+225 0102030405', '2x Pain au chocolat (1200 FCFA), 1x Pain au levain (2500 FCFA)', 3700, 'En attente');";
    mysqli_query($conn, $seed_commandes);
}

// Remplissage automatique des réservations si vide
$check_empty_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM reservations");
$row_res = mysqli_fetch_assoc($check_empty_res);
if ($row_res['count'] == 0) {
    $seed_reservations = "INSERT INTO reservations (client_nom, client_telephone, date_reservation, heure_reservation, nombre_personnes, details, statut) VALUES
    ('Marie-Laure Koné', '+225 0541054812', '2026-06-01', '16:00:00', 4, 'Réservation de table près de la fenêtre.', 'Confirmée'),
    ('Yao N\'Guessan', '+225 0708091011', '2026-06-02', '09:30:00', 2, 'Réunion d\'affaires informelle.', 'En attente');";
    mysqli_query($conn, $seed_reservations);
}

// Remplissage automatique des avis si vide
$check_empty_avis = mysqli_query($conn, "SELECT COUNT(*) as count FROM avis");
$row_avis = mysqli_fetch_assoc($check_empty_avis);
if ($row_avis['count'] == 0) {
    $seed_avis = "INSERT INTO avis (client_nom, commentaire, note) VALUES
    ('Awa Diop', 'Les meilleurs croissants de Yamoussoukro ! Toujours chauds et croustillants.', 5),
    ('Koffi Kouamé', 'Le pain au levain a une mie bien alvéolée et une croûte croustillante, magnifique !', 5),
    ('Yao Yao', 'Très bonne boulangerie, service rapide. Les pâtisseries sont excellentes.', 4),
    ('Fatou Coulibaly', 'Un accueil toujours chaleureux. Je recommande la tarte aux fraises !', 5);";
    mysqli_query($conn, $seed_avis);
}
?>