<?php
session_start();

// Déconnexion de l'administrateur
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: connexion_admin.php");
    exit;
}

// Si l'administrateur n'est pas connecté, le rediriger vers la page de connexion
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: connexion_admin.php");
    exit;
}

require "index.php";

/* ================================= */
/* TRAITEMENT DES ACTIONS ADMIN      */
/* ================================= */

// 1. Supprimer un produit
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    $delete = "DELETE FROM produits WHERE id = $id";
    mysqli_query($conn, $delete);
    header("Location: dashbord.php");
    exit;
}

// 2. Ajouter un produit
if (isset($_POST['ajouter'])) {
    $nom         = mysqli_real_escape_string($conn, $_POST['nom']);
    $prix        = (int)$_POST['prix'];
    $image       = mysqli_real_escape_string($conn, $_POST['image']);
    $categorie   = mysqli_real_escape_string($conn, $_POST['categorie']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $stock       = (int)$_POST['stock'];

    $sql = "INSERT INTO produits (nom, prix, image, categorie, description, stock)
            VALUES ('$nom', $prix, '$image', '$categorie', '$description', $stock)";
    mysqli_query($conn, $sql);
    header("Location: dashbord.php");
    exit;
}

// 3. Modifier un produit
if (isset($_POST['modifier'])) {
    $id          = (int)$_POST['id'];
    $nom         = mysqli_real_escape_string($conn, $_POST['nom']);
    $prix        = (int)$_POST['prix'];
    $image       = mysqli_real_escape_string($conn, $_POST['image']);
    $categorie   = mysqli_real_escape_string($conn, $_POST['categorie']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $stock       = (int)$_POST['stock'];

    $sql = "UPDATE produits SET nom='$nom', prix=$prix, image='$image', categorie='$categorie', description='$description', stock=$stock WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: dashbord.php");
    exit;
}

// 4. Valider / Rejeter une réservation
if (isset($_GET['action_reservation']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['action_reservation']);
    $sql = "UPDATE reservations SET statut = '$status' WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: dashbord.php#reservations-section");
    exit;
}

// 5. Valider / Rejeter une commande
if (isset($_GET['action_commande']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['action_commande']);
    $sql = "UPDATE commandes SET statut = '$status' WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: dashbord.php#commandes-section");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashbord Premium - Fournil D'or</title>
