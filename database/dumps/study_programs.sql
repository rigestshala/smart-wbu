-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-06-08 22:38:08.2580
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS study_programs_program_rel_id_seq;

-- Table Definition
CREATE TABLE "public"."study_programs" (
    "id" int4 NOT NULL DEFAULT nextval('study_programs_program_rel_id_seq'::regclass),
    "department_id" int4 NOT NULL DEFAULT 0,
    "semester_id" int2 NOT NULL DEFAULT 2,
    "start_date" timestamp NOT NULL DEFAULT now(),
    "end_date" timestamp NOT NULL DEFAULT '2099-12-31 00:00:00'::timestamp without time zone,
    "deleted_at" timestamp,
    "name" varchar(200),
    "name_en" varchar(200),
    "program_type" varchar(20) NOT NULL DEFAULT 'bachelor',
    "master_type" varchar(20),
    "program_no" varchar(10),
    "diploma_desc_file" varchar(40),
    "ects_total" int2 DEFAULT 0,
    "qualification_level" int2,
    PRIMARY KEY ("id")
);

-- Column Comment
COMMENT ON COLUMN "public"."study_programs"."ects_total" IS 'total number of ECTS for the program';
COMMENT ON COLUMN "public"."study_programs"."qualification_level" IS 'qualification level according to AQF';

