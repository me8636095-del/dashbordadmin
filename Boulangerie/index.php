<?php
require "connexion.php";

/* ================================= */
/* TRAITEMENT DES ACTIONS ADMIN      */
/* ================================= */

// Ajouter produit
if(isset($_POST['ajouter'])){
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

// Supprimer produit
if(isset($_GET['supprimer'])){
    $id = (int)$_GET['supprimer'];
    $delete = "DELETE FROM produits WHERE id = $id";
    mysqli_query($conn, $delete);
    header("Location: dashbord.php");
    exit;
}

// Valider / Rejeter une réservation
if(isset($_GET['action_reservation']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['action_reservation']);
    $sql = "UPDATE reservations SET statut = '$status' WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: dashbord.php#reservations-section");
    exit;
}

// Valider / Rejeter une commande
if(isset($_GET['action_commande']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['action_commande']);
    $sql = "UPDATE commandes SET statut = '$status' WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: dashbord.php#commandes-section");
    exit;
}

// Modifier produit
if(isset($_POST['modifier'])){
    $id          = (int)$_POST['id'];
    $nom         = mysqli_real_escape_string($conn, $_POST['nom']);
    $prix        = (int)$_POST['prix'];
    $image       = mysqli_real_escape_string($conn, $_POST['image']);
    $categorie   = mysqli_real_escape_string($conn, $_POST['categorie']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $stock       = (int)$_POST['stock'];

    $update = "UPDATE produits SET
        nom         = '$nom',
        prix        = $prix,
        image       = '$image',
        categorie   = '$categorie',
        description = '$description',
        stock       = $stock
    WHERE id = $id";
    mysqli_query($conn, $update);
    header("Location: dashbord.php");
    exit;
}

/* ================================= */
/* TRAITEMENT DES ACTIONS CLIENTS    */
/* ================================= */

// Soumission de réservation
if (isset($_POST['action']) && $_POST['action'] === 'reserver') {
    $nom = mysqli_real_escape_string($conn, $_POST['client_nom']);
    $tel = mysqli_real_escape_string($conn, $_POST['client_telephone']);
    $date = mysqli_real_escape_string($conn, $_POST['date_reservation']);
    $heure = mysqli_real_escape_string($conn, $_POST['heure_reservation']);
    $nb = (int)$_POST['nombre_personnes'];
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    $sql = "INSERT INTO reservations (client_nom, client_telephone, date_reservation, heure_reservation, nombre_personnes, details, statut)
            VALUES ('$nom', '$tel', '$date', '$heure', $nb, '$details', 'En attente')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?status=reservation_success#reservation");
    } else {
        header("Location: index.php?status=reservation_error#reservation");
    }
    exit;
}

// Soumission d'avis
if (isset($_POST['action']) && $_POST['action'] === 'avis') {
    $nom = mysqli_real_escape_string($conn, $_POST['client_nom']);
    $note = (int)$_POST['note'];
    $commentaire = mysqli_real_escape_string($conn, $_POST['commentaire']);

    $sql = "INSERT INTO avis (client_nom, commentaire, note)
            VALUES ('$nom', '$commentaire', $note)";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?status=avis_success#avis");
    } else {
        header("Location: index.php?status=avis_error#avis");
    }
    exit;
}

// Enregistrement de commande (appelé via AJAX avant WhatsApp)
if (isset($_POST['action']) && $_POST['action'] === 'commander') {
    $nom = mysqli_real_escape_string($conn, $_POST['client_nom']);
    $tel = mysqli_real_escape_string($conn, $_POST['client_telephone']);
    $details = mysqli_real_escape_string($conn, $_POST['produits_details']);
    $total = (int)$_POST['total'];

    $sql = "INSERT INTO commandes (client_nom, client_telephone, produits_details, total, statut)
            VALUES ('$nom', '$tel', '$details', $total, 'En attente')";
    
    header('Content-Type: application/json');
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    exit;
}