<link rel="stylesheet" href="style.css">

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <img src="Adobe Express - file.png">
        <h2>Fournil D'or</h2>
    </div>

    <ul class="menu">

        <li>
            <a href="dashbord.php" class="active">
                <i class="fa-solid fa-chart-line"></i>
                Dashbord
            </a>
        </li>

        <li>
            <a href="#produits-section">
                <i class="fa-solid fa-bread-slice"></i>
                Produits
            </a>
        </li>

        <li>
            <a href="#commandes-section">
                <i class="fa-solid fa-cart-shopping"></i>
                Commandes
            </a>
        </li>

        <li>
            <a href="#reservations-section">
                <i class="fa-solid fa-calendar"></i>
                Réservations
            </a>
        </li>

        <li>
            <a href="index.php" target="_blank">
                <i class="fa-solid fa-globe"></i>
                Site Public
            </a>
        </li>

        <li>
            <a href="dashbord.php?logout=true">
                <i class="fa-solid fa-right-from-bracket"></i>
                Déconnexion
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Rechercher...">
        </div>

        <div class="profile">
            <i class="fa-solid fa-bell"></i>
            <img src="Screenshot_20260507-073452.jpg">
        </div>

    </div>

    <!-- DASHBOARD -->

    <div class="dashboard">

        <!-- LEFT -->

        <div class="left-side">

            <!-- ======================== -->
            <!-- CARDS — données réelles  -->
            <!-- ======================== -->

            <div class="cards">

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Produits</h3>
                            <!-- Nombre réel de produits en base -->
                            <p><?php echo $total_produits; ?></p>
                        </div>
                        <i class="fa-solid fa-bread-slice"></i>
                    </div>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Commandes</h3>
                            <!-- Nombre réel de commandes en base -->
                            <p><?php echo $total_commandes; ?></p>
                        </div>
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Réservations</h3>
                            <!-- Nombre réel de réservations en base -->
                            <p><?php echo $total_reservations; ?></p>
                        </div>
                        <i class="fa-solid fa-calendar"></i>
                    </div>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Revenus</h3>
                            <!-- Somme réelle des montants en base -->
                            <p><?php echo number_format($total_revenus, 0, ',', ' '); ?> FCFA</p>
                        </div>
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>

            </div>

            <!-- CHART -->

            <div class="chart-box">
                <h2>Statistiques des ventes</h2>
                <canvas id="salesChart"></canvas>
            </div>

            <!-- =============================== -->
            <!-- TABLE — derniers produits réels -->
            <!-- =============================== -->

            <div class="table-box" id="produits-section">

                <h2>Derniers produits</h2>

                <table>

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    /*
                     * On rewind le pointeur car mysqli_num_rows()
                     * ne le déplace pas, mais par sécurité on refait
                     * une requête limitée aux 10 derniers produits.
                     */
                    $derniers = mysqli_query($conn,
                        "SELECT * FROM produits ORDER BY id DESC LIMIT 10"
                    );

                    if(mysqli_num_rows($derniers) > 0):

                        while($p = mysqli_fetch_assoc($derniers)): ?>

                        <tr>

                            <td>
                                <img src="<?php echo htmlspecialchars($p['image']); ?>"
                                     alt="<?php echo htmlspecialchars($p['nom']); ?>"
                                     style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                            </td>

                            <td><?php echo htmlspecialchars($p['nom']); ?></td>

                            <td><?php echo htmlspecialchars($p['categorie']); ?></td>

                            <td><?php echo number_format($p['prix'], 0, ',', ' '); ?> FCFA</td>

                            <td><?php echo (int)$p['stock']; ?></td>

                            <td>

                                <!-- BOUTON MODIFIER — pré-remplit le formulaire -->
                                <button class="btn-edit"
                                    onclick="remplirFormulaire(
                                        '<?php echo $p['id']; ?>',
                                        '<?php echo addslashes($p['nom']); ?>',
                                        '<?php echo $p['prix']; ?>',
                                        '<?php echo addslashes($p['image']); ?>',
                                        '<?php echo addslashes($p['categorie']); ?>',
                                        '<?php echo addslashes($p['description']); ?>',
                                        '<?php echo $p['stock']; ?>'
                                    )">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <!-- BOUTON SUPPRIMER -->
                                <a href="index.php?supprimer=<?php echo $p['id']; ?>"
                                   onclick="return confirm('Supprimer ce produit ?');"
                                   class="btn-delete">
                                    <i class="fa-solid fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                        <?php endwhile;

                    else: ?>

                        <tr>
                            <td colspan="6" style="text-align:center;padding:20px;">
                                Aucun produit trouvé.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- =============================== -->
            <!-- TABLE — toutes les commandes    -->
            <!-- =============================== -->

            <div class="table-box" id="commandes-section" style="margin-top: 30px;">

                <h2>Gestion des Commandes (Achats WhatsApp)</h2>

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Téléphone</th>
                            <th>Produits commandés</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Date de commande</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $commandes = mysqli_query($conn, "SELECT * FROM commandes ORDER BY date_commande DESC");

                    if(mysqli_num_rows($commandes) > 0):

                        while($c = mysqli_fetch_assoc($commandes)): 
                            $status_class = '';
                            if ($c['statut'] === 'Confirmée') $status_class = 'status-confirm';
                            elseif ($c['statut'] === 'Refusée') $status_class = 'status-reject';
                            else $status_class = 'status-pending';
                        ?>

                        <tr>
                            <td>#<?php echo $c['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($c['client_nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($c['client_telephone']); ?></td>
                            <td style="max-width: 250px; font-size: 13px; line-height: 1.4;">
                                <?php echo nl2br(htmlspecialchars($c['produits_details'])); ?>
                            </td>
                            <td><strong style="color: #5a3b2e;"><?php echo number_format($c['total'], 0, ',', ' '); ?> F</strong></td>
                            <td>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($c['statut']); ?>
                                </span>
                            </td>
                            <td style="font-size: 12px;"><?php echo date('d/m/Y H:i', strtotime($c['date_commande'])); ?></td>
                            <td>
                                <?php if ($c['statut'] === 'En attente'): ?>
                                    <!-- Valider -->
                                    <a href="index.php?action_commande=Confirmée&id=<?php echo $c['id']; ?>" 
                                       class="btn-action-confirm" title="Confirmer la commande"
                                       onclick="return confirm('Confirmer cette commande ?');">
                                        <i class="fa-solid fa-check"></i>
                                    </a>
                                    <!-- Rejeter -->
                                    <a href="index.php?action_commande=Refusée&id=<?php echo $c['id']; ?>" 
                                       class="btn-action-reject" title="Rejeter la commande"
                                       onclick="return confirm('Rejeter cette commande ?');">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #b17a62; font-size: 12px; font-style: italic;">Traitée</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php endwhile;

                    else: ?>

                        <tr>
                            <td colspan="8" style="text-align:center;padding:20px;">
                                Aucune commande enregistrée.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- =============================== -->
            <!-- TABLE — toutes les réservations -->
            <!-- =============================== -->

            <div class="table-box" id="reservations-section" style="margin-top: 30px;">

                <h2>Gestion des Réservations</h2>

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Téléphone</th>
                            <th>Date & Heure</th>
                            <th>Couverts</th>
                            <th>Instructions</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $reservations = mysqli_query($conn, "SELECT * FROM reservations ORDER BY date_creation DESC");

                    if(mysqli_num_rows($reservations) > 0):

                        while($r = mysqli_fetch_assoc($reservations)): 
                            $status_class = '';
                            if ($r['statut'] === 'Confirmée') $status_class = 'status-confirm';
                            elseif ($r['statut'] === 'Refusée') $status_class = 'status-reject';
                            else $status_class = 'status-pending';
                        ?>

                        <tr>
                            <td>#<?php echo $r['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($r['client_nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($r['client_telephone']); ?></td>
                            <td>
                                <strong><?php echo date('d/m/Y', strtotime($r['date_reservation'])); ?></strong> à 
                                <strong><?php echo htmlspecialchars($r['heure_reservation']); ?></strong>
                            </td>
                            <td><?php echo (int)$r['nombre_personnes']; ?> pers.</td>
                            <td style="max-width: 200px; font-size: 13px; line-height: 1.4;">
                                <?php echo htmlspecialchars($r['details'] ?: 'Aucune'); ?>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($r['statut']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($r['statut'] === 'En attente'): ?>
                                    <!-- Valider -->
                                    <a href="index.php?action_reservation=Confirmée&id=<?php echo $r['id']; ?>" 
                                       class="btn-action-confirm" title="Confirmer la réservation"
                                       onclick="return confirm('Confirmer cette réservation ?');">
                                        <i class="fa-solid fa-check"></i>
                                    </a>
                                    <!-- Rejeter -->
                                    <a href="index.php?action_reservation=Refusée&id=<?php echo $r['id']; ?>" 
                                       class="btn-action-reject" title="Rejeter la réservation"
                                       onclick="return confirm('Rejeter cette réservation ?');">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #b17a62; font-size: 12px; font-style: italic;">Traitée</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php endwhile;

                    else: ?>

                        <tr>
                            <td colspan="8" style="text-align:center;padding:20px;">
                                Aucune réservation enregistrée.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="right-side">

            <!-- PROFILE -->

            <div class="profile-box">

                <div class="profile-header">
                    <img src="IMG-20251220-WA0041~2.jpg">
                    <div class="profile-info">
                        <h3>Marie Ettien</h3>
                        <p>Administratrice</p>
                    </div>
                </div>

                <div class="info-list">

                    <div class="info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <span>contact@fournildor.com</span>
                    </div>

                    <div class="info-item">
                        <i class="fa-solid fa-phone"></i>
                        <span>+225 0141054812</span>
                    </div>

                    <div class="info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Yamoussoukro, Côte d'Ivoire</span>
                    </div>

                </div>

            </div>

            <!-- ================================== -->
            <!-- FORMULAIRE — Ajouter / Modifier    -->
            <!-- ================================== -->

            <div class="form-box">

                <!-- Le titre change dynamiquement selon le mode -->
                <h2 id="form-title">Ajouter un produit</h2>

                <!--
                    action="dashbord.php" pour que les traitements
                    de index.php s'appliquent et redirigent ici.
                    Le champ caché "id" sert uniquement à la modification.
                -->
                <form action="dashbord.php" method="POST" id="produit-form">

                    <!-- Champ caché : présent = modification, absent = ajout -->
                    <input type="hidden" name="id" id="field-id">

                    <input
                        type="text"
                        name="nom"
                        id="field-nom"
                        placeholder="Nom produit"
                        required>

                    <input
                        type="number"
                        name="prix"
                        id="field-prix"
                        placeholder="Prix"
                        required>

                    <input
                        type="text"
                        name="image"
                        id="field-image"
                        placeholder="Lien image">

                    <select name="categorie" id="field-categorie">
                        <option value="Pains">Pains</option>
                        <option value="Viennoiseries">Viennoiseries</option>
                        <option value="Pâtisseries">Pâtisseries</option>
                    </select>

                    <textarea
                        name="description"
                        id="field-description"
                        placeholder="Description">
                    </textarea>

                    <input
                        type="number"
                        name="stock"
                        id="field-stock"
                        placeholder="Stock"
                        required>

                    <!-- Le bouton change de nom (et de name) selon le mode -->
                    <button type="submit" name="ajouter" id="btn-submit">
                        Ajouter Produit
                    </button>

                    <!-- Bouton annuler visible seulement en mode modification -->
                    <button type="button" id="btn-annuler"
                            onclick="resetFormulaire()"
                            style="display:none;">
                        Annuler
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- ============================= -->
<!-- CHART JS                      -->
<!-- ============================= -->

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'],

        datasets: [{
            label: 'Ventes',
            data: [12, 19, 8, 15, 22, 30, 25],
            borderWidth: 3,
            tension: 0.4
        }]

    },

    options: { responsive: true }

});

