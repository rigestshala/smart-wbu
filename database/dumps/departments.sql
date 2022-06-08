-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-06-08 22:16:10.0420
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS departments_id_seq;

-- Table Definition
CREATE TABLE "public"."departments" (
    "id" int4 NOT NULL DEFAULT nextval('departments_id_seq'::regclass),
    "name" varchar(200),
    "name_en" varchar(200),
    "code" varchar(10),
    "faculty_id" int4 NOT NULL DEFAULT 0,
    PRIMARY KEY ("id")
);

INSERT INTO "public"."departments" ("id", "name", "name_en", "code", "faculty_id") VALUES
(1, 'Departamenti i Shkencave të Komunikimit', 'Department of Communication Sciences', 'com', 1),
(2, 'Departamenti i Shkencave Islame', 'Department of Islamic Sciences', 'isc', 1),
(3, 'Departamenti i Drejtësisë', 'Department of Law', 'law', 1),
(4, 'Departamenti i Shkencave të Edukimit', 'Department of Education Sciences', 'phed', 2),
(5, 'Departamenti i Gjuhës dhe Letërsisë Angleze', 'Department of English Language and Literature', 'ell', 2),
(6, 'Departamenti i Gjuhës dhe Letërsisë Turke', 'Department of Turkish Language and Literature', 'tde', 2),
(7, 'Departamenti i Shkencave Kompjuterike', 'Department of Computer Sciences ', 'cmp', 3),
(8, 'Departamenti i Edukimit dhe Gjuhës Angleze', 'Department of Education and English Language', 'eel', 1),
(9, 'Departamenti i Ekonomisë dhe Biznesit', 'Department of Economy and Business', 'ebz', 3);
