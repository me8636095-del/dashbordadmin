<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

/* Seules les actions des visiteurs sont traitées ici. L'administration est dans admin/. */
$action = post('action');

function back_to(string $status, string $anchor): never
{
    header("Location: index.php?status=$status#$anchor");
    exit;
}

if ($action === 'reserver') {
    $nom     = post('client_nom');
    $tel     = post('client_telephone');
    $date    = post('date_reservation');
    $heure   = post('heure_reservation');
    $nb      = (int) post('nombre_personnes');
    $details = post('details');

    if ($nom === '' || $tel === '' || $nb < 1
        || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}/', $heure)) {
        back_to('reservation_error', 'reservation');
    }
    try {
        query($conn,
            'INSERT INTO reservations (client_nom, client_telephone, date_reservation, heure_reservation, nombre_personnes, details)
             VALUES (?, ?, ?, ?, ?, ?)',
            'ssssis', $nom, $tel, $date, $heure, $nb, $details);
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        back_to('reservation_error', 'reservation');
    }
    back_to('reservation_success', 'reservation');
}

if ($action === 'avis') {
    $nom         = post('client_nom');
    $commentaire = post('commentaire');
    $note        = (int) post('note');

    if ($nom === '' || $commentaire === '' || $note < 1 || $note > 5) {
        back_to('avis_error', 'avis');
    }
    try {
        query($conn, 'INSERT INTO avis (client_nom, commentaire, note) VALUES (?, ?, ?)',
              'ssi', $nom, $commentaire, $note);
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        back_to('avis_error', 'avis');
    }
    back_to('avis_success', 'avis');
}

// Enregistrement de la commande (appel AJAX avant l'ouverture de WhatsApp)
if ($action === 'commander') {
    header('Content-Type: application/json');
    $nom     = post('client_nom');
    $tel     = post('client_telephone');
    $details = post('produits_details');
    $total   = (int) post('total');

    $ok = $nom !== '' && $tel !== '' && $details !== '' && $total > 0;
    if ($ok) {
        try {
            query($conn, 'INSERT INTO commandes (client_nom, client_telephone, produits_details, total) VALUES (?, ?, ?, ?)',
                  'sssi', $nom, $tel, $details, $total);
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $ok = false;
        }
    }
    echo json_encode($ok ? ['status' => 'success'] : ['status' => 'error', 'message' => 'Commande non enregistrée.']);
    exit;
}

$produits_query = query($conn, 'SELECT * FROM produits ORDER BY nom ASC');
$avis_clients   = query($conn, 'SELECT * FROM avis ORDER BY date_creation DESC LIMIT 6');
?>
<?php
$messages = [
    'reservation_success' => ['ok', 'Votre réservation est enregistrée. Nous vous contacterons pour la confirmer.'],
    'reservation_error'   => ['erreur', "La réservation n'a pas été enregistrée. Vérifiez les champs puis réessayez, ou appelez le +225 0141054812."],
    'avis_success'        => ['ok', 'Votre avis est publié. Merci.'],
    'avis_error'          => ['erreur', "L'avis n'a pas été publié. Indiquez votre nom, une note et un commentaire."],
];
$status  = $_GET['status'] ?? '';
$message = is_string($status) ? ($messages[$status] ?? null) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fournil D'or - Boulangerie et pâtisserie à Yamoussoukro</title>
    <meta name="description" content="Pains, viennoiseries et pâtisseries à Yamoussoukro. Commande par WhatsApp et réservation de table.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body>

<header class="entete">
    <div class="cadre entete-ligne">
        <a href="#accueil" class="marque"><img src="assets/img/logo-or.png" alt="Fournil D'or, boulangerie"></a>
        <nav class="nav-menu" id="menu-principal">
            <a href="#produits">La carte</a>
            <a href="#propos">La maison</a>
            <a href="#reservation">Réserver</a>
            <a href="#avis">Avis</a>
            <a href="#localisation">Nous trouver</a>
            <a href="admin/index.php" class="lien-admin">Admin</a>
        </nav>
        <div class="entete-actions">
            <button type="button" class="bouton-panier" data-ouvrir-panier>
                <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                <span class="libelle">Panier</span>
                <span class="pastille" id="cart-badge">0</span>
            </button>
            <button type="button" class="bouton-menu" aria-controls="menu-principal" aria-expanded="false" aria-label="Ouvrir le menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

<?php if ($message): ?>
    <div class="message message-<?= $message[0] ?>" role="status">
        <p><?= e($message[1]) ?></p>
        <button type="button" aria-label="Fermer le message"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
<?php endif; ?>

<main>

