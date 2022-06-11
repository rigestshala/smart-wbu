-- -------------------------------------------------------------
-- TablePlus 4.6.4(414)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-05-12 13:40:19.1620
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS student_languages_id_seq;

-- Table Definition
CREATE TABLE "public"."student_languages" (
    "id" int4 NOT NULL DEFAULT nextval('student_languages_id_seq'::regclass),
    "name" varchar(100),
    PRIMARY KEY ("id")
);

INSERT INTO "public"."student_languages" ("id", "name") VALUES
(1, 'Albanian'),
(2, 'English'),
(3, 'Turkish'),
(4, 'Arabic'),
(5, 'Bulgarian'),
(6, 'Chinese'),
(7, 'Croatian'),
(8, 'Czech'),
(9, 'Danish'),
(10, 'Dutch'),
(11, 'Estonian'),
(12, 'Finnish'),
(13, 'French'),
(14, 'German'),
(15, 'Greek'),
(16, 'Hungarian'),
(17, 'Indonesian'),
(18, 'Italian'),
(19, 'Japanese'),
(20, 'Korean'),
(21, 'Lithuanian'),
(22, 'Norwegian'),
(23, 'Persian'),
(24, 'Polish'),
(25, 'Portuguese'),
(26, 'Romanian'),
(27, 'Russian'),
(28, 'Slovak'),
(29, 'Slovene'),
(30, 'Spanish'),
(31, 'Swedish'),
(32, 'Thai'),
(33, 'Ukrainian'),
(34, 'Vietnamese'),
(35, 'Azerbaijani'),
(36, 'Turkmen'),
(37, 'Bosnian'),
(38, 'Mongolian');
