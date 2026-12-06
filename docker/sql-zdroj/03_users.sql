-- Používatelia aplikácie (členovia súboru a vedúci).
-- Heslá sú uložené iba ako hash z password_hash(), nikdy nie v čitateľnej podobe.
SET NAMES utf8mb4;

CREATE TABLE users
(
    id            INT AUTO_INCREMENT PRIMARY KEY,
    first_name    VARCHAR(50)                                         NOT NULL,
    last_name     VARCHAR(50)                                         NOT NULL,
    email         VARCHAR(100)                                        NOT NULL UNIQUE, -- slúži ako prihlasovacie meno
    password_hash VARCHAR(255)                                        NOT NULL,
    role          ENUM ('member', 'leader', 'admin')                  NOT NULL DEFAULT 'member',
    section       ENUM ('music', 'dance'),                                             -- pri hlavnom vedúcom prázdne
    status        ENUM ('pending', 'active', 'rejected', 'inactive') NOT NULL DEFAULT 'pending',
    note          VARCHAR(255),                                                        -- napr. nástroj
    created_at    TIMESTAMP                                           NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Testovacie účty pre každú rolu (heslá sú v README.md)
INSERT INTO users (first_name, last_name, email, password_hash, role, section, status)
VALUES ('Hlavný', 'Vedúci', 'admin@drienovec.test',
        '$2y$12$/fhBeJhUi82DHzvlW9AgLeoICmGmG0ZXSKLyKOMVTVhbejPOxoDo2', 'admin', NULL, 'active'),
       ('Vedúci', 'Hudby', 'veduci@drienovec.test',
        '$2y$12$kMSVDwXJqArfgi43ewn27.6h/L8PRC.nUV5iggk.CtUf1CjAwevTK', 'leader', 'music', 'active'),
       ('Člen', 'Tanca', 'clen@drienovec.test',
        '$2y$12$uCyKWOot79Hl.iecJtT9cuGRaiL5wPT/WsyQFtA6l0t4nGt3HRhm.', 'member', 'dance', 'active'),
       ('Čakateľ', 'Nový', 'cakatel@drienovec.test',
        '$2y$12$C83M8CbPN2ZpPIG.5NJMV.hYvNBp9h01oQyTcXI.kb7y0uNb4VsTa', 'member', 'music', 'pending');