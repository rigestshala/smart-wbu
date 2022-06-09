-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-06-08 00:26:14.6200
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS student_document_types_doc_type_id_seq;

-- Table Definition
CREATE TABLE "public"."student_document_types" (
    "doc_type_id" int4 NOT NULL DEFAULT nextval('student_document_types_doc_type_id_seq'::regclass),
    "doc_name" varchar(100),
    "is_required" int2 NOT NULL DEFAULT 1,
    "program_type_id" int2 NOT NULL DEFAULT 0,
    "valid_from" timestamp NOT NULL DEFAULT '2011-01-01 00:00:00'::timestamp without time zone,
    "valid_to" timestamp NOT NULL DEFAULT '2099-12-31 23:59:59'::timestamp without time zone,
    "check_valid_date" int2 NOT NULL DEFAULT 0,
    "status" int2 NOT NULL DEFAULT 1,
    "deletedflag" int2 NOT NULL DEFAULT 0,
    "match_code" varchar(30),
    PRIMARY KEY ("doc_type_id")
);

-- Column Comment
COMMENT ON COLUMN "public"."student_document_types"."is_required" IS '1=>required for all, 2=>for special cases';
COMMENT ON COLUMN "public"."student_document_types"."match_code" IS 'eski verilerle karsilastirma';

-- Table Comment
COMMENT ON TABLE "public"."student_document_types" IS 'kayit dokuman tipleri';

INSERT INTO "public"."student_document_types" ("doc_type_id", "doc_name", "is_required", "program_type_id", "valid_from", "valid_to", "check_valid_date", "status", "deletedflag", "match_code") VALUES
(1, 'Registration Form', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'application_form'),
(2, 'Decision of Acceptance', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'acceptance_decision'),
(3, 'Contract', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'contract'),
(4, 'Original Diploma', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'original_diploma'),
(5, 'Original Transcript', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'original_transcript'),
(6, 'Health Certificate', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'health_certificate'),
(7, 'Photos', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'photos'),
(8, 'Residence Permit', 2, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 1, 1, 0, 'residence_permit'),
(9, 'Identification Document', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'identification_document'),
(10, 'Performance Document', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(11, 'Declaration Document', 1, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(12, 'Language Certificate', 2, 1, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(13, 'Notarized Diploma', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'notarized_diploma'),
(14, 'CV', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'cv'),
(15, 'Registration Form', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'application_form'),
(16, 'Decision of Acceptance', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'acceptance_decision'),
(17, 'Contract', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'contract'),
(18, 'Original Transcript', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'original_transcript'),
(19, 'Photos', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'photos'),
(20, 'Residence Permit', 2, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 1, 1, 0, 'residence_permit'),
(21, 'Identification Document', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, 'identification_document'),
(22, 'University Diploma Equivalence', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(23, 'High School Diploma', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(24, 'High School Transcript', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(25, 'High School Diploma Equivalence', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(26, 'Performance Document', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(27, 'Declaration Document', 1, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL),
(28, 'Language Certificate', 2, 2, '2011-01-01 00:00:00', '2099-12-31 23:59:59', 0, 1, 0, NULL);