<section id="accueil" class="accueil">
    <div class="cadre accueil-grille">
        <div class="accueil-texte">
            <h1>Le pain sort du four à Yamoussoukro</h1>
            <p>Pains cuits au feu de bois, viennoiseries pur beurre et pâtisseries faites maison. Composez votre panier et envoyez la commande sur WhatsApp.</p>
            <div class="accueil-boutons">
                <a href="#produits" class="bouton bouton-plein">Voir la carte</a>
                <a href="#reservation" class="bouton bouton-contour">Réserver une table</a>
            </div>
        </div>
        <figure class="four">
            <img src="assets/img/vitrine/brioches.jpg" alt="Brioches tressées dorées avec du miel">
        </figure>
    </div>
    <dl class="cadre pratique">
        <div><dt>Ouvert</dt><dd>Lundi au dimanche, 06:00 à 21:00</dd></div>
        <div><dt>Adresse</dt><dd>Quartier Millionnaire, près de l'INP-HB</dd></div>
        <div><dt>Téléphone</dt><dd><a href="tel:+2250141054812">+225 0141054812</a></dd></div>
    </dl>
</section>

<section id="produits" class="section">
    <div class="cadre">
        <div class="titre-ligne">
            <h2>La carte</h2>
            <div class="filtres" role="group" aria-label="Filtrer la carte">
                <button type="button" class="filtre actif" data-filtre="tous" aria-pressed="true">Tout</button>
                <?php foreach (CATEGORIES as $categorie): ?>
                    <button type="button" class="filtre" data-filtre="<?= e($categorie) ?>" aria-pressed="false"><?= e($categorie) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($produits_query->num_rows > 0): ?>
            <ul class="carte">
                <?php while ($p = $produits_query->fetch_assoc()): ?>
                    <li class="produit" data-category="<?= e($p['categorie']) ?>">
                        <img src="<?= e(image_url($p['image'])) ?>" alt="<?= e($p['nom']) ?>" loading="lazy"
                             onerror="this.onerror=null;this.src='assets/img/logo.png'">
                        <div class="produit-corps">
                            <h3><?= e($p['nom']) ?></h3>
                            <p><?= e($p['description']) ?></p>
                            <div class="produit-pied">
                                <strong class="prix"><?= number_format($p['prix'], 0, ',', ' ') ?> <small>FCFA</small></strong>
                                <?php if ($p['stock'] > 0): ?>
                                    <button type="button" class="ajouter"
                                            data-id="<?= (int) $p['id'] ?>"
                                            data-nom="<?= e($p['nom']) ?>"
                                            data-prix="<?= (int) $p['prix'] ?>"
                                            data-image="<?= e(image_url($p['image'])) ?>"
                                            data-stock="<?= (int) $p['stock'] ?>">
                                        Ajouter<span class="sr"> <?= e($p['nom']) ?> au panier</span>
                                    </button>
                                <?php else: ?>
                                    <span class="epuise">Épuisé</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
            <p class="vide" id="filtre-vide" hidden>Rien dans cette catégorie pour le moment. Choisissez « Tout » pour voir la carte entière.</p>
        <?php else: ?>
            <p class="vide">La carte est en cours de préparation. Appelez le +225 0141054812 pour connaître les produits du jour.</p>
        <?php endif; ?>
    </div>
</section>

<section id="propos" class="section maison">
    <div class="cadre maison-grille">
        <figure>
            <img src="assets/img/marie-ettien.jpg" alt="Marie Ettien">
            <figcaption><strong>Marie Ettien</strong>Chef boulangère</figcaption>
        </figure>
        <div>
            <h2>Une passion transmise à chaque fournée</h2>
            <p>Depuis sa création, la boulangerie Fournil D'or réveille Yamoussoukro avec l'odeur du pain chaud. Sous la direction de Marie Ettien, nous préservons le savoir-faire artisanal traditionnel.</p>
            <p>Nous sélectionnons nos matières premières avec soin pour des baguettes de tradition alvéolées, des croissants au beurre frais et des pâtisseries fines.</p>
            <ul class="atouts">
                <li><strong>Ingrédients frais</strong>Sans additifs chimiques artificiels.</li>
                <li><strong>Cuit sur place</strong>Des fournées régulières toute la journée.</li>
            </ul>
        </div>
    </div>
</section>

<section id="reservation" class="section reservation">
    <div class="cadre reservation-grille">
        <div class="reservation-texte">
            <h2>Réserver une table</h2>
            <p>Pour un petit déjeuner au calme, une réunion ou un événement.</p>
            <p>Pour une commande spéciale de plus de 20 000 FCFA, réservez au moins 24 heures à l'avance.</p>
            <img src="assets/img/vitrine/pains-aux-raisins.jpg" alt="Pains aux raisins sur une grille" loading="lazy">
        </div>

        <form action="index.php" method="POST" class="formulaire">
            <input type="hidden" name="action" value="reserver">
            <label>Nom complet<input type="text" name="client_nom" autocomplete="name" required></label>
            <label>Téléphone<input type="tel" name="client_telephone" autocomplete="tel" placeholder="+225 07 07 07 07 07" required></label>
            <label>Date<input type="date" name="date_reservation" id="date_reservation" required></label>
            <label>Heure<input type="time" name="heure_reservation" required></label>
            <label class="large">Nombre de personnes
                <select name="nombre_personnes">
                    <option value="1">1 personne</option>
                    <option value="2" selected>2 personnes</option>
                    <option value="3">3 personnes</option>
                    <option value="4">4 personnes</option>
                    <option value="6">6 personnes</option>
                    <option value="8">8 personnes ou plus</option>
                </select>
            </label>
            <label class="large">Précisions (facultatif)<textarea name="details" rows="3" placeholder="Table en terrasse, gâteau pour un anniversaire…"></textarea></label>
            <button type="submit" class="bouton bouton-plein large">Réserver</button>
        </form>
    </div>
