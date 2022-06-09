-- -------------------------------------------------------------
-- TablePlus 4.6.8(424)
--
-- https://tableplus.com/
--
-- Database: uys
-- Generation Time: 2022-06-08 00:26:25.4820
-- -------------------------------------------------------------


-- This script only contains the table creation statements and does not fully represent the table in the database. It's still missing: indices, triggers. Do not use it as a backup.

-- Sequence and defined type
CREATE SEQUENCE IF NOT EXISTS personel_document_types_document_id_seq;

-- Table Definition
CREATE TABLE "public"."personnel_document_types" (
    "document_id" int4 NOT NULL DEFAULT nextval('personel_document_types_document_id_seq'::regclass),
    "document_name" varchar(300),
    "status" int2 NOT NULL DEFAULT 1,
    "deletedflag" int2 NOT NULL DEFAULT 0,
    PRIMARY KEY ("document_id")
);

-- Table Comment
COMMENT ON TABLE "public"."personnel_document_types" IS 'personel dokumanlari';

INSERT INTO "public"."personnel_document_types" ("document_id", "document_name", "status", "deletedflag") VALUES
(1, 'Contract', 1, 0),
(2, 'Medical Booklet', 1, 0),
(3, 'Employment Booklet', 1, 0),
(4, 'Residence Permit', 1, 0),
(5, 'Bank Account No', 1, 0),
(6, 'Notarized Transcript & Diploma - BA', 1, 0),
(7, 'Notarized Transcript & Diploma - MA', 1, 0),
(8, 'Notarized Transcript & Diploma - PhD', 1, 0),
(9, 'Notarized Transcript & Diploma - Associated professor', 1, 0),
(10, 'Notarized Transcript & Diploma - Professor', 1, 0),
(11, 'Health Certificate', 1, 0),
(12, 'Legal Health Report', 1, 0),
(13, 'Photo', 1, 0),
(14, 'CV', 1, 0),
(15, 'ID Card Photocopy', 1, 0),
(16, 'Personel Form', 1, 0);
