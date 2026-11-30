-- Données de démonstration du projet Crèmerie.
SET NAMES utf8mb4;
USE cremerie_db;

INSERT INTO provinces (name, code) VALUES
('Québec', 'QC'),
('Ontario', 'ON'),
('Manitoba', 'MB');

INSERT INTO cities (province_id, name) VALUES
((SELECT id FROM provinces WHERE code = 'QC'), 'Montréal'),
((SELECT id FROM provinces WHERE code = 'QC'), 'Québec'),
((SELECT id FROM provinces WHERE code = 'ON'), 'Ottawa'),
((SELECT id FROM provinces WHERE code = 'MB'), 'Winnipeg');
-- Comptes fictifs : mot de passe commun DemoCremerie2026!
INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES
('Alex', 'Gagnon', 'alex.owner@example.com',
 '$2y$10$Bl22e.GwcgUx2nVGJpen8u7RQ0t.MA1XGszLu2zYBAr9M.em6IOge',
 'owner'),
('Élodie', 'Caron', 'camille.client@example.com',
 '$2y$10$Bl22e.GwcgUx2nVGJpen8u7RQ0t.MA1XGszLu2zYBAr9M.em6IOge',
 'client'),
('Hugo', 'Pelletier', 'sam.client@example.com',
 '$2y$10$Bl22e.GwcgUx2nVGJpen8u7RQ0t.MA1XGszLu2zYBAr9M.em6IOge',
 'client');
 -- Établissements fictifs et adresses de démonstration.
INSERT INTO shops
    (owner_id, city_id, name, description, address, postal_code)
VALUES
(
    (SELECT id FROM users WHERE email = 'alex.owner@example.com'),
    (SELECT id FROM cities WHERE name = 'Montréal'
        AND province_id = (SELECT id FROM provinces WHERE code = 'QC')),
    'Le Cornet du Quartier',
    'Une crèmerie conviviale proposant des glaces artisanales et des sorbets aux fruits.',
    '24, allée du Sorbet',
    NULL
),
(
    (SELECT id FROM users WHERE email = 'alex.owner@example.com'),
    (SELECT id FROM cities WHERE name = 'Ottawa'
        AND province_id = (SELECT id FROM provinces WHERE code = 'ON')),
    'La Pause Vanille',
    'Une adresse gourmande pour découvrir des coupes glacées et des saveurs classiques.',
    '45, avenue de la Vanille',
    NULL
),
(
    (SELECT id FROM users WHERE email = 'alex.owner@example.com'),
    (SELECT id FROM cities WHERE name = 'Winnipeg'
        AND province_id = (SELECT id FROM provinces WHERE code = 'MB')),
    'Les Délices de la Prairie',
    'Des glaces crémeuses et des desserts fruités à partager pendant une promenade.',
    '78, rue des Sorbets',
    NULL
);
 INSERT INTO reviews (user_id, shop_id, rating, comment) VALUES
(
    (SELECT id FROM users WHERE email = 'camille.client@example.com'),
    (SELECT id FROM shops WHERE name = 'Le Cornet du Quartier'
        AND owner_id = (
            SELECT id FROM users WHERE email = 'alex.owner@example.com'
        )),
    5,
    'Le sorbet à la poire est devenu mon préféré. Une belle découverte après notre promenade !'
),
(
    (SELECT id FROM users WHERE email = 'sam.client@example.com'),
    (SELECT id FROM shops WHERE name = 'Le Cornet du Quartier'
        AND owner_id = (
            SELECT id FROM users WHERE email = 'alex.owner@example.com'
        )),
    4,
    'Nous avons partagé une coupe vanille et caramel. Le service était agréable, mais il y avait un peu d’attente.'
);
INSERT INTO favorites (user_id, shop_id) VALUES
(
    (SELECT id FROM users WHERE email = 'camille.client@example.com'),
    (SELECT id FROM shops WHERE name = 'Le Cornet du Quartier'
        AND owner_id = (
            SELECT id FROM users WHERE email = 'alex.owner@example.com'
        ))
);