INSERT INTO "public"."study_programs" ("id", "department_id", "start_date", "end_date", "deleted_at", "name", "name_en", "program_type", "master_type", "program_no", "diploma_desc_file", "ects_total", "qualification_level") VALUES
(1, 6, '2011-10-01 00:00:00', '2018-03-10 00:00:00', NULL, 'Bachelor në Gjuhë dhe Letërsi Turke', 'Bachelor in Turkish Language and Literature', 'bachelor', NULL, '001278', 'bachelor_tde.pdf', 180, 6),
(2, 6, '2011-10-01 00:00:00', '2018-03-10 00:00:00', NULL, 'Master Profesional në Mësuesi, Gjuhë Turke për Arsimin e Mesëm', 'Master of Profesional Studies in Teaching: Turkish Language for High Schools', 'master', 'professional', '001282', 'master_pro_tde.pdf', 90, 7),
(3, 6, '2011-10-01 00:00:00', '2018-03-10 00:00:00', NULL, 'Master i Shkencave në Gjuhë dhe Letërsi Turke', 'Master of Science in Turkish Language and Literature', 'master', 'science', '001289', 'master_sci_tde.pdf', 120, 7),
(4, 3, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Bachelor në Drejtësi', 'Bachelor in Law', 'bachelor', NULL, '001279', 'bachelor_law.pdf', 180, 6),
(5, 3, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Drejtësi/Profili e Drejtë Penale', 'Master of Science in Law with a concentration in Criminal Law', 'master', 'science', '001283', 'master_sci_law_criminal.pdf', 120, 7),
(6, 3, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, ' Master i Shkencave në Drejtësi/Profili e Drejtë Ndërkombëtare', 'Master of Science in Law with a concentration in International Law', 'master', 'science', '001284', 'master_sci_law_international.pdf', 120, 7),
(7, 8, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Bachelor në Gjuhë dhe Letërsi Angleze', 'Bachelor in English Language and Literature', 'bachelor', NULL, '001277', 'bachelor_ell.pdf', 180, 6),
(8, 8, '2011-10-01 00:00:00', '2020-12-31 00:00:00', NULL, 'Master Profesional në Mësuesi, Gjuhë Angleze për Arsimin e Mesëm', 'Master of Profesional Studies in Teaching: English Language for High Schools', 'master', 'professional', '001703', 'master_pro_ell.pdf', 90, 7),
(9, 8, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Gjuhë dhe Letërsi Angleze', 'Master of Science in English Language and Literature', 'master', 'science', '001290', 'master_sci_ell.pdf', 120, 7),
(11, 8, '2011-10-01 00:00:00', '2019-07-15 00:00:00', NULL, 'Bachelor në Psikologji Këshillimi dhe Pedagogji', 'Bachelor in Counseling Psychology and Pedagogy', 'bachelor', NULL, '001281', 'bachelor_phed_psy.pdf', 180, 6),
(12, 8, '2011-10-01 00:00:00', '2019-07-15 00:00:00', NULL, 'Bachelor në Arsimin Parashkollor dhe Fillor', 'Bachelor in Preschool and Primary Education', 'bachelor', NULL, '001280', 'bachelor_phed_preschool.pdf', 180, 6),
(13, 8, '2011-10-01 00:00:00', '2019-08-12 00:00:00', NULL, 'Master i Shkencave në Psikologji Këshillimi dhe Pedagogji', 'Master of Sciences in Counseling Psychology and Pedagogy', 'master', 'science', '001291', 'master_sci_phed_pedagogy.pdf', 120, 7),
(15, 1, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Bachelor në Shkenca Komunikimi', 'Bachelor in Communication Sciences', 'bachelor', NULL, '001275', 'bachelor_com.pdf', 180, 6),
(16, 1, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, ' Master i Shkencave në Shkenca Komunikimi/Profili Gazetari', 'Master of Science in Communication  with a concentration in Journalism', 'master', 'science', '001286', 'master_sci_com_journal.pdf', 120, 7),
(17, 1, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Shkenca Komunikimi/Profili Marrëdhënie me Publikun', 'Master of Science in Communication with a concentration in Public Relations', 'master', 'science', '001285', 'master_sci_com_pr.pdf', 120, 7),
(18, 2, '2011-10-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Bachelor në Shkenca Islame', 'Bachelor in Islamic Sciences', 'bachelor', NULL, '001276', 'bachelor_isc.pdf', 180, 6),
(19, 2, '2011-10-01 00:00:00', '2021-12-31 00:00:00', NULL, 'Master i Shkencave në Shkenca Themelore Islame', 'Master of Science in Basic Islamic Sciences', 'master', 'science', '001288', 'master_sci_isc_basic.pdf', 120, 7),
(20, 2, '2011-10-01 00:00:00', '2021-12-31 00:00:00', NULL, 'Master i Shkencave në Shkenca Moderne Islame', 'Master of Science in Modern Islamic Sciences', 'master', 'science', '001287', 'master_sci_isc_modern.pdf', 120, 7),
(22, 3, '2020-09-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Programi i Integruar i Studimit të Ciklit të Dytë "Master i Shkencave në Drejtësi"', 'Integrated Program of Second Cycle Studies “Master of Science in Law”', 'bachelor', NULL, NULL, NULL, 300, 7),
(23, 4, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NOW(), 'Bachelor në Arsim Fillor', 'Bachelor in Primary Education', 'bachelor', NULL, NULL, NULL, 180, NULL),
(24, 4, '2018-03-10 00:00:00', '2019-07-15 00:00:00', NULL, 'Bachelor në Mësuesi në Arsim Parashkollor', 'Bachelor in Preschool Teacher Education', 'bachelor', NULL, NULL, NULL, 180, NULL),
(25, 1, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NOW(), 'Bachelor në Gazetari dhe Komunikim', 'Bachelor in Journalism and Communication', 'bachelor', NULL, NULL, NULL, 180, NULL),
(26, 1, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NULL, 'Bachelor në Marrëdhënie Publike dhe Komunikim Marketingu', 'Bachelor in Public Relations and Marketing Communications', 'bachelor', NULL, NULL, NULL, 180, 6),
(27, 7, '2019-03-10 00:00:00', '2099-07-15 00:00:00', NULL, 'Bachelor në Shkenca Kompjuterike', 'Bachelor in Computer Sciences', 'bachelor', NULL, NULL, NULL, 180, 6),
(28, 7, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NULL, 'Bachelor në Teknologji Informacioni dhe Komunikimi', 'Bachelor in Information Technology and Communication', 'bachelor', NULL, NULL, NULL, 180, 6),
(29, 4, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NOW(), 'Master Profesional në Mësuesi Arsim Fillor', 'Professional Master in Primary Teacher Education', 'master', 'professional', NULL, NULL, 90, NULL),
(30, 1, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NULL, 'Master Profesional në Komunikim Marketingu', 'Professional Master in Marketing Communication', 'master', 'professional', NULL, NULL, 60, 7),
(31, 2, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Shkenca Islame', 'Master of Science in Islamic Sciences', 'master', 'science', NULL, NULL, 120, 7),
(32, 7, '2018-03-10 00:00:00', '2099-12-31 00:00:00', NOW(), 'Master Profesional në Teknologji Informacioni në Edukim', 'Professional Master in Information Technology in Education', 'master', 'professional', NULL, NULL, 90, NULL),
(33, 9, '2020-02-06 00:00:00', '2099-07-15 00:00:00', NULL, 'Bachelor në Informatikë Ekonomike', 'Bachelor në Informatikë Ekonomike', 'bachelor', NULL, NULL, NULL, 180, 6),
(34, 7, '2020-02-06 00:00:00', '2099-07-15 00:00:00', NULL, 'Bachelor në Financë - Kontabilitet', 'Bachelor në Financë - Kontabilitet', 'bachelor', NULL, NULL, NULL, 180, 6),
(35, 7, '2020-02-06 00:00:00', '2099-07-15 00:00:00', NULL, 'Program 2-Vjeçar Programim në Web', 'Professional Program in Web Development', 'bachelor', NULL, NULL, NULL, 120, 5),
(36, 1, '2020-02-06 00:00:00', '2099-07-15 00:00:00', NULL, 'Program 2-Vjeçar në Multimedia dhe Dizajn Grafik', 'Professional Program in Multimedia and Graphic Design', 'bachelor', NULL, NULL, NULL, 120, 5),
(37, 2, '2021-10-17 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Studime Religjioze / Profili Dialogu Ndërfetar', 'Master of Science in Religious Studies / Profile Interfaith Dialogue', 'master', 'science', NULL, NULL, 120, 7),
(38, 7, '2021-09-01 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Shkenca Kompjuterike', 'Master of Science in Computer Sciences', 'master', 'science', 'NULL', 'master_sci_cmp_sci.pdf', 120, 7),
(39, 2, '2021-10-17 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Studime Religjioze / Profili Edukim Fetar', 'Master of Science in Religious Studies / Profile Religious Education', 'master', 'science', NULL, NULL, 120, 7),
(40, 2, '2021-10-17 00:00:00', '2099-12-31 00:00:00', NULL, 'Master i Shkencave në Studime Religjioze / Profili Lidershipi Fetar', 'Master of Science in Religious Studies / Profile Religious Leadership', 'master', 'science', NULL, NULL, 120, 7),
(41, 8, '2021-10-18 00:00:00', '2099-12-31 00:00:00', NULL, 'Master Profesional në Mësuesi, Gjuhë Angleze / Profili Mësues për Arsimin e Mesëm të Lartë', 'Professional Master in English Language Teaching / Profile Teacher for Upper Secondary Education', 'master', 'professional', '', '', 120, 7),
(42, 8, '2021-10-18 00:00:00', '2099-12-31 00:00:00', NULL, 'Master Profesional në Mësuesi, Gjuhë Angleze / Profili Mësues për Arsimin e Mesëm të Ulët', 'Professional Master in English Language Teaching / Profile Teacher for Lower Secondary Education', 'master', 'professional', '', '', 120, 7),
(43, 7, '2020-02-06 00:00:00', '2099-07-15 00:00:00', NULL, 'Bachelor në Administrim Biznesi', 'Bachelor in Business Administration', 'bachelor', NULL, NULL, NULL, 180, 6);
