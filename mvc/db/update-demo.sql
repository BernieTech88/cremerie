SET NAMES utf8mb4;
USE cremerie_db;

UPDATE users
SET first_name = 'Élodie', last_name = 'Caron'
WHERE email = 'camille.client@example.com';

UPDATE users
SET first_name = 'Hugo', last_name = 'Pelletier'
WHERE email = 'sam.client@example.com';

UPDATE shops
SET address = '24, allée du Sorbet'
WHERE name = 'Le Cornet du Quartier'
    AND owner_id = (
        SELECT id FROM users
        WHERE email = 'alex.owner@example.com'
    );

UPDATE reviews
SET comment = 'Le sorbet à la poire est devenu mon préféré. Une belle découverte après notre promenade !'
WHERE user_id = (
    SELECT id FROM users
    WHERE email = 'camille.client@example.com'
)
AND shop_id = (
    SELECT id FROM shops
    WHERE name = 'Le Cornet du Quartier'
        AND owner_id = (
            SELECT id FROM users
            WHERE email = 'alex.owner@example.com'
        )
);

UPDATE reviews
SET comment = 'Nous avons partagé une coupe vanille et caramel. Le service était agréable, mais il y avait un peu d’attente.'
WHERE user_id = (
    SELECT id FROM users
    WHERE email = 'sam.client@example.com'
)
AND shop_id = (
    SELECT id FROM shops
    WHERE name = 'Le Cornet du Quartier'
        AND owner_id = (
            SELECT id FROM users
            WHERE email = 'alex.owner@example.com'
        )
);