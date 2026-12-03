<?php
require __DIR__ . '/../includes/auth.php';
require_admin();

require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/actions.php';

/* Statistiques */
$total_produits     = (int) scalar($conn, 'SELECT COUNT(*) FROM produits');
$total_commandes    = (int) scalar($conn, 'SELECT COUNT(*) FROM commandes');
$total_reservations = (int) scalar($conn, 'SELECT COUNT(*) FROM reservations');
$total_revenus      = (int) scalar($conn, "SELECT COALESCE(SUM(total), 0) FROM commandes WHERE statut = 'Confirmée'");

/* Réservations sur les 7 derniers jours */
$chart_labels = $chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $day            = strtotime("-$i days");
    $chart_labels[] = date('d/m', $day);
    $chart_data[]   = (int) query($conn, 'SELECT COUNT(*) FROM reservations WHERE date_reservation = ?',
                                  's', date('Y-m-d', $day))->fetch_row()[0];
}

$produits     = query($conn, 'SELECT * FROM produits ORDER BY id DESC');
$commandes    = query($conn, 'SELECT * FROM commandes ORDER BY date_commande DESC');
$reservations = query($conn, 'SELECT * FROM reservations ORDER BY date_creation DESC');

$notifications = [
    'ajoute'   => ['success', 'Produit ajouté.'],
    'modifie'  => ['success', 'Produit modifié.'],
    'supprime' => ['success', 'Produit supprimé.'],
    'vide'     => ['warning', 'Veuillez remplir les champs obligatoires.'],
    'image'    => ['warning', 'Image refusée : JPG, PNG, WEBP ou GIF, 2 Mo maximum.'],
];
$msg          = $_GET['msg'] ?? '';
$notification = is_string($msg) ? ($notifications[$msg] ?? null) : null;

function status_class(string $statut): string
{
    return match ($statut) {
        'Confirmée' => 'status-confirm',
        'Refusée'   => 'status-reject',
        default     => 'status-pending',
    };
}