</script>

<!-- ============================================= -->
<!-- JS — Communication tableau <-> formulaire     -->
<!-- ============================================= -->

<script>

/**
 * Pré-remplit le formulaire en mode MODIFICATION.
 * Appelée au clic sur le bouton "modifier" dans le tableau.
 */
function remplirFormulaire(id, nom, prix, image, categorie, description, stock){

    /* Titre et bouton */
    document.getElementById('form-title').textContent = 'Modifier le produit';
    document.getElementById('btn-submit').textContent  = 'Enregistrer';
    document.getElementById('btn-submit').name         = 'modifier';
    document.getElementById('btn-annuler').style.display = 'block';

    /* Champs */
    document.getElementById('field-id').value          = id;
    document.getElementById('field-nom').value         = nom;
    document.getElementById('field-prix').value        = prix;
    document.getElementById('field-image').value       = image;
    document.getElementById('field-description').value = description;
    document.getElementById('field-stock').value       = stock;

    /* Sélection de la catégorie */
    const select = document.getElementById('field-categorie');
    for(let i = 0; i < select.options.length; i++){
        if(select.options[i].value === categorie){
            select.selectedIndex = i;
            break;
        }
    }

    /* Scroll vers le formulaire */
    document.getElementById('produit-form').scrollIntoView({ behavior: 'smooth' });
}

/**
 * Réinitialise le formulaire en mode AJOUT.
 */
function resetFormulaire(){

    document.getElementById('form-title').textContent   = 'Ajouter un produit';
    document.getElementById('btn-submit').textContent   = 'Ajouter Produit';
    document.getElementById('btn-submit').name          = 'ajouter';
    document.getElementById('btn-annuler').style.display = 'none';

    document.getElementById('produit-form').reset();
    document.getElementById('field-id').value = '';
}

</script>

</body>
</html>