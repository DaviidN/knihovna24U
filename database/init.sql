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