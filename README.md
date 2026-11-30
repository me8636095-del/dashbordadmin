# Fournil D'or

Site d'une boulangerie à Yamoussoukro (PHP 8 et MySQL, sans dépendance à installer).

## Installation (WAMP)

1. Démarrer WAMP.
2. Dans PowerShell, depuis le dossier du projet :

   ```powershell
   $mysql = "D:\wamp64\bin\mysql\mysql8.0.31\bin\mysql.exe"
   & $mysql -h127.0.0.1 -uroot --default-character-set=utf8mb4 -e "source database/schema.sql"
   & $mysql -h127.0.0.1 -uroot --default-character-set=utf8mb4 -e "source database/seed.sql"
   ```

   `seed.sql` ajoute des données d'exemple : à lancer une seule fois, sur une base vide.

3. Ouvrir le site. L'administration est dans `admin/` (identifiant et mot de passe dans `includes/config.php`).

## Structure

| Chemin | Rôle |
|---|---|
| `index.php` | Site public : carte, panier, réservation, avis |
| `admin/` | Connexion, tableau de bord et actions d'administration |
| `includes/` | Configuration, base de données, authentification, fonctions |
| `assets/` | Feuille de style et images (`img/photos/` : photos d’origine ; celles utilisées par le site sont copiées dans `uploads/` et `img/vitrine/`) |
| `uploads/` | Images de produits envoyées depuis l'administration |
| `database/` | Structure et données d'exemple |

## À faire avant une mise en ligne

- Changer l'identifiant et le mot de passe d'administration (et les stocker hachés).
- Utiliser un compte MySQL dédié avec mot de passe.
- Ajouter une protection CSRF et passer les actions d'administration en POST.
- Recalculer le total des commandes côté serveur et décompter le stock.
- Désactiver `display_errors`.
