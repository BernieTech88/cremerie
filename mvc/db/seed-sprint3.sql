-- Données fictives pour la démonstration du Sprint 3.
-- À importer après seed.sql, uniquement dans une base de démonstration.
SET NAMES utf8mb4;
USE cremerie_db;

START TRANSACTION;

SET @demo_owner = (
    SELECT id FROM users
    WHERE email = 'alex.owner@example.com'
);

SET @demo_client = (
    SELECT id FROM users
    WHERE email = 'camille.client@example.com'
);

SET @demo_shop = (
    SELECT id FROM shops
    WHERE owner_id = @demo_owner
      AND name = 'Le Cornet du Quartier'
    ORDER BY id
    LIMIT 1
);

-- Coordonnées fictives : elles ne représentent pas les adresses.
-- Préserver les coordonnées déjà renseignées.
UPDATE shops
SET latitude = 45.50, longitude = -73.57
WHERE id = @demo_shop
  AND latitude IS NULL
  AND longitude IS NULL;

UPDATE shops
SET latitude = 46.50, longitude = -73.57
WHERE owner_id = @demo_owner
  AND name = 'La Pause Vanille'
  AND latitude IS NULL
  AND longitude IS NULL;

INSERT INTO products (shop_id, name, description, price)
SELECT
    @demo_shop,
    'Produit démo Sprint 3',
    'Produit fictif pour démontrer les commandes.',
    4.50
WHERE @demo_shop IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM products
      WHERE shop_id = @demo_shop
        AND name = 'Produit démo Sprint 3'
  );

SET @demo_product = (
    SELECT id FROM products
    WHERE shop_id = @demo_shop
      AND name = 'Produit démo Sprint 3'
);

INSERT INTO orders (user_id, order_number, status)
SELECT @demo_client, 'DEMO-SPRINT3-001', 'pending'
WHERE @demo_client IS NOT NULL
  AND @demo_product IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM orders
      WHERE order_number = 'DEMO-SPRINT3-001'
  );

INSERT INTO order_items
    (order_id, product_id, quantity, unit_price, subtotal)
SELECT o.id, @demo_product, 2, 4.50, 9.00
FROM orders o
WHERE o.order_number = 'DEMO-SPRINT3-001'
  AND o.user_id = @demo_client
  AND @demo_product IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM order_items oi
      WHERE oi.order_id = o.id
  );

COMMIT;