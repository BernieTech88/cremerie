SET NAMES utf8mb4;

-- Ajouter les provinces manquantes.
INSERT INTO provinces (name, code)
SELECT nouvelles.name, nouvelles.code
FROM (
    SELECT 'Alberta' AS name, 'AB' AS code
    UNION ALL SELECT 'Colombie-Britannique', 'BC'
    UNION ALL SELECT 'Manitoba', 'MB'
    UNION ALL SELECT 'Nouveau-Brunswick', 'NB'
    UNION ALL SELECT 'Terre-Neuve-et-Labrador', 'NL'
    UNION ALL SELECT 'Nouvelle-Écosse', 'NS'
    UNION ALL SELECT 'Ontario', 'ON'
    UNION ALL SELECT 'Île-du-Prince-Édouard', 'PE'
    UNION ALL SELECT 'Québec', 'QC'
    UNION ALL SELECT 'Saskatchewan', 'SK'
) AS nouvelles
WHERE NOT EXISTS (
    SELECT 1
    FROM provinces p
    WHERE p.code = nouvelles.code
);

-- Ajouter les villes manquantes du Québec.
INSERT INTO cities (province_id, name)
SELECT p.id, nouvelles.name
FROM provinces p
CROSS JOIN (
    SELECT 'Montréal' AS name
    UNION ALL SELECT 'Québec'
    UNION ALL SELECT 'Laval'
    UNION ALL SELECT 'Gatineau'
    UNION ALL SELECT 'Longueuil'
    UNION ALL SELECT 'Sherbrooke'
) AS nouvelles
WHERE p.code = 'QC'
AND NOT EXISTS (
    SELECT 1
    FROM cities c
    WHERE c.province_id = p.id
      AND c.name = nouvelles.name
);

-- Villes proposées par Bernard ; liaison par code, sans IDs fixes.
INSERT INTO cities (province_id, name)
SELECT p.id, nouvelles.name
FROM provinces p
JOIN (
    SELECT 'AB' AS code, 'Calgary' AS name
    UNION ALL SELECT 'AB' AS code, 'Edmonton' AS name
    UNION ALL SELECT 'AB' AS code, 'Red Deer' AS name
    UNION ALL SELECT 'BC' AS code, 'Vancouver' AS name
    UNION ALL SELECT 'BC' AS code, 'Victoria' AS name
    UNION ALL SELECT 'BC' AS code, 'Burnaby' AS name
    UNION ALL SELECT 'MB' AS code, 'Winnipeg' AS name
    UNION ALL SELECT 'MB' AS code, 'Brandon' AS name
    UNION ALL SELECT 'NB' AS code, 'Moncton' AS name
    UNION ALL SELECT 'NB' AS code, 'Saint-Jean' AS name
    UNION ALL SELECT 'NB' AS code, 'Fredericton' AS name
    UNION ALL SELECT 'NL' AS code, 'St. John''s' AS name
    UNION ALL SELECT 'NL' AS code, 'Corner Brook' AS name
    UNION ALL SELECT 'NS' AS code, 'Halifax' AS name
    UNION ALL SELECT 'NS' AS code, 'Sydney' AS name
    UNION ALL SELECT 'ON' AS code, 'Toronto' AS name
    UNION ALL SELECT 'ON' AS code, 'Ottawa' AS name
    UNION ALL SELECT 'ON' AS code, 'Mississauga' AS name
    UNION ALL SELECT 'ON' AS code, 'Hamilton' AS name
    UNION ALL SELECT 'PE' AS code, 'Charlottetown' AS name
    UNION ALL SELECT 'PE' AS code, 'Summerside' AS name
    UNION ALL SELECT 'SK' AS code, 'Regina' AS name
    UNION ALL SELECT 'SK' AS code, 'Saskatoon' AS name
) AS nouvelles ON nouvelles.code = p.code
WHERE NOT EXISTS (
    SELECT 1 FROM cities c
    WHERE c.province_id = p.id AND c.name = nouvelles.name
);
