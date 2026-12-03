/* Site vitrine : panier, filtres, menu mobile et messages. */

const WHATSAPP = '2250141054812';
const CLE_PANIER = 'fournil_cart';

const tiroir = document.getElementById('cart-drawer');
const voile = document.getElementById('cart-overlay');
const contenu = document.getElementById('cart-items-container');
let panier = [];

/* Texte inséré dans du HTML */
function escapeHtml(valeur) {
    const entites = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
    return String(valeur).replace(/[&<>"']/g, c => entites[c]);
}

const francs = n => n.toLocaleString('fr-FR') + ' FCFA';
const total = () => panier.reduce((somme, a) => somme + a.prix * a.quantity, 0);

let minuteur;
function annoncer(texte) {
    const zone = document.getElementById('annonce');
    zone.textContent = texte;
    zone.classList.add('visible');
    clearTimeout(minuteur);
    minuteur = setTimeout(() => zone.classList.remove('visible'), 3000);
}

/* ---------- Panier ---------- */
function afficherPanier() {
    const nombre = panier.reduce((somme, a) => somme + a.quantity, 0);
    document.getElementById('cart-badge').textContent = nombre;
    document.getElementById('cart-total-value').textContent = francs(total());
    document.getElementById('checkout-submit').disabled = panier.length === 0;

    contenu.innerHTML = panier.length === 0
        ? '<p class="vide">Votre panier est vide. Ajoutez un produit depuis la carte.</p>'
        : panier.map(a => `
            <div class="ligne">
                <img src="${escapeHtml(a.image)}" alt="">
                <div>
                    <h3>${escapeHtml(a.nom)}</h3>
                    <p>${francs(a.prix)}</p>
                    <div class="quantite">
                        <button type="button" data-id="${Number(a.id)}" data-delta="-1" aria-label="Retirer un">−</button>
                        <span>${Number(a.quantity)}</span>
                        <button type="button" data-id="${Number(a.id)}" data-delta="1" aria-label="Ajouter un">+</button>
                    </div>
                </div>
                <button type="button" class="retirer" data-id="${Number(a.id)}" data-delta="${-Number(a.quantity)}" aria-label="Supprimer du panier">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                </button>
            </div>`).join('');
}

function enregistrer() {
    try { localStorage.setItem(CLE_PANIER, JSON.stringify(panier)); } catch (e) { /* stockage indisponible */ }
    afficherPanier();
}

function ajouter({ id, nom, prix, image, stock }) {
    const article = panier.find(a => a.id === id);
    if (article && article.quantity >= stock) {
        annoncer(`Stock limité à ${stock} pour « ${nom} ».`);
        return;
    }
    if (article) {
        article.quantity += 1;
    } else {
        panier.push({ id, nom, prix, image, quantity: 1, maxStock: stock });
    }
    annoncer(`Ajouté au panier : ${nom}`);
    enregistrer();
}

function changerQuantite(id, delta) {
    const article = panier.find(a => a.id === id);
    if (!article) return;
    if (article.quantity + delta > article.maxStock) {
        annoncer(`Stock limité à ${article.maxStock} pour « ${article.nom} ».`);
        return;
    }
    article.quantity += delta;
    panier = panier.filter(a => a.quantity > 0);
    enregistrer();
}

function ouvrirPanier(ouvert) {
    const etaitOuvert = tiroir.classList.contains('ouvert');
    tiroir.classList.toggle('ouvert', ouvert);
    voile.classList.toggle('ouvert', ouvert);
    tiroir.inert = !ouvert;
    if (ouvert) tiroir.querySelector('[data-fermer-panier]').focus();
    else if (etaitOuvert) document.querySelector('[data-ouvrir-panier]').focus();
}

document.querySelectorAll('.ajouter').forEach(bouton => bouton.addEventListener('click', () => {
    const d = bouton.dataset;
    ajouter({ id: Number(d.id), nom: d.nom, prix: Number(d.prix), image: d.image, stock: Number(d.stock) });
}));
contenu.addEventListener('click', evenement => {
    const bouton = evenement.target.closest('button[data-delta]');
    if (bouton) changerQuantite(Number(bouton.dataset.id), Number(bouton.dataset.delta));
});
document.querySelector('[data-ouvrir-panier]').addEventListener('click', () => ouvrirPanier(true));
document.querySelectorAll('[data-fermer-panier]').forEach(el => el.addEventListener('click', () => ouvrirPanier(false)));

/* ---------- Commande : enregistrement puis WhatsApp ---------- */
document.getElementById('checkout-form').addEventListener('submit', async evenement => {
    evenement.preventDefault();
    if (panier.length === 0) return;

    const formulaire = evenement.currentTarget;
    const bouton = document.getElementById('checkout-submit');
    const nom = document.getElementById('checkout-name').value.trim();
    const telephone = document.getElementById('checkout-phone').value.trim();
    const resume = panier.map(a => `${a.quantity}x ${a.nom} (${francs(a.prix * a.quantity)})`).join('\n');
    const montant = total();

    const donnees = new FormData();
    donnees.append('action', 'commander');
    donnees.append('client_nom', nom);
    donnees.append('client_telephone', telephone);
    donnees.append('produits_details', resume);
    donnees.append('total', montant);

    bouton.disabled = true;
    try {
        const reponse = await (await fetch('index.php', { method: 'POST', body: donnees })).json();
        if (reponse.status !== 'success') throw new Error(reponse.message);

        const texte = `Bonjour Fournil D'or, je m'appelle ${nom} (${telephone}). Je souhaite finaliser ma commande :\n\n`
            + `${resume}\n\nTotal de la commande : ${francs(montant)}.`;
        panier = [];
        enregistrer();
        formulaire.reset();
        // même onglet : les navigateurs mobiles bloquent souvent l'ouverture d'un nouvel onglet à ce stade
        window.location.href = `https://wa.me/${WHATSAPP}?text=${encodeURIComponent(texte)}`;
    } catch (erreur) {
        bouton.disabled = false;
        annoncer("La commande n'a pas été enregistrée. Réessayez ou appelez la boulangerie.");
    }
});

/* ---------- Filtres de la carte ---------- */
const filtres = document.querySelectorAll('.filtre');
filtres.forEach(filtre => filtre.addEventListener('click', () => {
    filtres.forEach(f => {
        f.classList.toggle('actif', f === filtre);
        f.setAttribute('aria-pressed', f === filtre);
    });
    let visibles = 0;
    document.querySelectorAll('.produit').forEach(produit => {
        produit.hidden = filtre.dataset.filtre !== 'tous' && produit.dataset.category !== filtre.dataset.filtre;
        if (!produit.hidden) visibles++;
    });
    const vide = document.getElementById('filtre-vide');
    if (vide) vide.hidden = visibles > 0;
}));

/* ---------- Menu mobile ---------- */
const menu = document.querySelector('.nav-menu');
const boutonMenu = document.querySelector('.bouton-menu');
function ouvrirMenu(ouvert) {
    menu.classList.toggle('mobile-open', ouvert);
    boutonMenu.setAttribute('aria-expanded', ouvert);
}
boutonMenu.addEventListener('click', () => ouvrirMenu(!menu.classList.contains('mobile-open')));
menu.addEventListener('click', evenement => { if (evenement.target.closest('a')) ouvrirMenu(false); });

document.addEventListener('keydown', evenement => {
    if (evenement.key === 'Escape') { ouvrirPanier(false); ouvrirMenu(false); }
});

/* ---------- Message après envoi d'un formulaire ---------- */
document.querySelector('.message button')?.addEventListener('click', e => e.currentTarget.closest('.message').remove());

if (new URLSearchParams(location.search).has('status')) {
    history.replaceState(null, '', location.pathname + location.hash);
}

/* ---------- Initialisation ---------- */
try {
    const sauvegarde = JSON.parse(localStorage.getItem(CLE_PANIER) || '[]');
    if (Array.isArray(sauvegarde)) panier = sauvegarde;
} catch (e) { panier = []; }
afficherPanier();

const date = document.getElementById('date_reservation');
date.min = date.value = new Date().toISOString().split('T')[0];
