<?php
/* ============================================================
   FOURNIL D'OR — index.php
   Connexion + logique métier (réservation, avis)
   Toutes les données proviennent de la base de données.
============================================================ */

/* ── 1. CONNEXION ──────────────────────────────────────────── */
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "boulangerie");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

/* ── 2. UPLOAD D'IMAGE (réutilisé aussi dans dashboard) ───── */
function uploadImage(string $champ, string $dossier = "uploads/"): string|false
{
    if (empty($_FILES[$champ]['name'])) return false;
    if (!is_dir($dossier)) mkdir($dossier, 0755, true);

    $ext       = strtolower(pathinfo($_FILES[$champ]['name'], PATHINFO_EXTENSION));
    $autorises = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $autorises)) return false;

    $fichier = uniqid('img_', true) . '.' . $ext;
    $dest    = $dossier . $fichier;

    if (move_uploaded_file($_FILES[$champ]['tmp_name'], $dest)) {
        return $fichier;          // on stocke seulement le nom
    }
    return false;
}

/* ── 3. VARIABLES D'ÉTAT ───────────────────────────────────── */
$messageConfirmation = "";
$avisMessage         = "";

/* ── 4. RÉSERVATION ────────────────────────────────────────── */
if (isset($_POST['reserver'])) {
    $nom       = mysqli_real_escape_string($conn, trim($_POST['nom']       ?? ''));
    $telephone = mysqli_real_escape_string($conn, trim($_POST['telephone'] ?? ''));
    $date      = mysqli_real_escape_string($conn, $_POST['date']  ?? '');
    $heure     = mysqli_real_escape_string($conn, $_POST['heure'] ?? '');
    $personnes = (int)($_POST['personnes'] ?? 0);

    if ($nom && $telephone && $date && $heure && $personnes > 0) {
        $sql = "INSERT INTO reservations
                    (nom, telephone, date_reservation, heure_reservation, nombre_personnes)
                VALUES
                    ('$nom', '$telephone', '$date', '$heure', $personnes)";
        $messageConfirmation = mysqli_query($conn, $sql) ? "success" : "error";
    } else {
        $messageConfirmation = "empty";
    }
}

/* ── 5. AVIS CLIENT ────────────────────────────────────────── */
if (isset($_POST['publier_avis'])) {
    $nom_client  = mysqli_real_escape_string($conn, trim($_POST['nom_client']  ?? ''));
    $commentaire = mysqli_real_escape_string($conn, trim($_POST['commentaire'] ?? ''));
    $note        = (int)($_POST['note'] ?? 0);

    if ($nom_client && $commentaire && $note >= 1 && $note <= 5) {
        $sql = "INSERT INTO avis (nom_client, commentaire, note)
                VALUES ('$nom_client', '$commentaire', $note)";
        $avisMessage = mysqli_query($conn, $sql) ? "success" : "error";
    } else {
        $avisMessage = "empty";
    }
}

/* ── 6. HELPER : requête COUNT sécurisée ───────────────────── */
/**
 * Exécute une requête et retourne la première valeur de la première ligne.
 * Retourne 0 si la requête échoue (table absente, erreur SQL…).
 */
function countSafe(mysqli $c, string $sql): int|float
{
    $r = mysqli_query($c, $sql);
    if (!$r || !($row = mysqli_fetch_row($r))) return 0;
    return $row[0] + 0;   // cast auto int ou float
}

/* ── 7. LECTURE DES DONNÉES ────────────────────────────────── */

// Produits depuis la DB — ORDER BY id DESC (compatible même sans colonne cree_le)
// Pas de filtre sur stock : on affiche tout ce qui est en base
$resProduits = mysqli_query($conn, "SELECT * FROM produits ORDER BY id DESC");
if ($resProduits === false) $resProduits = null;

// Avis depuis la DB
$tousLesAvis = mysqli_query($conn, "SELECT * FROM avis ORDER BY date_avis DESC");
if ($tousLesAvis === false) $tousLesAvis = null;