</section>

<section id="avis" class="section">
    <div class="cadre">
        <h2>Ce que disent nos clients</h2>

        <?php if ($avis_clients->num_rows > 0): ?>
            <div class="avis-liste">
                <?php while ($av = $avis_clients->fetch_assoc()): $note = max(0, min(5, (int) $av['note'])); ?>
                    <blockquote>
                        <p class="etoiles" aria-label="Note : <?= $note ?> sur 5"><?= str_repeat('★', $note) ?><span><?= str_repeat('★', 5 - $note) ?></span></p>
                        <p><?= e($av['commentaire']) ?></p>
                        <footer><strong><?= e($av['client_nom']) ?></strong><time><?= date('d/m/Y', strtotime($av['date_creation'])) ?></time></footer>
                    </blockquote>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="vide">Aucun avis pour l'instant. Donnez le premier.</p>
        <?php endif; ?>

        <details class="donner-avis" <?= $status === 'avis_error' ? 'open' : '' ?>>
            <summary class="bouton bouton-contour">Donner mon avis</summary>
            <form action="index.php" method="POST" class="formulaire">
                <input type="hidden" name="action" value="avis">
                <label>Votre nom<input type="text" name="client_nom" autocomplete="name" required></label>
                <label>Note
                    <select name="note">
                        <?php foreach ([5, 4, 3, 2, 1] as $n): ?>
                            <option value="<?= $n ?>"><?= $n ?> sur 5</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="large">Votre commentaire<textarea name="commentaire" rows="4" required></textarea></label>
                <button type="submit" class="bouton bouton-plein large">Publier mon avis</button>
            </form>
        </details>
    </div>
</section>

<section id="localisation" class="section localisation">
    <div class="cadre localisation-grille">
        <div>
            <h2>Nous trouver</h2>
            <p>Quartier Millionnaire, non loin de l'INP-HB, Yamoussoukro.</p>
            <p><a href="mailto:contact@fournildor.com">contact@fournildor.com</a></p>
        </div>
        <iframe title="Plan d'accès à la boulangerie"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3947.5348987483863!2d-5.275525524177114!3d6.826315219574488!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc2a138eb1511ff%3A0xe54d868953ea6f0a!2sINP-HB%20Sud!5e0!3m2!1sfr!2sci!4v1716382103444!5m2!1sfr!2sci"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
</section>

</main>

<footer class="pied">
    <div class="cadre">
        <img src="assets/img/logo-or.png" alt="">
        <p><a href="tel:+2250141054812">+225 0141054812</a><br><a href="mailto:contact@fournildor.com">contact@fournildor.com</a></p>
        <p>© 2026 Fournil D'or. Tous droits réservés.</p>
        <p class="credits">Crédits photos (recadrées) : mille-feuille par
            <a href="https://commons.wikimedia.org/wiki/File:Food_%E5%8D%83%E5%B1%A4%E6%B4%BE,_Millefoglie,_%E4%BD%90%E5%8D%A1%E7%BE%A9%E5%BC%8F%E7%AA%AF%E7%83%A4%E6%8A%AB%E8%96%A9%E5%B1%8B,_ZOCA_Pizzeria_Caffetteria,_%E5%8F%B0%E5%8C%97_(15256330479).jpg">bryan...</a>
            (<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC BY-SA 2.0</a>), tarte aux fraises par
            <a href="https://commons.wikimedia.org/wiki/File:Moosewood_strawberry_mascarpone_tart,_2008.jpg">Kathryn Rotondo</a>
            (<a href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a>).</p>
    </div>
</footer>

<div class="voile" id="cart-overlay" data-fermer-panier></div>
<aside class="panier" id="cart-drawer" aria-label="Votre panier" inert>
    <div class="panier-tete">
        <h2>Votre panier</h2>
        <button type="button" data-fermer-panier aria-label="Fermer le panier"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <div class="panier-corps" id="cart-items-container"></div>
    <div class="panier-pied">
        <p class="total"><span>Total</span><strong id="cart-total-value">0 FCFA</strong></p>
        <form id="checkout-form">
            <input type="text" id="checkout-name" aria-label="Votre nom complet" placeholder="Votre nom complet" autocomplete="name" required>
            <input type="tel" id="checkout-phone" aria-label="Votre numéro WhatsApp" placeholder="Votre numéro WhatsApp" autocomplete="tel" required>
            <button type="submit" class="bouton bouton-plein" id="checkout-submit">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Commander sur WhatsApp
            </button>
        </form>
    </div>
</aside>

<div class="annonce" id="annonce" role="status" aria-live="polite"></div>

<script src="assets/js/site.js"></script>
</body>
</html>
