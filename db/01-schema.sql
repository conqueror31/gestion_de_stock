CREATE DATABASE IF NOT EXISTS gestion_de_stock
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_de_stock;


-- ============================================================
-- TABLE 1 : users  (classe User + Admin + Seller + SupplierUser)
-- ============================================================

CREATE TABLE IF NOT EXISTS users (
    id            INT          AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(100) NOT NULL,
    prenom        VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    passwordHash  VARCHAR(255) NOT NULL,
    role          ENUM('admin', 'seller', 'supplier') NOT NULL,
    createdAt     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- attribut de Seller
    caisse        VARCHAR(50)  NULL,

    -- attribut de SupplierUser
    supplierId    INT          NULL
)ENGINE=InnoDB;


-- ============================================================
-- TABLE 2 : categories  (classe Category)
-- ============================================================

CREATE TABLE IF NOT EXISTS categories (
    id            INT          AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(100) NOT NULL,
    description   TEXT         NULL
)ENGINE=InnoDB;


-- ============================================================
-- TABLE 3 : suppliers  (classe Supplier)
-- ============================================================

CREATE TABLE IF NOT EXISTS suppliers (
    id            INT          AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(150) NOT NULL,
    contact       VARCHAR(150) NULL,
    email         VARCHAR(150) NULL UNIQUE,
    telephone     VARCHAR(20)  NULL
)ENGINE=InnoDB;


-- ============================================================
-- TABLE 4 : products  (classe Product)
-- ============================================================

CREATE TABLE IF NOT EXISTS products (
    id            INT            AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(150)   NOT NULL,
    description   TEXT           NULL,
    prixAchat     DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    prixVente     DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    categoryId    INT            NOT NULL,
    supplierId    INT            NOT NULL,
    createdAt     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Clés étrangères
    CONSTRAINT fk_product_category
        FOREIGN KEY (categoryId) REFERENCES categories(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    CONSTRAINT fk_product_supplier
        FOREIGN KEY (supplierId) REFERENCES suppliers(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
)ENGINE=InnoDB;


-- ============================================================
-- TABLE 5 : stocks  (classe Stock)
-- ============================================================

CREATE TABLE IF NOT EXISTS stocks (
    id            INT      AUTO_INCREMENT PRIMARY KEY,
    productId     INT      NOT NULL UNIQUE,   -- 1 produit = 1 stock
    quantite      INT      NOT NULL DEFAULT 0,
    seuilAlerte   INT      NOT NULL DEFAULT 5,
    updatedAt     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                           ON UPDATE CURRENT_TIMESTAMP,

    -- Clé étrangère
    CONSTRAINT fk_stock_product
        FOREIGN KEY (productId) REFERENCES products(id)
        ON DELETE CASCADE ON UPDATE CASCADE
)ENGINE=InnoDB;


-- ============================================================
-- TABLE 6 : sales  (classe Sale)
-- ============================================================

CREATE TABLE IF NOT EXISTS sales (
    id            INT            AUTO_INCREMENT PRIMARY KEY,
    sellerId      INT            NOT NULL,
    totalTTC      DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    dateVente     DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status        ENUM('validee', 'annulee', 'en_cours')
                                 NOT NULL DEFAULT 'en_cours',

    -- Clé étrangère
    CONSTRAINT fk_sale_seller
        FOREIGN KEY (sellerId) REFERENCES users(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
)ENGINE=InnoDB;


-- ============================================================
-- TABLE 7 : sale_items  (classe SaleItem)
-- ============================================================

CREATE TABLE IF NOT EXISTS sale_items (
    id            INT            AUTO_INCREMENT PRIMARY KEY,
    saleId        INT            NOT NULL,
    productId     INT            NOT NULL,
    quantite      INT            NOT NULL DEFAULT 1,
    prixUnitaire  DECIMAL(10, 2) NOT NULL,

    -- Clés étrangères
    CONSTRAINT fk_saleitem_sale
        FOREIGN KEY (saleId) REFERENCES sales(id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_saleitem_product
        FOREIGN KEY (productId) REFERENCES products(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
)ENGINE=InnoDB;


-- ============================================================
-- AJOUT clé étrangère sur users.supplierId
-- (après création de suppliers)
-- ============================================================

ALTER TABLE users
    ADD CONSTRAINT fk_user_supplier
    FOREIGN KEY (supplierId) REFERENCES suppliers(id)
    ON DELETE SET NULL ON UPDATE CASCADE;