// Statistiques (tables potentiellement absentes → 0 par défaut)
$total_produits     = (int)countSafe($conn, "SELECT COUNT(*) FROM produits");
$total_commandes    = (int)countSafe($conn, "SELECT COUNT(*) FROM commandes");
$total_reservations = (int)countSafe($conn, "SELECT COUNT(*) FROM reservations");
$total_revenus      = (float)countSafe($conn, "SELECT COALESCE(SUM(total),0) FROM commandes");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fournil D'or — Boulangerie Artisanale · Yamoussoukro</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

  <!-- ── NAVBAR ─────────────────────────────────────────────── -->
  <nav>
    <div class="logo">
      <img src="Adobe Express - file.png" alt="Logo Fournil D'or">
    </div>
    <div class="nav-links">
      <a href="#accueil">Accueil</a>
      <a href="#apropos">À propos</a>
      <a href="#menu">Menu</a>
      <a href="#reservation">Réservation</a>
      <a href="#commande">Commande</a>
      <a href="#avis">Avis</a>
      <a href="#contact">Localisation</a>
    </div>
  </nav>

  <!-- ── HERO ───────────────────────────────────────────────── -->
  <section class="hero" id="accueil">
    <div class="hero-content">
      <h1>Le goût authentique du pain</h1>
      <p>Découvrez une boulangerie moderne et raffinée où chaque création est préparée avec passion et savoir-faire.</p>
      <a href="#menu" class="cta-btn">Découvrir nos créations</a>
    </div>
  </section>

  <!-- ── À PROPOS ───────────────────────────────────────────── -->
  <section id="apropos">
    <div class="section-title">
      <h2>À propos de nous</h2>
      <p>Une boulangerie artisanale élégante et moderne.</p>
    </div>
    <div class="about-container">
      <div class="about-image">
        <img src="e7c225f953560e68d9e7be2aafcab2da.jpg" alt="Notre fournil">
      </div>
      <div class="about-text">
        <h3>Une passion pour le pain artisanal</h3>
        <p>Fournil D'or est une boulangerie-pâtisserie artisanale qui mélange tradition et modernité afin de proposer des produits uniques.</p>
        <p>Nous utilisons des ingrédients de qualité, des farines locales et un levain naturel pour offrir une expérience gourmande exceptionnelle.</p>
      </div>
    </div>
  </section>

  <!-- ── MENU (depuis la DB) ────────────────────────────────── -->
  <section id="menu">
    <div class="section-title">
      <h2>Notre Menu</h2>
      <p>Découvrez nos spécialités artisanales.</p>
    </div>

    <div class="products-grid">
      <?php if ($resProduits && mysqli_num_rows($resProduits) > 0): ?>
        <?php while ($p = mysqli_fetch_assoc($resProduits)): ?>
          <?php
            /*
             * Résolution du chemin de l'image :
             * - En DB on stocke UNIQUEMENT le nom de fichier (ex: img_abc.jpg)
             * - Les nouvelles images uploadées sont dans uploads/
             * - Les anciennes images legacy sont à la racine du projet
             */
            $nomImage = $p['image'] ?? 'placeholder.jpg';
            if (empty($nomImage)) $nomImage = 'placeholder.jpg';

            if (file_exists('uploads/' . $nomImage)) {
                // Image uploadée via le dashboard
                $imgSrc = 'uploads/' . htmlspecialchars($nomImage);
            } else {
                // Image legacy à la racine (anciens produits) ou placeholder
                $imgSrc = htmlspecialchars($nomImage);
            }
          ?>
          <div class="product-card">
            <img src="<?php echo $imgSrc; ?>"
                 alt="<?php echo htmlspecialchars($p['nom']); ?>"
                 onerror="this.src='placeholder.jpg'">
            <div class="overlay">
              <div>
                <h3><?php echo htmlspecialchars($p['nom']); ?></h3>
                <p><?php echo number_format((int)$p['prix'], 0, ',', ' '); ?> FCFA</p>
                <?php if ($p['description']): ?>
                  <small><?php echo htmlspecialchars($p['description']); ?></small>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="text-align:center;grid-column:1/-1;padding:2rem;">
          Aucun produit disponible pour le moment.
        </p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ── ENGAGEMENTS ────────────────────────────────────────── -->
  <section class="engagements">
    <div class="section-title">
      <h2>Nos Engagements</h2>
      <p>Une qualité artisanale sans compromis.</p>
    </div>
    <div class="engagement-container">
      <div class="engagement-box">
        <svg fill="none" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-4.35-6-10a6 6 0 1112 0c0 5.65-6 10-6 10z"/></svg>
        <h3>Farines locales</h3>
        <p>Des ingrédients sélectionnés avec soin auprès de producteurs locaux.</p>
      </div>
      <div class="engagement-box">
        <svg fill="none" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5v14"/></svg>
        <h3>100% fait maison</h3>
        <p>Toutes nos créations sont préparées chaque matin dans notre atelier.</p>
      </div>
      <div class="engagement-box">
        <svg fill="none" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c4 2 7 5 7 9a7 7 0 11-14 0c0-4 3-7 7-9z"/></svg>
        <h3>Levain naturel</h3>
        <p>Une fermentation lente pour un goût authentique et raffiné.</p>
      </div>
    </div>
  </section>

  <!-- ── RÉSERVATION ────────────────────────────────────────── -->
  <section class="reservation" id="reservation">
    <div class="section-title">
      <h2>Réserver une table</h2>
      <p>Vivez un moment gourmand dans notre boulangerie.</p>
    </div>

    <?php if ($messageConfirmation === "success"): ?>
      <div class="alert alert-success">
        <span class="alert-icon">✓</span>
        <div>
          <strong>Réservation confirmée !</strong><br>
          Merci <strong><?php echo htmlspecialchars($_POST['nom']); ?></strong>,
          votre table est réservée pour le
          <strong><?php echo date('d/m/Y', strtotime($_POST['date'])); ?></strong>
          à <strong><?php echo htmlspecialchars($_POST['heure']); ?></strong>
          pour <strong><?php echo (int)$_POST['personnes']; ?> personne(s)</strong>.
          Nous avons hâte de vous accueillir ! 🥐
        </div>
      </div>
    <?php elseif ($messageConfirmation === "error"): ?>
      <div class="alert alert-error">
        <span class="alert-icon">✗</span>
        <div><strong>Une erreur est survenue.</strong> Veuillez réessayer ou nous contacter directement.</div>
      </div>
    <?php elseif ($messageConfirmation === "empty"): ?>
      <div class="alert alert-warning">
        <span class="alert-icon">⚠</span>
        <div>Veuillez remplir tous les champs obligatoires.</div>
      </div>
    <?php endif; ?>

    <form class="reservation-form" method="POST">
      <input type="text"   name="nom"       placeholder="Votre nom"
        value="<?php echo ($messageConfirmation !== 'success' && isset($_POST['nom'])) ? htmlspecialchars($_POST['nom']) : ''; ?>" required>
      <input type="text"   name="telephone" placeholder="Votre téléphone"
        value="<?php echo ($messageConfirmation !== 'success' && isset($_POST['telephone'])) ? htmlspecialchars($_POST['telephone']) : ''; ?>" required>
      <input type="date"   name="date"      min="<?php echo date('Y-m-d'); ?>"
        value="<?php echo ($messageConfirmation !== 'success' && isset($_POST['date'])) ? htmlspecialchars($_POST['date']) : ''; ?>" required>
      <input type="time"   name="heure"     min="07:00" max="20:00"
        value="<?php echo ($messageConfirmation !== 'success' && isset($_POST['heure'])) ? htmlspecialchars($_POST['heure']) : ''; ?>" required>
      <input type="number" name="personnes" placeholder="Nombre de personnes" min="1" max="20"
        value="<?php echo ($messageConfirmation !== 'success' && isset($_POST['personnes'])) ? (int)$_POST['personnes'] : ''; ?>" required>
      <button type="submit" name="reserver">Réserver maintenant</button>
    </form>
  </section>

  <!-- ── COMMANDE WHATSAPP ──────────────────────────────────── -->
  <section id="commande">
    <div class="section-title">
      <h2>Commande rapide</h2>
      <p>Finalisez votre commande directement sur WhatsApp.</p>
    </div>
    <div class="commande-box">
      <h3>Commander nos produits</h3>
      <p>Cliquez sur le bouton ci-dessous pour discuter directement avec nous sur WhatsApp.</p>
      <a href="https://wa.me/2250141054812" target="_blank" class="whatsapp-btn">Commander sur WhatsApp</a>
    </div>
  </section>

  <!-- ── AVIS (depuis la DB) ────────────────────────────────── -->
  <section id="avis">
    <div class="section-title">
      <h2>Commentaires clients</h2>
      <p>Les avis de nos clients satisfaits.</p>
    </div>

    <?php if ($avisMessage === "success"): ?>
      <div class="alert alert-success">
        <span class="alert-icon">✓</span>
        <div><strong>Merci pour votre avis !</strong> Il est maintenant visible sur notre site.</div>
      </div>
    <?php elseif ($avisMessage === "error"): ?>
      <div class="alert alert-error">
        <span class="alert-icon">✗</span>
        <div>Une erreur est survenue. Veuillez réessayer.</div>
      </div>
    <?php elseif ($avisMessage === "empty"): ?>
      <div class="alert alert-warning">
        <span class="alert-icon">⚠</span>
        <div>Veuillez remplir tous les champs et choisir une note.</div>
      </div>
    <?php endif; ?>

    <form class="comment-form" method="POST">
      <input type="text" name="nom_client" placeholder="Votre nom"
        value="<?php echo ($avisMessage !== 'success' && isset($_POST['nom_client'])) ? htmlspecialchars($_POST['nom_client']) : ''; ?>"
        required>
      <textarea name="commentaire" placeholder="Votre commentaire" required><?php echo ($avisMessage !== 'success' && isset($_POST['commentaire'])) ? htmlspecialchars($_POST['commentaire']) : ''; ?></textarea>

      <div class="note-selector">
        <p>Votre note :</p>
        <div class="stars-input" id="stars-input">
          <span class="star-pick" data-val="1">★</span>
          <span class="star-pick" data-val="2">★</span>
          <span class="star-pick" data-val="3">★</span>
          <span class="star-pick" data-val="4">★</span>
          <span class="star-pick" data-val="5">★</span>
        </div>
        <input type="hidden" name="note" id="note-value"
          value="<?php echo ($avisMessage !== 'success' && isset($_POST['note'])) ? (int)$_POST['note'] : 5; ?>">
      </div>

      <button type="submit" name="publier_avis">Publier mon avis</button>
    </form>

    <!-- Avis depuis la DB -->
    <div class="comments-container">
      <?php if ($tousLesAvis && mysqli_num_rows($tousLesAvis) > 0): ?>
        <?php while ($avis = mysqli_fetch_assoc($tousLesAvis)): ?>
          <?php
            $etoiles = '';
            for ($i = 1; $i <= 5; $i++) {
                $etoiles .= ($i <= (int)$avis['note']) ? '★' : '☆';
            }
          ?>
          <div class="comment-box">
            <h4><?php echo htmlspecialchars($avis['nom_client']); ?></h4>
            <div class="stars"><?php echo $etoiles; ?></div>
            <p><?php echo htmlspecialchars($avis['commentaire']); ?></p>
            <small><?php echo date('d/m/Y', strtotime($avis['date_avis'])); ?></small>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="no-avis">Soyez le premier à laisser un avis !</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ── CARTE ──────────────────────────────────────────────── -->
  <section id="contact">
    <div class="section-title">
      <h2>Notre Localisation</h2>
      <p>Retrouvez facilement notre boulangerie à Yamoussoukro.</p>
    </div>
    <div class="map-container">
      <iframe
        src="https://www.openstreetmap.org/export/embed.html?bbox=-5.3560%2C6.7906%2C-5.2560%2C6.8506&layer=mapnik&marker=6.8206%2C-5.3060"
        width="100%" height="450"
        style="border:0; border-radius:12px;"
        allowfullscreen="" loading="lazy">
      </iframe>
      <div style="text-align:right; margin-top:6px;">
        <a href="https://www.openstreetmap.org/?mlat=6.8206&mlon=-5.3060#map=14/6.8206/-5.3060"
           target="_blank"
           style="font-size:.75rem; color:#8C7B6E; text-decoration:none;">
          Voir en plus grand sur OpenStreetMap ↗
        </a>
      </div>
    </div>
  </section>

  <!-- ── FOOTER ─────────────────────────────────────────────── -->
  <footer>
    <div class="footer-container">
      <div>
        <img src="Adobe Express - file.png" class="footer-logo" alt="Logo">
        <p>Fournil D'or — Une boulangerie moderne et élégante.</p>
      </div>
      <div>
        <h3>Horaires</h3>
        <p>Lundi - Samedi : 6h30 - 20h00<br>Dimanche : 7h00 - 13h00</p>
      </div>
      <div>
        <h3>Adresse</h3>
        <p>Boulevard Moderne<br>Yamoussoukro, Côte d'Ivoire</p>
        <div class="socials">
          <a href="#" aria-label="Facebook">F</a>
          <a href="#" aria-label="Instagram">I</a>
          <a href="https://wa.me/2250141054812" target="_blank" aria-label="WhatsApp">W</a>
        </div>
      </div>
    </div>
    <div class="copyright">© 2026 Fournil D'or — Tous droits réservés.</div>
  </footer>

  <!-- ── JS : sélecteur d'étoiles ──────────────────────────── -->
  <script>
    const stars     = document.querySelectorAll('.star-pick');
    const noteInput = document.getElementById('note-value');
    let currentNote = parseInt(noteInput.value) || 5;
    updateStars(currentNote);

    stars.forEach(star => {
      star.addEventListener('mouseover',  () => updateStars(parseInt(star.dataset.val)));
      star.addEventListener('mouseleave', () => updateStars(currentNote));
      star.addEventListener('click', () => {
        currentNote     = parseInt(star.dataset.val);
        noteInput.value = currentNote;
        updateStars(currentNote);
      });
    });

    function updateStars(val) {
      stars.forEach(s => {
        s.style.color = parseInt(s.dataset.val) <= val ? '#D4A853' : '#ccc';
      });
    }
  </script>

</body>
</html>