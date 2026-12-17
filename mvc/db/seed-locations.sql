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