/** Boutons Confirmer / Refuser d'une ligne en attente. */
function status_actions(string $type, array $row): string
{
    if ($row['statut'] !== 'En attente') {
        return '<span class="status-done">Traitée</span>';
    }
    $id = (int) $row['id'];
    return "<a href=\"index.php?action_$type=Confirmée&amp;id=$id\" class=\"btn-action-confirm\" title=\"Confirmer\""
         . " onclick=\"return confirm('Confirmer ?');\"><i class=\"fa-solid fa-check\"></i></a> "
         . "<a href=\"index.php?action_$type=Refusée&amp;id=$id\" class=\"btn-action-reject\" title=\"Refuser\""
         . " onclick=\"return confirm('Refuser ?');\"><i class=\"fa-solid fa-xmark\"></i></a>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Fournil D'or</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="tableau">

<nav class="sidebar" aria-label="Administration">
    <div class="logo"><img src="../assets/img/logo-or.png" alt="Fournil D'or"></div>
    <ul class="menu">
        <li><a href="#accueil" class="active"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Tableau de bord</a></li>
        <li><a href="#produits-section"><i class="fa-solid fa-bread-slice" aria-hidden="true"></i> Produits</a></li>
        <li><a href="#commandes-section"><i class="fa-solid fa-basket-shopping" aria-hidden="true"></i> Commandes</a></li>
        <li><a href="#reservations-section"><i class="fa-solid fa-calendar" aria-hidden="true"></i> Réservations</a></li>
        <li class="separe"><a href="../index.php" target="_blank"><i class="fa-solid fa-globe" aria-hidden="true"></i> Site public</a></li>
        <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Déconnexion</a></li>
    </ul>
</nav>

<main class="main">

    <header class="bandeau">
        <h1 id="titre-vue">Tableau de bord</h1>
        <div class="bandeau-outils">
            <input type="search" id="recherche" placeholder="Rechercher dans la liste" aria-label="Rechercher dans la liste" hidden>
            <img src="../assets/img/avatar-admin.jpg" alt="">
        </div>
    </header>

    <div class="contenu">

    <?php if ($notification): ?>
        <div class="notice notice-<?= e($notification[0]) ?>" role="status"><?= e($notification[1]) ?></div>
    <?php endif; ?>

        <div class="cards" data-view="accueil">
            <?php foreach ([
                ['Produits', $total_produits],
                ['Commandes', $total_commandes],
                ['Réservations', $total_reservations],
                ['Revenus confirmés', number_format($total_revenus, 0, ',', ' ') . ' FCFA'],
            ] as [$label, $value]): ?>
                <div class="card">
                    <h3><?= e($label) ?></h3>
                    <p><?= e($value) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    <div class="dashboard">

        <div class="left-side">

            <div class="chart-box" data-view="accueil">
                <h2>Réservations des 7 derniers jours</h2>
                <canvas id="reservationsChart"></canvas>
            </div>

            <div class="table-box" id="produits-section" data-view="produits-section">
                <h2 class="sr">Produits</h2>
                <div class="defile">
                <table>
                    <thead>
                        <tr><th>Image</th><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php while ($p = $produits->fetch_assoc()): ?>
                        <tr>
                            <td><img class="thumb" src="<?= e(image_url($p['image'], '../')) ?>" alt="<?= e($p['nom']) ?>"></td>
                            <td><?= e($p['nom']) ?></td>
                            <td><?= e($p['categorie']) ?></td>
                            <td><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</td>
                            <td><?= (int) $p['stock'] ?></td>
                            <td>
                                <button type="button" class="btn-edit" onclick="remplirFormulaire(<?= js_attr($p) ?>)">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <a href="index.php?supprimer=<?= (int) $p['id'] ?>" class="btn-delete"
                                   onclick="return confirm('Supprimer ce produit ?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($produits->num_rows === 0): ?>
                        <tr><td colspan="6" class="empty-row">Aucun produit.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>

        </div>

        <div class="right-side">

            <div class="profile-box" data-view="accueil">
                <img src="../assets/img/marie-ettien.jpg" alt="">
                <h3><?= e(ADMIN_NAME) ?></h3>
                <p>Administratrice</p>
                <p class="contact">contact@fournildor.com<br>+225 0141054812<br>Yamoussoukro, Côte d'Ivoire</p>
            </div>

            <div class="form-box" data-view="produits-section">
                <h2 id="form-title">Ajouter un produit</h2>
                <form action="index.php" method="POST" enctype="multipart/form-data" id="produit-form">
                    <input type="hidden" name="id" id="field-id">
                    <label class="large">Nom du produit<input type="text" name="nom" id="field-nom" required></label>
                    <label>Prix (FCFA)<input type="number" name="prix" id="field-prix" min="1" required></label>
                    <label>Stock<input type="number" name="stock" id="field-stock" min="0" required></label>
                    <label class="large">Catégorie
                        <select name="categorie" id="field-categorie">
                            <?php foreach (CATEGORIES as $cat): ?>
                                <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="large">Description<textarea name="description" id="field-description" rows="3"></textarea></label>
                    <label class="large">Photo (2 Mo maximum)<input type="file" name="fichier" id="field-fichier" accept="image/jpeg,image/png,image/webp,image/gif"></label>
                    <label class="large">ou lien de la photo<input type="text" name="image" id="field-image"></label>
                    <button type="submit" class="bouton bouton-plein large" name="ajouter" id="btn-submit">Ajouter le produit</button>
                    <button type="button" class="bouton bouton-contour large" id="btn-annuler" onclick="resetFormulaire()" style="display:none;">Annuler</button>
                </form>
            </div>

        </div>
    </div>

    <div class="table-box" id="commandes-section" data-view="commandes-section">
        <h2 class="sr">Commandes (WhatsApp)</h2>
        <div class="defile">
        <table>
            <thead>
                <tr><th>ID</th><th>Client</th><th>Téléphone</th><th>Produits</th><th>Total</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while ($c = $commandes->fetch_assoc()): ?>
                <tr>
                    <td>#<?= (int) $c['id'] ?></td>
                    <td><strong><?= e($c['client_nom']) ?></strong></td>
                    <td class="nowrap"><?= e($c['client_telephone']) ?></td>
                    <td class="cell-text"><?= nl2br(e($c['produits_details'])) ?></td>
                    <td class="nowrap"><strong><?= number_format($c['total'], 0, ',', ' ') ?> F</strong></td>
                    <td><span class="status-badge <?= status_class($c['statut']) ?>"><?= e($c['statut']) ?></span></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                    <td><?= status_actions('commande', $c) ?></td>
                </tr>
            <?php endwhile; ?>
            <?php if ($commandes->num_rows === 0): ?>
                <tr><td colspan="8" class="empty-row">Aucune commande.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="table-box" id="reservations-section" data-view="reservations-section">
        <h2 class="sr">Réservations</h2>
        <div class="defile">
        <table>
            <thead>
                <tr><th>ID</th><th>Client</th><th>Téléphone</th><th>Date et heure</th><th>Couverts</th><th>Instructions</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php while ($r = $reservations->fetch_assoc()): ?>
                <tr>
                    <td>#<?= (int) $r['id'] ?></td>
                    <td><strong><?= e($r['client_nom']) ?></strong></td>
                    <td class="nowrap"><?= e($r['client_telephone']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['date_reservation'])) ?> à <?= e(substr($r['heure_reservation'], 0, 5)) ?></td>
                    <td><?= (int) $r['nombre_personnes'] ?> pers.</td>
                    <td class="cell-text"><?= e($r['details'] ?: 'Aucune') ?></td>
                    <td><span class="status-badge <?= status_class($r['statut']) ?>"><?= e($r['statut']) ?></span></td>
                    <td><?= status_actions('reservation', $r) ?></td>
                </tr>
            <?php endwhile; ?>
            <?php if ($reservations->num_rows === 0): ?>
                <tr><td colspan="8" class="empty-row">Aucune réservation.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
    </div>
