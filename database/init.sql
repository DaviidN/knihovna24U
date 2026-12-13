SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

CREATE TABLE IF NOT EXISTS books (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(255)     NOT NULL,
    author       VARCHAR(255)     NOT NULL,
    year         SMALLINT         NOT NULL,
    annotation   TEXT             NULL,
    rating       TINYINT UNSIGNED NULL,
    created_at   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_books_rating CHECK (rating IS NULL OR rating BETWEEN 1 AND 5),
    UNIQUE KEY uq_books_title_author_year (title, author, year),
    KEY idx_books_author (author)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci;

INSERT INTO users (username, password_hash) VALUES
('admin', '$2y$10$3fgIbBIU9Rqg677eoR2rpO.rqw6R1eJwDYsAwFYKfh1uN4kSYURvG');

INSERT INTO books (title, author, year, annotation, rating) VALUES
('Krakatit', 'Karel Čapek', 1924,
 'Román o inženýru Prokopovi, který vynalezne mimořádně silnou výbušninu, a o odpovědnosti vědce za jeho objev.', 4),
('Saturnin', 'Zdeněk Jirotka', 1942,
 'Humoristický román o svérázném sluhovi, který vnáší do poklidného života svého pána nečekaná dobrodružství.', 5),
('Spalovač mrtvol', 'Ladislav Fuks', 1967,
 'Psychologický román o zaměstnanci krematoria, jehož osobnost se v době nacistické okupace postupně rozkládá.', 5),
('Hobit', 'J. R. R. Tolkien', 1937,
 'Bilbo Pytlík se nečekaně vydává s trpaslíky a čarodějem Gandalfem na výpravu za pokladem draka Šmaka.', 4),
('1984', 'George Orwell', 1949,
 'Antiutopie o totalitním státě, který sleduje každý krok svých občanů a přepisuje dějiny.', 5);
