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
CREATE SEQUENCE IF NOT EXISTS student_langs_slang_id_seq;

-- Table Definition
CREATE TABLE "public"."student_langs" (
    "slang_id" int4 NOT NULL DEFAULT nextval('student_langs_slang_id_seq'::regclass),
    "slang_name" varchar(100),
    "status" int2 NOT NULL DEFAULT 1,
    "deletedflag" int2 NOT NULL DEFAULT 0,
    PRIMARY KEY ("slang_id")
);

INSERT INTO "public"."student_langs" ("slang_id", "slang_name", "status", "deletedflag") VALUES
(1, 'Albanian', 1, 0),
(2, 'English', 1, 0),
(3, 'Turkish', 1, 0),
(4, 'Arabic', 1, 0),
(5, 'Bulgarian', 1, 0),
(6, 'Chinese', 1, 0),
(7, 'Croatian', 1, 0),
(8, 'Czech', 1, 0),
(9, 'Danish', 1, 0),
(10, 'Dutch', 1, 0),
(11, 'Estonian', 1, 0),
(12, 'Finnish', 1, 0),
(13, 'French', 1, 0),
(14, 'German', 1, 0),
(15, 'Greek', 1, 0),
(16, 'Hungarian', 1, 0),
(17, 'Indonesian', 1, 0),
(18, 'Italian', 1, 0),
(19, 'Japanese', 1, 0),
(20, 'Korean', 1, 0),
(21, 'Lithuanian', 1, 0),
(22, 'Norwegian', 1, 0),
(23, 'Persian', 1, 0),
(24, 'Polish', 1, 0),
(25, 'Portuguese', 1, 0),
(26, 'Romanian', 1, 0),
(27, 'Russian', 1, 0),
(28, 'Slovak', 1, 0),
(29, 'Slovene', 1, 0),
(30, 'Spanish', 1, 0),
(31, 'Swedish', 1, 0),
(32, 'Thai', 1, 0),
(33, 'Ukrainian', 1, 0),
(34, 'Vietnamese', 1, 0),
(35, 'Azerbaijani', 1, 0),
(36, 'Turkmen', 1, 0),
(37, 'Bosnian', 1, 0),
(38, 'Mongolian', 1, 0);
