
DROP USER IF EXISTS 'MEDAC'@'localhost';
DROP SCHEMA IF EXISTS gaming_bd;

CREATE USER 'MEDAC'@'localhost' IDENTIFIED BY 'MEDAC';
GRANT ALL PRIVILEGES ON *.* TO 'MEDAC'@'localhost';
FLUSH PRIVILEGES;

CREATE SCHEMA gaming_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE gaming_bd;


CREATE TABLE desarrolladoras (
    nombre_desarrolladora VARCHAR(50) PRIMARY KEY,
    pais VARCHAR(40),
    anno_fundacion NUMERIC(4,0)
) ENGINE=InnoDB;

CREATE TABLE videojuegos (
    id_videojuego INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(80) UNIQUE NOT NULL,
    nombre_desarrolladora VARCHAR(50) NOT NULL,
    genero VARCHAR(20),
    anno_lanzamiento NUMERIC(4,0),
    precio DECIMAL(5,2) COMMENT 'Precio en euros',
    nota DECIMAL(3,1) COMMENT 'Nota de la crítica de 0 a 10',
    pegi TINYINT COMMENT 'Edad recomendada: 3, 7, 12, 16 o 18',
    FOREIGN KEY (nombre_desarrolladora) REFERENCES desarrolladoras(nombre_desarrolladora)
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    admin TINYINT(1) DEFAULT 0
) ENGINE=InnoDB;


INSERT INTO desarrolladoras VALUES ('Nintendo', 'Japón', 1889);
INSERT INTO desarrolladoras VALUES ('FromSoftware', 'Japón', 1986);
INSERT INTO desarrolladoras VALUES ('CD Projekt Red', 'Polonia', 2002);
INSERT INTO desarrolladoras VALUES ('Rockstar Games', 'Estados Unidos', 1998);
INSERT INTO desarrolladoras VALUES ('Valve', 'Estados Unidos', 1996);
INSERT INTO desarrolladoras VALUES ('Santa Monica Studio', 'Estados Unidos', 1999);
INSERT INTO desarrolladoras VALUES ('Naughty Dog', 'Estados Unidos', 1984);
INSERT INTO desarrolladoras VALUES ('Supergiant Games', 'Estados Unidos', 2009);
INSERT INTO desarrolladoras VALUES ('Team Cherry', 'Australia', 2014);
INSERT INTO desarrolladoras VALUES ('Capcom', 'Japón', 1979);
INSERT INTO desarrolladoras VALUES ('Mercury Steam', 'España', 2002);
INSERT INTO desarrolladoras VALUES ('Larian Studios', 'Bélgica', 1996);

INSERT INTO videojuegos (titulo, nombre_desarrolladora, genero, anno_lanzamiento, precio, nota, pegi) VALUES
    ('The Legend of Zelda: Breath of the Wild', 'Nintendo',            'Aventura',    2017, 69.99, 9.7, 12),
    ('Super Mario Odyssey',                     'Nintendo',            'Plataformas', 2017, 59.99, 9.7, 7),
    ('Elden Ring',                              'FromSoftware',        'RPG',         2022, 59.99, 9.6, 16),
    ('Sekiro: Shadows Die Twice',               'FromSoftware',        'Acción',      2019, 59.99, 9.0, 18),
    ('The Witcher 3: Wild Hunt',                'CD Projekt Red',      'RPG',         2015, 29.99, 9.3, 18),
    ('Cyberpunk 2077',                          'CD Projekt Red',      'RPG',         2020, 59.99, 8.6, 18),
    ('Red Dead Redemption 2',                   'Rockstar Games',      'Aventura',    2018, 59.99, 9.7, 18),
    ('Half-Life 2',                             'Valve',               'Shooter',     2004,  9.75, 9.6, 16),
    ('Portal 2',                                'Valve',               'Indie',       2011,  9.75, 9.5, 12),
    ('God of War',                              'Santa Monica Studio', 'Acción',      2018, 39.99, 9.4, 18),
    ('The Last of Us Part II',                  'Naughty Dog',         'Aventura',    2020, 49.99, 9.3, 18),
    ('Hades',                                   'Supergiant Games',    'Indie',       2020, 24.50, 9.3, 12),
    ('Hollow Knight',                           'Team Cherry',         'Plataformas', 2017, 14.99, 9.0, 7),
    ('Resident Evil 4',                         'Capcom',              'Acción',      2023, 39.99, 9.3, 18),
    ('Street Fighter 6',                        'Capcom',              'Lucha',       2023, 49.99, 9.2, 12),
    ('Metroid Dread',                           'Mercury Steam',       'Plataformas', 2021, 59.99, 8.8, 12),
    ('Baldur''s Gate 3',                        'Larian Studios',      'RPG',         2023, 59.99, 9.6, 18);

INSERT INTO usuarios (usuario, contrasena, admin) VALUES
    ('admin',   '$2y$10$xAaghe5KqCdXcc.CKb21suQhh6.3kjcjAEWkrt69a48di38vxC5aS', 1),
    ('jugador', '$2y$10$oZemU7TqMv0PLuqwUbYlJuyK9dRNkbQCckkOU7JpjYG.7odKUOwUK', 0);
