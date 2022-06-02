-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-05-28 19:01:29.7270
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS personnel_roles_prole_id_seq;

-- Table Definition
CREATE TABLE "public"."personnel_roles" (
    "prole_id" int4 NOT NULL DEFAULT nextval('personnel_roles_prole_id_seq'::regclass),
    "prole_name" varchar(200),
    "prole_type" int2 NOT NULL DEFAULT 0,
    "status" int2 NOT NULL DEFAULT 1,
    "deletedflag" int2 NOT NULL DEFAULT 0,
    "bis_role_key" varchar(100),
    PRIMARY KEY ("prole_id")
);

-- Column Comment
COMMENT ON COLUMN "public"."personnel_roles"."prole_type" IS '1=> idari, 2=>academic, 3=>kurul';
COMMENT ON COLUMN "public"."personnel_roles"."bis_role_key" IS 'bis role template';

-- Table Comment
COMMENT ON TABLE "public"."personnel_roles" IS 'Personel idari, akademik kurul rolleri';

INSERT INTO "public"."personnel_roles" ("prole_id", "prole_name", "prole_type", "status", "deletedflag", "bis_role_key") VALUES
(1, 'Rector', 1, 1, 0, 'bis_university_manager'),
(2, 'Vice Rector', 1, 1, 0, NULL),
(3, 'Dean', 1, 1, 0, NULL),
(4, 'Vice Dean', 1, 1, 0, NULL),
(5, 'Head of Department', 1, 1, 0, 'bis_department_head'),
(6, 'Coordinator', 1, 1, 0, NULL),
(7, 'Director', 1, 1, 0, NULL),
(8, 'Secretary General', 1, 1, 0, NULL),
(9, 'Faculty Secretary', 1, 1, 0, NULL),
(10, 'Department Secretary', 1, 1, 0, 'bis_department_secretary'),
(11, 'Dean of Student', 1, 1, 0, NULL),
(12, 'Registrar', 1, 1, 0, 'bis_student_affairs'),
(13, 'Head of Office', 1, 1, 0, 'head_of_office'),
(14, 'Specialist', 1, 1, 0, NULL),
(15, 'Support Staff', 1, 1, 0, NULL),
(16, 'Prof. Dr.', 2, 1, 0, 'bis_academic_lecturer'),
(17, 'Assoc. Prof. Dr.', 2, 1, 0, 'bis_academic_lecturer'),
(18, 'Assist. Prof. Dr.', 2, 1, 0, 'bis_academic_lecturer'),
(19, 'Lecturer', 2, 1, 0, 'bis_academic_lecturer'),
(20, 'Teaching Assistant', 2, 1, 0, NULL),
(21, 'Research Assistant', 2, 1, 0, NULL),
(22, 'Chair', 3, 1, 0, NULL),
(23, 'Member', 3, 1, 0, NULL),
(24, 'External Expert', 3, 1, 0, NULL),
(25, 'Student Representative', 3, 1, 0, NULL),
(26, 'Rapporteur', 3, 1, 0, NULL),
(27, 'Researcher', 2, 1, 0, NULL),
(28, 'Professor', 2, 1, 0, 'bis_academic_lecturer'),
(29, 'Chancellor', 1, 1, 0, 'bis_university_manager'),
(30, 'Head of Finance Office', 1, 1, 0, 'bis_finance'),
(31, 'Head of Student Selection and Admission Office', 1, 1, 0, 'bis_admission'),
(32, 'Student Selection and Admission Office Personnel', 1, 1, 0, 'bis_admission'),
(33, 'Human Resources Manager', 1, 1, 0, 'bis_human_resources');
