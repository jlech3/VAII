-- Materiály k choreografiám (noty, nahrávky, videá, dokumenty).
-- Vzťah 1:N – jedna choreografia má viac materiálov, materiál patrí jednej choreografii.

SET NAMES utf8mb4;

CREATE TABLE materials
(
    id              INT AUTO_INCREMENT PRIMARY KEY,
    choreography_id INT                                       NOT NULL, -- cudzí kľúč na choreografiu
    title           VARCHAR(150)                              NOT NULL,
    section         ENUM ('music', 'dance')                   NOT NULL, -- kategória Hudba / Tanec
    type            ENUM ('sheet', 'audio', 'video', 'document') NOT NULL,
    description     TEXT,

    -- pri zmazaní choreografie sa zmažú aj jej materiály
    CONSTRAINT fk_materials_choreography
        FOREIGN KEY (choreography_id) REFERENCES choreographies (id)
            ON DELETE CASCADE
);

-- Ukážkové materiály k ukážkovým choreografiám (id 1–3)
INSERT INTO materials (choreography_id, title, section, type, description)
VALUES (1, 'Noty – 1. husle', 'music', 'sheet', 'A4, 2 strany'),
       (1, 'Nahrávka – celé číslo', 'music', 'audio', NULL),
       (1, 'Video – celá choreografia', 'dance', 'video', 'Vystúpenie 2025'),
       (2, 'Noty – 1. a 2. husle', 'music', 'sheet', NULL),
       (3, 'Popis krokov', 'dance', 'document', 'A4, 3 strany');