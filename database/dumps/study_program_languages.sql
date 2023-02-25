-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS study_program_languages_id_seq;

-- Table Definition
CREATE TABLE "public"."study_program_languages" (
    "id" int8 NOT NULL DEFAULT nextval('study_program_languages_id_seq'::regclass),
    "study_program_id" int4 NOT NULL,
    "language_id" int4 NOT NULL,
    "start_year" int4 NOT NULL DEFAULT 2011,
    "deleted_at" timestamp(0),
    PRIMARY KEY ("id")
);

INSERT INTO "public"."study_program_languages" ("id", "study_program_id", "language_id", "start_year", "deleted_at") VALUES
(1, 1, 3, 2011, NULL);
INSERT INTO "public"."study_program_languages" ("id", "study_program_id", "language_id", "start_year", "deleted_at") VALUES
(2, 2, 3, 2011, NULL);
INSERT INTO "public"."study_program_languages" ("id", "study_program_id", "language_id", "start_year", "deleted_at") VALUES
(3, 3, 3, 2011, NULL);
INSERT INTO "public"."study_program_languages" ("id", "study_program_id", "language_id", "start_year", "deleted_at") VALUES
(4, 4, 1, 2011, NULL),
(5, 5, 1, 2011, NULL),
(7, 7, 2, 2011, NULL),
(8, 8, 2, 2011, NULL),
(9, 9, 2, 2011, NULL),
(10, 11, 2, 2011, NULL),
(11, 12, 2, 2011, NULL),
(12, 13, 2, 2011, NULL),
(13, 15, 1, 2011, NULL),
(14, 16, 1, 2011, NULL),
(15, 17, 1, 2011, NULL),
(16, 18, 1, 2011, NULL),
(17, 18, 3, 2011, NULL),
(18, 19, 1, 2011, NULL),
(19, 19, 3, 2011, NULL),
(20, 20, 3, 2011, NULL),
(21, 20, 1, 2011, NULL),
(35, 18, 2, 2021, NULL),
(23, 26, 1, 2018, NULL),
(6, 6, 1, 2011, NULL),
(30, 37, 2, 2021, NULL),
(31, 39, 2, 2021, NULL),
(32, 40, 2, 2021, NULL),
(26, 30, 1, 2018, NULL),
(33, 41, 2, 2021, NULL),
(34, 42, 2, 2021, NULL),
(29, 36, 1, 2020, NULL),
(22, 22, 1, 2020, NULL),
(36, 34, 2, 2022, NULL),
(27, 33, 2, 2020, NULL),
(24, 27, 1, 2019, NULL),
(25, 28, 1, 2018, NULL),
(28, 35, 1, 2020, NULL),
(37, 38, 1, 2021, NULL);