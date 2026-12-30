CREATE DATABASE IF NOT EXISTS ecopulse CHARACTER SET utf8mb4;
USE ecopulse;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    types VARCHAR(100) NOT NULL,
    care_level VARCHAR(20) NOT NULL,
    sunlight VARCHAR(30) NOT NULL,
    watering VARCHAR(20) NOT NULL,
    image VARCHAR(100) NOT NULL
);

INSERT IGNORE INTO plants (name, types, care_level, sunlight, watering, image) VALUES
('Echeveria',     'succulent',        'easy',     'Direct Sunlight', 'low',    'Echeveria.png'),
('Golden Pothos', 'indoor',           'easy',     'Indirect Light',  'medium', 'Golden-Pothos.png'),
('Peace Lily',    'indoor,flowering', 'moderate', 'Low Light',       'medium', 'Peace-Lily.png'),
('Snake Plant',   'indoor',           'easy',     'Indirect Light',  'low',    'Snake-Plant.png'),
('Monstera',      'indoor',           'moderate', 'Indirect Light',  'medium', 'monstera.png'),
('Aloe Vera', 'succulent', 'easy', 'Direct Sunlight', 'low', 'Aloe-Vera.png');

ALTER TABLE plants
    ADD COLUMN IF NOT EXISTS scientific_name VARCHAR(100) NOT NULL DEFAULT '',
    ADD COLUMN IF NOT EXISTS description TEXT,
    ADD COLUMN IF NOT EXISTS temperature VARCHAR(30) NOT NULL DEFAULT '';

UPDATE plants SET scientific_name='Echeveria spp.', temperature='15 - 27°C',
    description='A small succulent with rosette-shaped leaves that needs bright light and little water.'
    WHERE name='Echeveria';
UPDATE plants SET scientific_name='Epipremnum aureum', temperature='18 - 29°C',
    description='A trailing indoor plant with heart-shaped leaves that is very easy to grow.'
    WHERE name='Golden Pothos';
UPDATE plants SET scientific_name='Spathiphyllum wallisii', temperature='18 - 27°C',
    description='An indoor plant with glossy leaves and white blooms that grows well in low light.'
    WHERE name='Peace Lily';
UPDATE plants SET scientific_name='Dracaena trifasciata', temperature='15 - 30°C',
    description='A hardy indoor plant with upright leaves that is a great choice for beginners.'
    WHERE name='Snake Plant';
UPDATE plants SET scientific_name='Monstera deliciosa', temperature='18 - 30°C',
    description='A tropical plant known for its large split leaves.'
    WHERE name='Monstera';