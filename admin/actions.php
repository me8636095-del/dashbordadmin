<?php
/* Toutes les actions d'administration. Inclus par admin/index.php après require_admin(). */

if (!isset($conn) || !is_admin()) {
    http_response_code(403);
    exit;
}

function redirect_admin(string $suffix = ''): never
{
    header('Location: index.php' . $suffix);
    exit;
}

// Ajouter ou modifier un produit
if (isset($_POST['ajouter']) || isset($_POST['modifier'])) {
    $editing     = isset($_POST['modifier']);
    $id          = (int) post('id');
    $nom         = post('nom');
    $prix        = (int) post('prix');
    $categorie   = post('categorie');
    $description = post('description');
    $stock       = max(0, (int) post('stock'));
    $image       = post('image');   // lien web ou nom de fichier existant

    if ($nom === '' || $prix <= 0 || !in_array($categorie, CATEGORIES, true) || ($editing && $id <= 0)) {
        redirect_admin('?msg=vide#produits-section');
    }

    $uploaded = upload_image('fichier');
    if ($uploaded === false) {
        redirect_admin('?msg=image#produits-section');
    }
    if ($uploaded !== null) {
        $image = $uploaded;          // le fichier envoyé a priorité sur le lien
    }

    if ($editing) {
        $old = query($conn, 'SELECT image FROM produits WHERE id = ?', 'i', $id)->fetch_assoc();
        query($conn,
            'UPDATE produits SET nom = ?, prix = ?, image = ?, categorie = ?, description = ?, stock = ? WHERE id = ?',
            'sisssii', $nom, $prix, $image, $categorie, $description, $stock, $id);
        if ($old && $old['image'] !== $image) {
            delete_image($old['image']);
        }
        redirect_admin('?msg=modifie#produits-section');
    }

    query($conn,
        'INSERT INTO produits (nom, prix, image, categorie, description, stock) VALUES (?, ?, ?, ?, ?, ?)',
        'sisssi', $nom, $prix, $image, $categorie, $description, $stock);
    redirect_admin('?msg=ajoute#produits-section');
}

// Supprimer un produit
if (isset($_GET['supprimer'])) {
    $id  = (int) $_GET['supprimer'];
    $old = query($conn, 'SELECT image FROM produits WHERE id = ?', 'i', $id)->fetch_assoc();
    query($conn, 'DELETE FROM produits WHERE id = ?', 'i', $id);
    delete_image($old['image'] ?? null);
    redirect_admin('?msg=supprime#produits-section');
}

// Confirmer ou refuser une commande / une réservation
foreach (['commande' => 'commandes', 'reservation' => 'reservations'] as $key => $table) {
    if (isset($_GET["action_$key"], $_GET['id'])) {
        $status = $_GET["action_$key"];
        if (in_array($status, ['Confirmée', 'Refusée'], true)) {
            $id = (int) $_GET['id'];
            query($conn, "UPDATE $table SET statut = ? WHERE id = ?", 'si', $status, $id);
        }
        redirect_admin("#$table-section");
    }
}
