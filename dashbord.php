<?php
/* ============================================================
   FOURNIL D'OR — dashbord.php
   Garde la structure originale + CRUD complet avec upload image
============================================================ */

/* ── 1. CONNEXION DIRECTE (pas de require index.php) ──────── */
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "boulangerie");
if (!$conn) die("Erreur de connexion : " . mysqli_connect_error());
mysqli_set_charset($conn, "utf8mb4");

/* ── 2. HELPER : requête COUNT sécurisée ───────────────────── */
function countSafe(mysqli $c, string $sql): int|float
{
    $r = mysqli_query($c, $sql);
    if (!$r || !($row = mysqli_fetch_row($r))) return 0;
    return $row[0] + 0;
}

/* ── 3. HELPER : UPLOAD IMAGE ──────────────────────────────── */
function uploadImage(string $champ = 'image', string $dossier = 'uploads/'): string|false
{
    if (empty($_FILES[$champ]['name'])) return false;
    if ($_FILES[$champ]['error'] !== UPLOAD_ERR_OK) return false;
    if (!is_dir($dossier)) mkdir($dossier, 0755, true);

    $ext       = strtolower(pathinfo($_FILES[$champ]['name'], PATHINFO_EXTENSION));
    $autorises = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $autorises)) return false;

    $fichier = uniqid('img_', true) . '.' . $ext;
    if (move_uploaded_file($_FILES[$champ]['tmp_name'], $dossier . $fichier)) {
        return $fichier;
    }
    return false;
}

/* ── 4. CRUD PRODUITS ──────────────────────────────────────── */

