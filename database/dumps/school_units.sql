-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-05-28 19:01:51.7560
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS school_units_unit_id_seq;

-- Table Definition
CREATE TABLE "public"."school_units" (
    "unit_id" int4 NOT NULL DEFAULT nextval('school_units_unit_id_seq'::regclass),
    "unit_name" varchar(200),
    "unit_upid" int4 NOT NULL DEFAULT 0,
    "status" int2 NOT NULL DEFAULT 1,
    "deletedflag" int2 NOT NULL DEFAULT 0,
    "unit_type_id" int2 NOT NULL DEFAULT 0,
    "unit_is_department" int2 NOT NULL DEFAULT 0,
    "department_id" int4 NOT NULL DEFAULT 0,
    PRIMARY KEY ("unit_id")
);

-- Column Comment
COMMENT ON COLUMN "public"."school_units"."unit_type_id" IS '1=> idari 2=>akademik 3=>kurul';

-- Table Comment
COMMENT ON TABLE "public"."school_units" IS 'Birimler';

INSERT INTO "public"."school_units" ("unit_id", "unit_name", "unit_upid", "status", "deletedflag", "unit_type_id", "unit_is_department", "department_id") VALUES
(1, 'IT Office', 0, 1, 0, 1, 0, 0),
(2, 'Student Selection and Admission Office', 0, 1, 0, 1, 0, 0),
(3, 'Career Planning Office', 0, 1, 0, 1, 0, 0),
(4, 'Graduate Coordination Office', 0, 1, 0, 1, 0, 0),
(5, 'International Relations Office', 0, 1, 0, 1, 0, 0),
(6, 'Public Relation and Media Office', 0, 1, 0, 1, 0, 0),
(7, 'Curricula Development Office', 0, 1, 0, 1, 0, 0),
(8, 'Library Management Office', 0, 1, 0, 1, 0, 0),
(9, 'Protocol and Correspondence Office', 0, 1, 0, 1, 0, 0),
(10, 'Registrar''s Office', 0, 1, 0, 1, 0, 0),
(11, 'Administrative Affairs Office', 0, 1, 0, 1, 0, 0),
(12, 'Human Resources and Legal Affair Office', 0, 1, 0, 1, 0, 0),
(13, 'Finance Office', 0, 1, 0, 1, 0, 0),
(14, 'Dean of Students', 0, 1, 0, 1, 0, 0),
(15, 'Department of Communication Sciences', 0, 1, 0, 2, 1, 1),
(16, 'Department of Islamic Sciences', 0, 1, 0, 2, 1, 2),
(17, 'Department of English Language and Literature', 0, 0, 0, 2, 1, 5),
(18, 'Department of Turkish Language and Literature', 0, 1, 0, 2, 1, 6),
(19, 'Department of Law', 0, 1, 0, 2, 1, 3),
(20, 'Department of Education Sciences', 0, 0, 0, 2, 1, 4),
(21, 'Higher Board', 0, 1, 0, 3, 0, 0),
(22, 'Senate', 0, 1, 0, 3, 0, 0),
(23, 'University Administrative Board', 0, 1, 0, 3, 0, 0),
(24, 'Academic Evaluation and Quality Improvement Board', 0, 1, 0, 3, 0, 0),
(25, 'Board of Ethics', 0, 1, 0, 3, 0, 0),
(26, 'Disciplinary Board', 0, 1, 0, 3, 0, 0),
(27, 'Faculty Board', 0, 1, 0, 3, 0, 0),
(28, 'Faculty Administrative Board', 0, 1, 0, 3, 0, 0),
(31, 'Department Board', 0, 1, 0, 3, 0, 0),
(32, 'Faculty of Humanities', 0, 1, 0, 2, 0, 0),
(33, 'Faculty of Philology and Education Sciences', 0, 1, 0, 2, 0, 0),
(34, 'Media and Communication Center ', 0, 1, 0, 2, 0, 0),
(35, 'Research-Development Center "On Albanian Language and Literature"', 0, 1, 0, 2, 0, 0),
(36, 'Research-Development Center "On Foreign Languages"', 0, 1, 0, 2, 0, 0),
(37, 'Research-Development Center "On Islamic Sciences"', 0, 1, 0, 2, 0, 0),
(38, 'Research-Development Center "On Lifelong Learning and Professional Training"', 0, 1, 0, 2, 0, 0),
(39, 'Department of Communication Sciences', 0, 1, 0, 1, 1, 1),
(40, 'Department of Education Sciences', 0, 0, 0, 1, 1, 4),
(41, 'Department of English Language and Literature', 0, 0, 0, 1, 1, 5),
(42, 'Department of Islamic Sciences', 0, 1, 0, 1, 1, 2),
(43, 'Department of Law', 0, 1, 0, 1, 1, 3),
(44, 'Department of Turkish Language and Literature', 0, 1, 0, 1, 1, 6),
(45, 'Faculty of Humanities', 0, 1, 0, 1, 0, 0),
(46, 'Faculty of Philology and Education Sciences', 0, 1, 0, 1, 0, 0),
(47, 'Media and Communication Center ', 0, 1, 0, 1, 0, 0),
(48, 'Research-Development Center "On Albanian Language and Literature"', 0, 1, 0, 1, 0, 0),
(49, 'Research-Development Center "On Foreign Languages"', 0, 1, 0, 1, 0, 0),
(50, 'Research-Development Center "On Islamic Sciences"', 0, 1, 0, 1, 0, 0),
(51, 'Research-Development Center "On Lifelong Learning and Professional Training"', 0, 1, 0, 1, 0, 0),
(52, 'Internal Quality Assurance Committee', 0, 1, 0, 3, 0, 0),
(53, 'Quality Management Committee', 0, 1, 0, 3, 0, 0),
(54, 'Strategic Planning Committee', 0, 1, 0, 3, 0, 0),
(55, 'Shkolla e Lartë "Hëna e Plotë" (Bedër)', 0, 1, 0, 1, 0, 0),
(56, 'Department of Computer Sciences', 0, 1, 0, 1, 1, 7),
(57, 'Department of Computer Sciences', 0, 1, 0, 2, 1, 7),
(58, 'Department of Education and English Language', 0, 1, 0, 2, 1, 8),
(59, 'Department of Education and English Language', 0, 1, 0, 1, 1, 8),
(60, 'Department of Economy and Business', 0, 1, 0, 2, 1, 9),
(61, 'Department of Economy and Business', 0, 1, 0, 1, 1, 9),
(62, 'Qendra për Zhvillim të Qëndrueshëm dhe Inovacion', 0, 1, 0, 2, 0, 0);
