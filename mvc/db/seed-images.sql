SET NAMES utf8mb4;
USE cremerie_db;

INSERT INTO shop_images (shop_id, image_url, position) VALUES
(
    (SELECT id FROM shops
     WHERE name = 'Le Cornet du Quartier'
       AND owner_id = (
           SELECT id FROM users
           WHERE email = 'alex.owner@example.com'
       )),
    '/public/images/1.jpg',
    1
),
(
    (SELECT id FROM shops
     WHERE name = 'Le Cornet du Quartier'
       AND owner_id = (
           SELECT id FROM users
           WHERE email = 'alex.owner@example.com'
       )),
    '/public/images/2.webp',
    2
),
(
    (SELECT id FROM shops
     WHERE name = 'Le Cornet du Quartier'
       AND owner_id = (
           SELECT id FROM users
           WHERE email = 'alex.owner@example.com'
       )),
    '/public/images/3.jpg',
    3
);