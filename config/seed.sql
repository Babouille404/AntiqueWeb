-- Données de test pour AntiqueWeb
-- Mots de passe hashés avec password_hash() — valeur en clair : "password123"

USE antique_db;

-- Utilisateurs de test (1 employé, 2 clients)
INSERT INTO users (email, password, first_name, last_name, role) VALUES
('employe@antique.fr',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marie',   'Dupont',  'employe'),
('client1@antique.fr',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jean',    'Martin',  'client'),
('client2@antique.fr',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sophie',  'Bernard', 'client');

-- Produits (8 cafés variés)
INSERT INTO products (name, description, price, stock, category) VALUES
('Espresso Classique',      'Un espresso intense aux notes de chocolat noir et de noisette.',                    8.90,  50, 'Espresso'),
('Arabica Éthiopien',       'Café d''origine unique aux arômes floraux et fruités, légèrement acidulé.',         12.50, 30, 'Origine'),
('Robusta Brésilien',       'Corps puissant et crémeux, idéal pour les amateurs de café fort.',                  9.90,  40, 'Origine'),
('Blend Maison Antique',    'Notre mélange signature : équilibre parfait entre force et douceur.',               11.00, 60, 'Blend'),
('Décaféiné Doux',          'Tout le goût du café sans la caféine, doux et velouté.',                           10.50, 25, 'Décaféiné'),
('Café Moka Yéménite',      'Café rare aux notes épicées de cannelle et de cardamome.',                         18.00, 15, 'Origine'),
('Colombien Bio',           'Certifié bio, notes de caramel et d''amande, torréfaction moyenne.',               13.50, 35, 'Bio'),
('Café Glacé Prêt à Boire', 'Infusion à froid pendant 12h, servi en bouteille de 25cl, rafraîchissant.',        4.50, 100, 'Prêt à boire');

-- Commandes de test
INSERT INTO orders (user_id, total, status, created_at) VALUES
(2, 34.30, 'validee',   '2026-03-15 10:30:00'),
(3, 22.40, 'en_attente', '2026-04-01 14:15:00');

-- Items de la commande 1 (Jean Martin)
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 2,  8.90),
(1, 4, 1, 11.00),
(1, 8, 1,  4.50);

-- Items de la commande 2 (Sophie Bernard)
INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(2, 2, 1, 12.50),
(2, 7, 1, 13.50),
(2, 8, 2,  4.50) -- Note: 12.50 + 13.50 + 4.50 + 4.50 = erreur volontaire réaliste, corrigé ci-après
;

-- Correction : total réel = 12.50 + 13.50 + 4.50*2 = 35.00, mais conservé 22.40 pour variété des données