// SUPPRIMER
if (isset($_GET['supprimer'])) {
    $id  = (int)$_GET['supprimer'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM produits WHERE id = $id"));
    if ($row && $row['image'] && file_exists('uploads/' . $row['image'])) {
        unlink('uploads/' . $row['image']);
    }
    mysqli_query($conn, "DELETE FROM produits WHERE id = $id");
    header("Location: dashbord.php?msg=supprime");
    exit;
}

// AJOUTER
if (isset($_POST['ajouter'])) {
    $nom         = mysqli_real_escape_string($conn, trim($_POST['nom']         ?? ''));
    $prix        = (int)($_POST['prix']   ?? 0);
    $categorie   = mysqli_real_escape_string($conn, $_POST['categorie']        ?? 'Pains');
    $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $stock       = (int)($_POST['stock']  ?? 0);
    $image       = uploadImage('image') ?: 'placeholder.jpg';

    if ($nom && $prix > 0) {
        mysqli_query($conn,
            "INSERT INTO produits (nom, prix, categorie, description, image, stock)
             VALUES ('$nom', $prix, '$categorie', '$description', '$image', $stock)"
        );
        header("Location: dashbord.php?msg=ajoute");
    } else {
        header("Location: dashbord.php?msg=vide");
    }
    exit;
}

// MODIFIER
if (isset($_POST['modifier'])) {
    $id          = (int)($_POST['id']     ?? 0);
    $nom         = mysqli_real_escape_string($conn, trim($_POST['nom']         ?? ''));
    $prix        = (int)($_POST['prix']   ?? 0);
    $categorie   = mysqli_real_escape_string($conn, $_POST['categorie']        ?? 'Pains');
    $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $stock       = (int)($_POST['stock']  ?? 0);

    $nouvelleImage = uploadImage('image');
    if ($nouvelleImage) {
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM produits WHERE id = $id"));
        if ($old && $old['image'] && $old['image'] !== 'placeholder.jpg'
            && file_exists('uploads/' . $old['image'])) {
            unlink('uploads/' . $old['image']);
        }
        $imageSQL = ", image = '$nouvelleImage'";
    } else {
        $imageSQL = '';
    }

    if ($id && $nom && $prix > 0) {
        mysqli_query($conn,
            "UPDATE produits
             SET nom='$nom', prix=$prix, categorie='$categorie',
                 description='$description', stock=$stock $imageSQL
             WHERE id=$id"
        );
        header("Location: dashbord.php?msg=modifie");
    } else {
        header("Location: dashbord.php?msg=vide");
    }
    exit;
}

/* ── 5. STATISTIQUES RÉELLES ───────────────────────────────── */
$total_produits     = (int)countSafe($conn, "SELECT COUNT(*) FROM produits");
$total_commandes    = (int)countSafe($conn, "SELECT COUNT(*) FROM commandes");
$total_reservations = (int)countSafe($conn, "SELECT COUNT(*) FROM reservations");
$total_revenus      = (float)countSafe($conn, "SELECT COALESCE(SUM(total),0) FROM commandes");

/* ── 6. NOTIFICATION ───────────────────────────────────────── */
$notifications = [
    'ajoute'   => ['success', 'Produit ajouté avec succès !'],
    'modifie'  => ['success', 'Produit modifié avec succès !'],
    'supprime' => ['success', 'Produit supprimé.'],
    'vide'     => ['warning', 'Veuillez remplir les champs obligatoires.'],
];
$msg        = $_GET['msg'] ?? '';
$notifClass = $notifText = '';
if (isset($notifications[$msg])) [$notifClass, $notifText] = $notifications[$msg];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashbord Premium - Fournil D'or</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
                <i class="fa-solid fa-chart-line"></i> Dashbord
            </a>
        </li>
        <li>
            <a href="index.php">
                <i class="fa-solid fa-store"></i> Site vitrine
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fa-solid fa-bread-slice"></i> Produits
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fa-solid fa-cart-shopping"></i> Commandes
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fa-solid fa-calendar"></i> Réservations
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fa-solid fa-star"></i> Avis
            </a>
        </li>
        <li>
            <a href="#">
                <i class="fa-solid fa-gear"></i> Paramètres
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

    <!-- NOTIFICATION -->
    <?php if ($notifText): ?>
    <div class="alert alert-<?php echo $notifClass; ?>" style="margin:1rem 2rem;">
        <span class="alert-icon"><?php echo $notifClass === 'success' ? '✓' : '⚠'; ?></span>
        <div><?php echo htmlspecialchars($notifText); ?></div>
    </div>
    <?php endif; ?>

    <!-- DASHBOARD -->
    <div class="dashbord">

        <!-- LEFT -->
        <div class="left-side">

            <!-- CARDS — données réelles -->
            <div class="cards">

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Produits</h3>
                            <p><?php echo $total_produits; ?></p>
                        </div>
                        <i class="fa-solid fa-bread-slice"></i>
                    </div>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Commandes</h3>
                            <p><?php echo $total_commandes; ?></p>
                        </div>
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Réservations</h3>
                            <p><?php echo $total_reservations; ?></p>
                        </div>
                        <i class="fa-solid fa-calendar"></i>
                    </div>
                </div>

                <div class="card">
                    <div class="card-top">
                        <div>
                            <h3>Revenus</h3>
                            <p><?php echo number_format($total_revenus, 0, ',', ' '); ?> FCFA</p>
                        </div>
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>

            </div>

            <!-- CHART — données réelles (réservations 7 jours) -->
            <div class="chart-box">
                <h2>Statistiques des ventes</h2>
                <canvas id="salesChart"></canvas>
            </div>

            <!-- TABLE — derniers produits réels -->
            <div class="table-box">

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
                    $derniers = mysqli_query($conn, "SELECT * FROM produits ORDER BY id DESC LIMIT 10");

                    if ($derniers && mysqli_num_rows($derniers) > 0):
                        while ($p = mysqli_fetch_assoc($derniers)):

                            // Résolution chemin image
                            $nomImage = $p['image'] ?? 'placeholder.jpg';
                            if (empty($nomImage)) $nomImage = 'placeholder.jpg';
                            if (file_exists('uploads/' . $nomImage)) {
                                $imgSrc = 'uploads/' . htmlspecialchars($nomImage);
                            } else {
                                $imgSrc = htmlspecialchars($nomImage);
                            }
                    ?>
                        <tr>
                            <td>
                                <img src="<?php echo $imgSrc; ?>"
                                     alt="<?php echo htmlspecialchars($p['nom']); ?>"
                                     onerror="this.src='placeholder.jpg'"
                                     style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                            </td>
                            <td><?php echo htmlspecialchars($p['nom']); ?></td>
                            <td><?php echo htmlspecialchars($p['categorie']); ?></td>
                            <td><?php echo number_format($p['prix'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo (int)$p['stock']; ?></td>
                            <td>
                                <!-- BOUTON MODIFIER -->
                                <button class="btn-edit"
                                    onclick="remplirFormulaire(
                                        '<?php echo $p['id']; ?>',
                                        '<?php echo addslashes(htmlspecialchars($p['nom'])); ?>',
                                        '<?php echo $p['prix']; ?>',
                                        '<?php echo addslashes(htmlspecialchars($p['categorie'])); ?>',
                                        '<?php echo addslashes(htmlspecialchars($p['description'] ?? '')); ?>',
                                        '<?php echo $p['stock']; ?>',
                                        '<?php echo $imgSrc; ?>'
                                    )">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <!-- BOUTON SUPPRIMER -->
                                <a href="dashbord.php?supprimer=<?php echo $p['id']; ?>"
                                   onclick="return confirm('Supprimer ce produit ?');"
                                   class="btn-delete">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php
                        endwhile;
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
            </div><br><br>

            <!-- FORMULAIRE — Ajouter / Modifier -->
            <div class="form-box">

                <h2 id="form-title">Ajouter un produit</h2>

                <!--
                    enctype="multipart/form-data" OBLIGATOIRE pour l'upload fichier.
                    Le champ caché "id" sert uniquement en mode modification.
                -->
                <form action="dashbord.php" method="POST"
                      enctype="multipart/form-data" id="produit-form">

                    <!-- Champ caché : rempli = modification, vide = ajout -->
                    <input type="hidden" name="id" id="field-id">

                    <input type="text" name="nom" id="field-nom"
                           placeholder="Nom produit" required>

                    <input type="number" name="prix" id="field-prix"
                           placeholder="Prix" required>

                    <select name="categorie" id="field-categorie">
                        <option value="Pains">Pains</option>
                        <option value="Viennoiseries">Viennoiseries</option>
                        <option value="Pâtisseries">Pâtisseries</option>
                    </select>

                    <textarea name="description" id="field-description"
                              placeholder="Description"></textarea>

                    <input type="number" name="stock" id="field-stock"
                           placeholder="Stock" required>

                    <!-- Aperçu image actuelle (visible en mode modification) -->
                    <div id="image-preview-wrap" style="display:none;margin-bottom:.5rem;">
                        <p style="font-size:.8rem;color:#888;">Image actuelle :</p>
                        <img id="image-preview" src="" alt="Aperçu"
                             style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                    </div>

                    <label for="field-image" style="font-size:.85rem;color:#555;display:block;margin-bottom:4px;">
                        Image du produit (laisser vide pour conserver l'existante)
                    </label>
                    <input type="file" name="image" id="field-image"
                           accept="image/jpeg,image/png,image/webp,image/gif">

                    <button type="submit" name="ajouter" id="btn-submit">
                        Ajouter Produit
                    </button>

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

<!-- CHART JS — données réelles (réservations des 7 derniers jours) -->
<script>
const ctx = document.getElementById('salesChart');

// Données injectées depuis PHP
const chartLabels = <?php
    $labels = [];
    for ($i = 6; $i >= 0; $i--) $labels[] = date('d/m', strtotime("-$i days"));
    echo json_encode($labels);
?>;

const chartData = <?php
    $data = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $r = mysqli_query($conn, "SELECT COUNT(*) FROM reservations WHERE date_reservation = '$d'");
        $data[] = $r ? (int)mysqli_fetch_row($r)[0] : 0;
    }
    echo json_encode($data);
?>;

new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Réservations',
            data: chartData,
            borderWidth: 3,
            tension: 0.4,
            borderColor: '#D4A853',
            backgroundColor: 'rgba(212,168,83,.15)'
        }]
    },
    options: { responsive: true }
});
</script>

