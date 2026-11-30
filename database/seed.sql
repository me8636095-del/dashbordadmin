-- Données d'exemple : à importer une seule fois, sur une base vide.
SET NAMES utf8mb4;
USE boulangerie;
INSERT INTO produits (nom, prix, image, categorie, description, stock) VALUES
('Pain au levain', 2500, 'pain-au-levain.jpg', 'Pains', 'Un délicieux pain artisanal au levain naturel cuit au feu de bois.', 15),
('Croissant au beurre', 1500, 'croissant-au-beurre.jpg', 'Viennoiseries', 'Feuilletage croustillant pur beurre de baratte.', 45),
('Pain au chocolat', 600, 'pain-au-chocolat.jpg', 'Viennoiseries', 'Un classique irrésistible garni de barres de chocolat noir.', 60),
('Tarte aux fraises', 3500, 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=400&q=80', 'Pâtisseries', 'Une tarte croustillante avec crème pâtissière onctueuse et fraises fraîches.', 8),
('Baguette de tradition', 150, 'baguette-de-tradition.jpg', 'Pains', 'La baguette de tradition française croustillante et alvéolée.', 120),
('Mille-feuille', 1200, 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400&q=80', 'Pâtisseries', 'Trois couches de pâte feuilletée caramélisée et crème pâtissière parfumée.', 12);

INSERT INTO commandes (client_nom, client_telephone, produits_details, total, statut) VALUES
('Koffi Kouamé', '+225 0707070707', '2x Baguette de tradition (300 FCFA), 1x Croissant au beurre (1500 FCFA)', 1800, 'Confirmée'),
('Awa Diop', '+225 0505050505', '1x Tarte aux fraises (3500 FCFA)', 3500, 'Confirmée'),
('Jean-Marc Yao', '+225 0102030405', '2x Pain au chocolat (1200 FCFA), 1x Pain au levain (2500 FCFA)', 3700, 'En attente');

INSERT INTO reservations (client_nom, client_telephone, date_reservation, heure_reservation, nombre_personnes, details, statut) VALUES
('Marie-Laure Koné', '+225 0541054812', '2026-06-01', '16:00:00', 4, 'Réservation de table près de la fenêtre.', 'Confirmée'),
('Yao N\'Guessan', '+225 0708091011', '2026-06-02', '09:30:00', 2, 'Réunion d\'affaires informelle.', 'En attente');

INSERT INTO avis (client_nom, commentaire, note) VALUES
('Awa Diop', 'Les meilleurs croissants de Yamoussoukro ! Toujours chauds et croustillants.', 5),
('Koffi Kouamé', 'Le pain au levain a une mie bien alvéolée et une croûte croustillante, magnifique !', 5),
('Yao Yao', 'Très bonne boulangerie, service rapide. Les pâtisseries sont excellentes.', 4),
('Fatou Coulibaly', 'Un accueil toujours chaleureux. Je recommande la tarte aux fraises !', 5);

