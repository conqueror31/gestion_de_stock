SET NAMES utf8mb4;
USE gestion_de_stock;

-- Catégories
INSERT INTO categories (nom, description) VALUES
('Boissons',         'Eau, jus, sodas'),
('Épicerie',         'Produits alimentaires secs'),
('Produits Laitiers','Lait, fromage, beurre'),
('Hygiène',          'Savon, shampoing, dentifrice');

-- Fournisseurs
INSERT INTO suppliers (nom, contact, email, telephone) VALUES
('Danone Maroc',   'Ali Hassan',   'ali@danone.ma',   '0661234567'),
('Nestlé Maroc',   'Sara Idrissi', 'sara@nestle.ma',  '0662345678'),
('Centrale Laitière','Omar Benali', 'omar@centrale.ma','0663456789');

-- Utilisateurs (mot de passe = "password123" hashé en bcrypt)
INSERT INTO users (nom, prenom, email, passwordHash, role, caisse, supplierId) VALUES
('Alami',   'Youssef', 'admin@magasin.ma',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin',    NULL, NULL),

('Bennani', 'Sara',    'sara@magasin.ma',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'seller',  'Caisse N°1', NULL),

('Hassan',  'Karim',   'karim@danone.ma',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'supplier', NULL, 1);

-- Produits
INSERT INTO products (nom, description, prixAchat, prixVente, categoryId, supplierId) VALUES
('Eau Minérale 1.5L', 'Eau Sidi Ali',      3.00,  5.50,  1, 1),
('Lait Centrale 1L',  'Lait demi-écrémé',  6.00,  9.00,  3, 3),
('Yaourt Nature',     'Yaourt Danone',      4.50,  7.00,  3, 1),
('Savon Dove',        'Savon hydratant',   12.00, 18.00,  4, 2);

-- Stocks
INSERT INTO stocks (productId, quantite, seuilAlerte) VALUES
(1, 100, 10),
(2,  50,  5),
(3,  30,  5),
(4,   4,  5);