<!-- JS — Communication tableau <-> formulaire -->
<script>

/**
 * Pré-remplit le formulaire en mode MODIFICATION.
 */
function remplirFormulaire(id, nom, prix, categorie, description, stock, imgSrc) {

    document.getElementById('form-title').textContent      = 'Modifier le produit';
    document.getElementById('btn-submit').textContent      = 'Enregistrer';
    document.getElementById('btn-submit').name             = 'modifier';
    document.getElementById('btn-annuler').style.display   = 'block';

    document.getElementById('field-id').value          = id;
    document.getElementById('field-nom').value         = nom;
    document.getElementById('field-prix').value        = prix;
    document.getElementById('field-description').value = description;
    document.getElementById('field-stock').value       = stock;

    // Sélection catégorie
    const select = document.getElementById('field-categorie');
    for (let i = 0; i < select.options.length; i++) {
        if (select.options[i].value === categorie) { select.selectedIndex = i; break; }
    }

    // Aperçu image existante
    if (imgSrc) {
        document.getElementById('image-preview').src               = imgSrc;
        document.getElementById('image-preview-wrap').style.display = 'block';
    }

    document.getElementById('produit-form').scrollIntoView({ behavior: 'smooth' });
}

/**
 * Réinitialise le formulaire en mode AJOUT.
 */
function resetFormulaire() {
    document.getElementById('form-title').textContent              = 'Ajouter un produit';
    document.getElementById('btn-submit').textContent              = 'Ajouter Produit';
    document.getElementById('btn-submit').name                     = 'ajouter';
    document.getElementById('btn-annuler').style.display           = 'none';
    document.getElementById('image-preview-wrap').style.display    = 'none';
    document.getElementById('field-id').value                      = '';
    document.getElementById('produit-form').reset();
}

// Aperçu en temps réel quand on choisit un nouveau fichier
document.getElementById('field-image').addEventListener('change', function () {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('image-preview').src               = e.target.result;
            document.getElementById('image-preview-wrap').style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

</body>
</html>