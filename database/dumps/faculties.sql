-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-06-08 22:12:58.7640
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS faculties_id_seq;

-- Table Definition
CREATE TABLE "public"."faculties" (
    "id" int4 NOT NULL DEFAULT nextval('faculties_id_seq'::regclass),
    "name" varchar(200),
    "name_en" varchar(200),
    PRIMARY KEY ("id")
);

-- Table Comment
INSERT INTO "public"."faculties" ("id", "name", "name_en") VALUES
(1, 'Fakulteti i Shkencave Humane dhe Drejtësisë', 'Faculty of Humanities and Law'),
(2, 'Fakulteti i Filologjisë dhe Edukimit', 'Faculty of Philology and Education'),
(3, 'Fakulteti i Teknologjisë dhe Biznesit', 'Faculty of Technology and Business');
