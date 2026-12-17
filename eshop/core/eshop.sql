-- MySQL 8.0+
-- Import in phpMyAdmin or run: mysql -u root -p < core/eshop.sql

CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

CREATE TABLE IF NOT EXISTS catalog (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(180) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    pubyear SMALLINT UNSIGNED NOT NULL,
    CHECK (price >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL UNIQUE,
    customer VARCHAR(180) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ordered_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(64) NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    CONSTRAINT fk_ordered_items_order FOREIGN KEY (order_id)
        REFERENCES orders(order_id) ON DELETE CASCADE,
    CONSTRAINT fk_ordered_items_catalog FOREIGN KEY (item_id)
        REFERENCES catalog(id) ON DELETE RESTRICT,
    CHECK (quantity > 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP PROCEDURE IF EXISTS spAddItemToCatalog;
DROP PROCEDURE IF EXISTS spGetCatalog;
DROP PROCEDURE IF EXISTS spGetItemsForBasket;
DROP PROCEDURE IF EXISTS spSaveOrder;
DROP PROCEDURE IF EXISTS spSaveOrderedItems;
DROP PROCEDURE IF EXISTS spGetOrders;
DROP PROCEDURE IF EXISTS spGetOrderedItems;
DROP PROCEDURE IF EXISTS spSaveAdmin;
DROP PROCEDURE IF EXISTS spGetAdmin;

DELIMITER $$

CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255), IN p_author VARCHAR(180),
    IN p_price DECIMAL(10,2), IN p_pubyear SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO catalog(title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END$$

CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear
    FROM catalog ORDER BY id DESC;
END$$

CREATE PROCEDURE spGetItemsForBasket(IN p_items JSON)
BEGIN
    SELECT c.id, c.title, c.author, c.price, c.pubyear, basket_rows.quantity
    FROM JSON_TABLE(
        p_items, '$[*]' COLUMNS (
            item_id INT PATH '$.item_id',
            quantity INT PATH '$.quantity'
        )
    ) AS basket_rows
    INNER JOIN catalog AS c ON c.id = basket_rows.item_id
    ORDER BY c.title;
END$$

CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(64), IN p_customer VARCHAR(180),
    IN p_email VARCHAR(190), IN p_phone VARCHAR(40),
    IN p_address VARCHAR(255), IN p_created DATETIME
)
BEGIN
    INSERT INTO orders(order_id, customer, email, phone, address, created)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address, p_created);
END$$

CREATE PROCEDURE spSaveOrderedItems(IN p_order_id VARCHAR(64), IN p_items JSON)
BEGIN
    INSERT INTO ordered_items(order_id, item_id, quantity)
    SELECT p_order_id, basket_rows.item_id, basket_rows.quantity
    FROM JSON_TABLE(
        p_items, '$[*]' COLUMNS (
            item_id INT PATH '$.item_id',
            quantity INT PATH '$.quantity'
        )
    ) AS basket_rows
    WHERE basket_rows.item_id > 0 AND basket_rows.quantity > 0;
END$$

CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created
    FROM orders ORDER BY created DESC, id DESC;
END$$

CREATE PROCEDURE spGetOrderedItems(IN p_order_id VARCHAR(64))
BEGIN
    SELECT c.id, c.title, c.author, c.price, c.pubyear, oi.quantity
    FROM ordered_items AS oi
    INNER JOIN catalog AS c ON c.id = oi.item_id
    WHERE oi.order_id = p_order_id
    ORDER BY c.title;
END$$

CREATE PROCEDURE spSaveAdmin(
    IN p_login VARCHAR(80), IN p_password VARCHAR(255), IN p_email VARCHAR(190)
)
BEGIN
    INSERT INTO admins(login, password, email)
    VALUES (p_login, p_password, p_email);
END$$

CREATE PROCEDURE spGetAdmin(IN p_login VARCHAR(80))
BEGIN
    SELECT id, login, password, email, created
    FROM admins WHERE login = p_login LIMIT 1;
END$$

DELIMITER ;

-- Optional sample data:
-- INSERT INTO catalog(title, author, price, pubyear)
-- VALUES ('Clean Code', 'Robert C. Martin', 2500.00, 2008),
--        ('Анализ алгоритмов', 'Томас Кормен', 3200.00, 2022);
