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

## Crédits photos

Ces deux photos viennent de Wikimedia Commons (recadrées et réenregistrées). Leur licence impose de citer l'auteur :
le pied du site le fait. Si vous les remplacez, retirez aussi le crédit dans `index.php`.

| Fichier | Auteur | Licence | Source |
|---|---|---|---|
| `uploads/mille-feuille.jpg` | bryan... (Taipei) | CC BY-SA 2.0 | [page](https://commons.wikimedia.org/wiki/File:Food_%E5%8D%83%E5%B1%A4%E6%B4%BE,_Millefoglie,_%E4%BD%90%E5%8D%A1%E7%BE%A9%E5%BC%8F%E7%AA%AF%E7%83%A4%E6%8A%AB%E8%96%A9%E5%B1%8B,_ZOCA_Pizzeria_Caffetteria,_%E5%8F%B0%E5%8C%97_%2815256330479%29.jpg) |
| `uploads/tarte-aux-fraises.jpg` | Kathryn Rotondo | CC BY 2.0 | [page](https://commons.wikimedia.org/wiki/File:Moosewood_strawberry_mascarpone_tart,_2008.jpg) |

## À faire avant une mise en ligne

- Changer l'identifiant et le mot de passe d'administration (et les stocker hachés).
- Utiliser un compte MySQL dédié avec mot de passe.
- Ajouter une protection CSRF et passer les actions d'administration en POST.
- Recalculer le total des commandes côté serveur et décompter le stock.
- Désactiver `display_errors`.