</main>

<script>
new Chart(document.getElementById('reservationsChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Réservations',
            data: <?= json_encode($chart_data) ?>,
            borderWidth: 3,
            tension: 0.4,
            borderColor: '#34190f',
            backgroundColor: 'rgba(248,224,144,.55)',
            fill: true
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});

/* Pré-remplit le formulaire en mode modification. */
function remplirFormulaire(p) {
    document.getElementById('form-title').textContent = 'Modifier le produit';
    const submit = document.getElementById('btn-submit');
    submit.textContent = 'Enregistrer';
    submit.name = 'modifier';
    document.getElementById('btn-annuler').style.display = 'block';

    for (const champ of ['id', 'nom', 'prix', 'categorie', 'description', 'stock', 'image']) {
        document.getElementById('field-' + champ).value = p[champ] ?? '';
    }
    document.getElementById('field-fichier').value = '';
    document.getElementById('produit-form').scrollIntoView({ behavior: 'smooth' });
}

/* Revient au mode ajout. */
function resetFormulaire() {
    document.getElementById('form-title').textContent = 'Ajouter un produit';
    const submit = document.getElementById('btn-submit');
    submit.textContent = 'Ajouter le produit';
    submit.name = 'ajouter';
    document.getElementById('btn-annuler').style.display = 'none';
    document.getElementById('produit-form').reset();
    document.getElementById('field-id').value = '';
}
/* Menu : seule la section sélectionnée reste affichée. */
function afficherVue() {
    const vues = ['accueil', 'produits-section', 'commandes-section', 'reservations-section'];
    const demandee = location.hash.slice(1);
    const vue = vues.includes(demandee) ? demandee : 'accueil';

    document.querySelectorAll('[data-view]').forEach(bloc => bloc.hidden = bloc.dataset.view !== vue);
    document.querySelector('.dashboard').hidden = vue !== 'accueil' && vue !== 'produits-section';
    document.querySelectorAll('.menu a').forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + vue));
    const titres = { 'accueil': 'Tableau de bord', 'produits-section': 'Produits', 'commandes-section': 'Commandes', 'reservations-section': 'Réservations' };
    document.getElementById('titre-vue').textContent = titres[vue];
    const recherche = document.getElementById('recherche');
    recherche.hidden = vue === 'accueil';
    recherche.value = '';
    filtrerLignes();
    window.scrollTo(0, 0);
}

/* Recherche : ne garde que les lignes qui contiennent le texte saisi. */
function filtrerLignes() {
    const texte = document.getElementById('recherche').value.trim().toLowerCase();
    document.querySelectorAll('tbody tr').forEach(ligne => ligne.hidden = !ligne.textContent.toLowerCase().includes(texte));
}
document.getElementById('recherche').addEventListener('input', filtrerLignes);
window.addEventListener('hashchange', afficherVue);
window.addEventListener('load', () => window.scrollTo(0, 0));
afficherVue();
</script>
</body>
</html>