/* ================================= */
/* DONNÉES GLOBALES                  */
/* ================================= */

$produits_query = mysqli_query($conn, "SELECT * FROM produits ORDER BY nom ASC");
$total_produits = mysqli_num_rows($produits_query);

// Total des commandes pour l'admin
$total_commandes = 0;
if($res = mysqli_query($conn, "SELECT COUNT(*) as total FROM commandes")){
    $row = mysqli_fetch_assoc($res);
    $total_commandes = (int)$row['total'];
}

// Total des réservations pour l'admin
$total_reservations = 0;
if($res = mysqli_query($conn, "SELECT COUNT(*) as total FROM reservations")){
    $row = mysqli_fetch_assoc($res);
    $total_reservations = (int)$row['total'];
}

// Total des revenus théoriques
$total_revenus = 0;
if($res = mysqli_query($conn, "SELECT SUM(prix * stock) as total FROM produits")){
    $row = mysqli_fetch_assoc($res);
    $total_revenus = (int)($row['total'] ?? 0);
}

// Récupération des 6 derniers avis clients
$avis_clients = mysqli_query($conn, "SELECT * FROM avis ORDER BY date_creation DESC LIMIT 6");

/* ================================= */
/* COMPORTEMENT SI INCLUS            */
/* ================================= */
if (basename($_SERVER['SCRIPT_FILENAME']) !== 'index.php') {
    return; // On arrête l'exécution si index.php est appelé en tant que module par dashbord.php
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fournil D'or - Boulangerie Fine à Yamoussoukro</title>
    
    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- ICONS (FontAwesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    
    <!-- STYLES -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="client-body">

    <!-- FLOATING NAVBAR -->
    <header class="client-header">
        <div class="navbar">
            <a href="#" class="nav-logo">
                <i class="fa-solid fa-bread-slice"></i>
                <span>Fournil D'or</span>
            </a>
            <nav class="nav-menu">
                <a href="#accueil" class="active">Accueil</a>
                <a href="#propos">À Propos</a>
                <a href="#produits">Produits</a>
                <a href="#reservation">Réservations</a>
                <a href="#avis">Avis</a>
                <a href="#localisation">Location</a>
                <a href="dashbord.php" class="nav-admin-link"><i class="fa-solid fa-user-gear"></i> Admin</a>
            </nav>
            <div class="nav-actions">
                <button class="cart-btn" onclick="toggleCartDrawer()">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-badge" id="cart-badge">0</span>
                </button>
                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- FLOATING ALERTS (For Status Messages) -->
    <?php if (isset($_GET['status'])): ?>
        <div class="floating-alert" id="status-alert">
            <?php if ($_GET['status'] === 'reservation_success'): ?>
                <div class="alert-content success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Votre réservation a été enregistrée avec succès ! Notre équipe vous contactera sous peu.</span>
                </div>
            <?php elseif ($_GET['status'] === 'reservation_error'): ?>
                <div class="alert-content error">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <span>Désolé, une erreur est survenue lors de l'enregistrement de votre réservation.</span>
                </div>
            <?php elseif ($_GET['status'] === 'avis_success'): ?>
                <div class="alert-content success">
                    <i class="fa-solid fa-star"></i>
                    <span>Merci pour votre avis ! Il a été publié avec succès.</span>
                </div>
            <?php endif; ?>
        </div>
        <script>
            setTimeout(() => {
                const alert = document.getElementById('status-alert');
                if(alert) {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 600);
                }
            }, 6000);
        </script>
    <?php endif; ?>

    <!-- HERO SECTION -->
    <section id="accueil" class="hero-section">
        <div class="hero-bg"></div>
        <div class="hero-content">
            <span class="hero-subtitle">Boulangerie & Pâtisserie Fine</span>
            <h1 class="hero-title">Fournil D'or</h1>
            <p class="hero-text">Découvrez le goût authentique du pain traditionnel cuit au feu de bois et de nos viennoiseries pur beurre faites maison, au cœur de Yamoussoukro.</p>
            <div class="hero-buttons">
                <a href="#produits" class="btn btn-primary">Commander en ligne</a>
                <a href="#reservation" class="btn btn-secondary">Réserver une table</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </section>

    <!-- À PROPOS SECTION -->
    <section id="propos" class="propos-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-image-box">
                    <img src="IMG-20251220-WA0041~2.jpg" alt="Marie Ettien" class="about-img" onerror="this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=500&q=80'">
                    <div class="experience-badge">
                        <h3>Marie Ettien</h3>
                        <p>Chef Boulangère</p>
                    </div>
                </div>
                <div class="about-text-box">
                    <span class="section-tag">Notre Histoire</span>
                    <h2>Une passion transmise à chaque fournée</h2>
                    <p>Depuis sa création, la boulangerie <strong>Fournil D'or</strong> réveille Yamoussoukro avec la bonne odeur du pain chaud. Sous la direction de <strong>Marie Ettien</strong>, nous mettons un point d'honneur à préserver le savoir-faire artisanal traditionnel.</p>
                    <p>Nous sélectionnons rigoureusement nos matières premières pour vous offrir des baguettes de tradition alvéolées, des croissants croustillants au beurre frais, et des pâtisseries fines qui célèbrent le mariage des saveurs.</p>
                    <div class="about-features">
                        <div class="feat-item">
                            <i class="fa-solid fa-seedling"></i>
                            <div>
                                <h4>100% Naturel</h4>
                                <p>Ingrédients frais, sans additifs chimiques artificiels.</p>
                            </div>
                        </div>
                        <div class="feat-item">
                            <i class="fa-solid fa-fire-burner"></i>
                            <div>
                                <h4>Cuit sur place</h4>
                                <p>Des fournées régulières toute la journée pour du pain chaud.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUITS SECTION -->
    <section id="produits" class="produits-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Nos Délices</span>
                <h2>Découvrez notre Carte</h2>
                <div class="category-tabs">
                    <button class="tab-btn active" onclick="filterProducts('tous')">Tout</button>
                    <button class="tab-btn" onclick="filterProducts('Pains')">Pains</button>
                    <button class="tab-btn" onclick="filterProducts('Viennoiseries')">Viennoiseries</button>
                    <button class="tab-btn" onclick="filterProducts('Pâtisseries')">Pâtisseries</button>
                </div>
            </div>

            <div class="products-grid" id="products-container">
                <?php if (mysqli_num_rows($produits_query) > 0): ?>
                    <?php while ($p = mysqli_fetch_assoc($produits_query)): ?>
                        <div class="product-card" data-category="<?php echo htmlspecialchars($p['categorie']); ?>">
                            <div class="prod-img-box">
                                <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['nom']); ?>" onerror="this.src='https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&q=80'">
                                <span class="prod-tag"><?php echo htmlspecialchars($p['categorie']); ?></span>
                            </div>
                            <div class="prod-info">
                                <div class="prod-header">
                                    <h3 class="prod-title"><?php echo htmlspecialchars($p['nom']); ?></h3>
                                    <span class="prod-price"><?php echo number_format($p['prix'], 0, ',', ' '); ?> F</span>
                                </div>
                                <p class="prod-desc"><?php echo htmlspecialchars($p['description']); ?></p>
                                <div class="prod-footer">
                                    <div class="prod-stock">
                                        <?php if ($p['stock'] > 0): ?>
                                            <span class="stock-status in-stock"><i class="fa-solid fa-circle"></i> En stock (<?php echo $p['stock']; ?>)</span>
                                        <?php else: ?>
                                            <span class="stock-status out-of-stock"><i class="fa-solid fa-circle"></i> Indisponible</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="prod-rating">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <?php if ($p['stock'] > 0): ?>
                                    <button class="add-to-cart-btn" onclick="addToCart(<?php echo $p['id']; ?>, '<?php echo addslashes($p['nom']); ?>', <?php echo $p['prix']; ?>, '<?php echo addslashes($p['image']); ?>', <?php echo $p['stock']; ?>)">
                                        <i class="fa-solid fa-plus"></i> Ajouter au panier
                                    </button>
                                <?php else: ?>
                                    <button class="add-to-cart-btn disabled" disabled>
                                        Rupture de stock
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-products">Aucun produit disponible en ce moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- RESERVATION SECTION -->
    <section id="reservation" class="reservation-section">
        <div class="container">
            <div class="reservation-box">
                <div class="res-info-side">
                    <span class="section-tag">Réservations</span>
                    <h2>Réservez votre table ou vos fournées spéciales</h2>
                    <p>Vous prévoyez un événement, une réunion ou vous souhaitez simplement vous assurer d'avoir une table calme pour vos viennoiseries du matin ? Remplissez ce formulaire.</p>
                    <p>Pour des commandes spéciales supérieures à 20 000 FCFA, veuillez également effectuer une réservation au moins 24 heures à l'avance.</p>
                    <div class="res-details">
                        <div class="res-detail-item">
                            <i class="fa-solid fa-phone"></i>
                            <div>
                                <h4>Téléphone portable</h4>
                                <p>+225 0141054812</p>
                            </div>
                        </div>
                        <div class="res-detail-item">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <h4>Horaires d'ouverture</h4>
                                <p>Lundi - Dimanche : 06:00 - 21:00</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="res-form-side">
                    <form action="index.php" method="POST" class="booking-form">
                        <input type="hidden" name="action" value="reserver">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="client_nom"><i class="fa-solid fa-user"></i> Nom complet</label>
                                <input type="text" name="client_nom" id="client_nom" placeholder="Votre nom" required>
                            </div>
                            <div class="form-group">
                                <label for="client_telephone"><i class="fa-solid fa-phone"></i> Numéro Téléphone</label>
                                <input type="tel" name="client_telephone" id="client_telephone" placeholder="Ex: +225 0707..." required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="date_reservation"><i class="fa-solid fa-calendar"></i> Date</label>
                                <input type="date" name="date_reservation" id="date_reservation" required>
                            </div>
                            <div class="form-group">
                                <label for="heure_reservation"><i class="fa-solid fa-clock"></i> Heure</label>
                                <input type="time" name="heure_reservation" id="heure_reservation" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nombre_personnes"><i class="fa-solid fa-users"></i> Nombre de personnes</label>
                            <select name="nombre_personnes" id="nombre_personnes">
                                <option value="1">1 Personne</option>
                                <option value="2" selected>2 Personnes</option>
                                <option value="3">3 Personnes</option>
                                <option value="4">4 Personnes</option>
                                <option value="6">6 Personnes</option>
                                <option value="8">8+ Personnes</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="details"><i class="fa-solid fa-comment-dots"></i> Instructions spéciales / Détails</label>
                            <textarea name="details" id="details" placeholder="Détaillez votre besoin (ex: table terrasse, commande spéciale...)"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Confirmer ma réservation</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- AVIS SECTION -->
    <section id="avis" class="avis-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Avis Clients</span>
                <h2>Ce que nos clients disent</h2>
            </div>

            <!-- AVIS GRID -->
            <div class="reviews-grid">
                <?php if (mysqli_num_rows($avis_clients) > 0): ?>
                    <?php while ($av = mysqli_fetch_assoc($avis_clients)): ?>
                        <div class="review-card animate-on-scroll">
                            <div class="review-header">
                                <div class="review-avatar">
                                    <i class="fa-solid fa-circle-user"></i>
                                </div>
                                <div class="review-meta">
                                    <h4><?php echo htmlspecialchars($av['client_nom']); ?></h4>
                                    <span class="review-date"><?php echo date('d M Y', strtotime($av['date_creation'])); ?></span>
                                </div>
                                <div class="review-stars">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star <?php echo $i <= $av['note'] ? 'active' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="review-text">" <?php echo htmlspecialchars($av['commentaire']); ?> "</p>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-reviews">Aucun avis publié pour l'instant. Soyez le premier !</p>
                <?php endif; ?>
            </div>

            <!-- LEAVE A REVIEW BOX -->
            <div class="write-review-box">
                <h3>Partagez votre expérience</h3>
                <form action="index.php" method="POST" class="review-form">
                    <input type="hidden" name="action" value="avis">
                    
                    <div class="review-form-row">
                        <div class="form-group flex-2">
                            <label for="review_nom">Votre Nom</label>
                            <input type="text" name="client_nom" id="review_nom" placeholder="Ex: Jean-Marc" required>
                        </div>
                        <div class="form-group flex-1">
                            <label>Note Étoilée</label>
                            <div class="star-rating-input">
                                <input type="radio" id="star5" name="note" value="5" checked><label for="star5" title="5 étoiles"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" id="star4" name="note" value="4"><label for="star4" title="4 étoiles"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" id="star3" name="note" value="3"><label for="star3" title="3 étoiles"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" id="star2" name="note" value="2"><label for="star2" title="2 étoiles"><i class="fa-solid fa-star"></i></label>
                                <input type="radio" id="star1" name="note" value="1"><label for="star1" title="1 étoile"><i class="fa-solid fa-star"></i></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="review_comm">Votre commentaire</label>
                        <textarea name="commentaire" id="review_comm" placeholder="Racontez-nous ce que vous avez pensé de nos produits..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Publier mon avis</button>
                </form>
            </div>
        </div>
    </section>

    <!-- LOCALISATION SECTION -->
    <section id="localisation" class="localisation-section">
        <div class="container">
            <div class="localisation-box">
                <div class="loc-text-side">
                    <span class="section-tag">Notre Position</span>
                    <h2>Où nous trouver à Yamoussoukro ?</h2>
                    <p>La boulangerie <strong>Fournil D'or</strong> est stratégiquement située au centre de Yamoussoukro, à proximité des grandes écoles et des habitations, pour vous servir au quotidien.</p>
                    
                    <div class="loc-info-items">
                        <div class="loc-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <h4>Adresse Physique</h4>
                                <p>Quartier Millionnaire, non loin de l'INP-HB, Yamoussoukro</p>
                            </div>
                        </div>
                        <div class="loc-item">
                            <i class="fa-solid fa-envelope"></i>
                            <div>
                                <h4>E-mail</h4>
                                <p>contact@fournildor.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="loc-map-side">
                    <!-- Google Maps Iframe centré sur Yamoussoukro -->
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3947.5348987483863!2d-5.275525524177114!3d6.826315219574488!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfc2a138eb1511ff%3A0xe54d868953ea6f0a!2sINP-HB%20Sud!5e0!3m2!1sfr!2sci!4v1716382103444!5m2!1sfr!2sci" 
                        width="100%" 
                        height="450" 
                        style="border:0; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- CLIENT FOOTER -->
    <footer class="client-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3><i class="fa-solid fa-bread-slice"></i> Fournil D'or</h3>
                    <p>Le meilleur de la boulangerie ivoirienne à Yamoussoukro.</p>
                </div>
                <div class="footer-links">
                    <h4>Navigation</h4>
                    <a href="#accueil">Accueil</a>
                    <a href="#propos">À Propos</a>
                    <a href="#produits">Nos Produits</a>
                    <a href="#reservation">Réservations</a>
                </div>
                <div class="footer-contact">
                    <h4>Contact</h4>
                    <p><i class="fa-solid fa-phone"></i> +225 0141054812</p>
                    <p><i class="fa-solid fa-envelope"></i> contact@fournildor.com</p>
                    <p><i class="fa-solid fa-location-dot"></i> Yamoussoukro, CI</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Fournil D'or - Tous droits réservés. Développé pour Marie Ettien.</p>
            </div>
        </div>
    </footer>

    <!-- CART DRAWER (TIROIR PANIER LATÉRAL) -->
    <div class="cart-drawer-overlay" id="cart-overlay" onclick="toggleCartDrawer()"></div>
    <div class="cart-drawer" id="cart-drawer">
        <div class="cart-drawer-header">
            <h3>Votre Panier</h3>
            <button class="close-cart-btn" onclick="toggleCartDrawer()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="cart-drawer-body" id="cart-items-container">
            <!-- Items de panier injectés par JS -->
            <p class="empty-cart-message">Votre panier est vide.</p>
        </div>
        <div class="cart-drawer-footer">
            <div class="cart-total-row">
                <span>Total :</span>
                <span id="cart-total-value">0 FCFA</span>
            </div>
            
            <form id="checkout-form" onsubmit="submitOrder(event)" class="cart-checkout-form">
                <div class="form-group">
                    <input type="text" id="checkout-name" placeholder="Votre nom complet" required>
                </div>
                <div class="form-group">
                    <input type="tel" id="checkout-phone" placeholder="Numéro WhatsApp (Ex: +225...)" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-brands fa-whatsapp"></i> Commander via WhatsApp
                </button>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT FOR CART AND INTERACTIVE FEATURES -->
    <script>
        // State for Shopping Cart
        let cart = [];

        // Save Cart to Local Storage
        function saveCart() {
            localStorage.setItem('fournil_cart', JSON.stringify(cart));
            updateCartUI();
        }

        // Load Cart from Local Storage
        function loadCart() {
            const saved = localStorage.getItem('fournil_cart');
            if (saved) {
                try {
                    cart = JSON.parse(saved);
                } catch(e) {
                    cart = [];
                }
            }
            updateCartUI();
        }

        // Add Product to Cart
        function addToCart(id, nom, prix, image, maxStock) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.quantity < maxStock) {
                    existing.quantity += 1;
                    showFloatingNotification(`Ajouté : +1 ${nom}`);
                } else {
                    alert(`Désolé, le stock maximal disponible pour ce produit est de ${maxStock}.`);
                }
            } else {
                cart.push({ id, nom, prix, image, quantity: 1, maxStock });
                showFloatingNotification(`Ajouté au panier : ${nom}`);
            }
            saveCart();
        }

        // Remove or Decrement Product from Cart
        function updateQuantity(id, delta) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += delta;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => i.id !== id);
                } else if (item.quantity > item.maxStock) {
                    item.quantity = item.maxStock;
                    alert(`Stock limité à ${item.maxStock} pour cet article.`);
                }
            }
            saveCart();
        }

        // Toggle Cart Drawer
        function toggleCartDrawer() {
            const drawer = document.getElementById('cart-drawer');
            const overlay = document.getElementById('cart-overlay');
            drawer.classList.toggle('open');
            overlay.classList.toggle('open');
        }

        // Toggle Mobile Navigation Menu
        function toggleMobileMenu() {
            const menu = document.querySelector('.nav-menu');
            menu.classList.toggle('mobile-open');
        }

        // Filter Products by Category
        function filterProducts(category) {
            // Update Active Tab Button
            const buttons = document.querySelectorAll('.category-tabs .tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Filter cards
            const cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                if (category === 'tous' || card.getAttribute('data-category') === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Display Floating Mini-Notification
        function showFloatingNotification(msg) {
            const notif = document.createElement('div');
            notif.className = 'cart-notification';
            notif.innerHTML = `<i class="fa-solid fa-circle-check"></i> ${msg}`;
            document.body.appendChild(notif);
            setTimeout(() => {
                notif.style.opacity = '1';
                notif.style.transform = 'translateY(0)';
            }, 50);
            setTimeout(() => {
                notif.style.opacity = '0';
                notif.style.transform = 'translateY(-20px)';
                setTimeout(() => notif.remove(), 400);
            }, 3000);
        }

        // Render Cart items in Sidebar
        function updateCartUI() {
            const container = document.getElementById('cart-items-container');
            const badge = document.getElementById('cart-badge');
            const totalValue = document.getElementById('cart-total-value');
            
            // Total items count
            const totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);
            badge.textContent = totalCount;
            badge.style.display = totalCount > 0 ? 'flex' : 'none';

            // Calculate total price
            const totalPrice = cart.reduce((sum, item) => sum + (item.prix * item.quantity), 0);
            totalValue.textContent = totalPrice.toLocaleString('fr-FR') + ' FCFA';

            if (cart.length === 0) {
                container.innerHTML = `<p class="empty-cart-message">Votre panier est vide.</p>`;
                return;
            }

            let html = '';
            cart.forEach(item => {
                html += `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.nom}" class="cart-item-img" onerror="this.src='https://images.unsplash.com/photo-1509440159596-0249088772ff?w=100&q=80'">
                    <div class="cart-item-info">
                        <h4>${item.nom}</h4>
                        <p class="cart-item-price">${item.prix.toLocaleString('fr-FR')} F</p>
                        <div class="cart-item-qty">
                            <button onclick="updateQuantity(${item.id}, -1)"><i class="fa-solid fa-minus"></i></button>
                            <span>${item.quantity}</span>
                            <button onclick="updateQuantity(${item.id}, 1)"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    <button class="cart-item-remove" onclick="updateQuantity(${item.id}, -${item.quantity})">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                `;
            });
            container.innerHTML = html;
        }

        // Submit Order and Redirect to WhatsApp
        function submitOrder(e) {
            e.preventDefault();
            if (cart.length === 0) {
                alert("Votre panier est vide.");
                return;
            }

            const clientNom = document.getElementById('checkout-name').value;
            const clientTel = document.getElementById('checkout-phone').value;

            // Generate textual summary of the order
            let summaryText = "";
            let totalPrice = 0;
            cart.forEach(item => {
                const lineTotal = item.prix * item.quantity;
                summaryText += `${item.quantity}x ${item.nom} (${lineTotal.toLocaleString('fr-FR')} FCFA)\n`;
                totalPrice += lineTotal;
            });

            // Call AJAX to save the order in SQL database first
            const formData = new FormData();
            formData.append('action', 'commander');
            formData.append('client_nom', clientNom);
            formData.append('client_telephone', clientTel);
            formData.append('produits_details', summaryText.trim());
            formData.append('total', totalPrice);

            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Success in saving to DB, now build WhatsApp redirection link
                    const phoneNumber = "2250141054812"; // Marie's target WhatsApp
                    const intro = `Bonjour Fournil D'or, je m'appelle ${clientNom} (${clientTel}). Je souhaite finaliser ma commande :\n\n`;
                    const outro = `\nTotal de la commande : ${totalPrice.toLocaleString('fr-FR')} FCFA.`;
                    
                    const fullMessage = intro + summaryText + outro;
                    const encodedMessage = encodeURIComponent(fullMessage);
                    
                    const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
                    
                    // Clear cart
                    cart = [];
                    saveCart();
                    toggleCartDrawer();
                    document.getElementById('checkout-form').reset();
                    
                    // Open WhatsApp link
                    window.open(whatsappUrl, '_blank');
                } else {
                    alert("Une erreur s'est produite lors de l'enregistrement de votre commande en base de données. " + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Impossible d'enregistrer la commande. Veuillez vérifier votre connexion.");
            });
        }

        // Initialize Cart on Load
        document.addEventListener('DOMContentLoaded', () => {
            loadCart();
            
            // Set Date default to today
            const dateInput = document.getElementById('date_reservation');
            if(dateInput) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.setAttribute('min', today);
                dateInput.value = today;
            }
        });
    </script>
</body>
</html>