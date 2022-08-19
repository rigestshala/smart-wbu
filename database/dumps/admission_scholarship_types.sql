-- This script only contains the table creation statements and does not fully represent the table in database. It's still missing: indices, triggers. Do not use it as backup.

-- Squences
CREATE SEQUENCE IF NOT EXISTS admission_scholarship_types_id_seq;

INSERT INTO "public"."admission_scholarship_types" ("id", "name", "percentage", "active") VALUES
(1, 'Matura Points', NULL, 'f');
INSERT INTO "public"."admission_scholarship_types" ("id", "name", "percentage", "active") VALUES
(2, 'National and International Olympiad', NULL, 'f');
INSERT INTO "public"."admission_scholarship_types" ("id", "name", "percentage", "active") VALUES
(3, 'TOEFL', NULL, 'f');
INSERT INTO "public"."admission_scholarship_types" ("id", "name", "percentage", "active") VALUES
(4, 'SAT', NULL, 'f'),
(5, 'Decision of Scholarship Comission', NULL, 'f'),
(21, 'Bursë Institucionale - Bursë Institucionale', NULL, 'f'),
(11, 'Mesatare mbi 9.5 (100%) - Bursë Ekselence', 100, 'f'),
(12, 'Mesatare mbi 9.0 (75%) - Bursë Ekselence', 75, 'f'),
(13, 'Mesatare mbi 8.5 (50%) - Bursë Ekselence', 50, 'f'),
(14, 'Mesatare mbi 8.0 (25%) - Bursë Ekselence', 25, 'f'),
(22, '2019-2020 | Mesatare mbi 9.0 (100%) - Bursë Ekselence', 100, 'f'),
(23, '2019-2020 | Mesatare mbi 8.5 (75%) - Bursë Ekselence', 75, 'f'),
(24, '2019-2020 | Mesatare mbi 8.0 (50%) - Bursë Ekselence', 50, 'f'),
(25, '2019-2020 | Mesatare mbi 7.5 (25%) - Bursë Motivimi', 25, 'f'),
(26, '2019-2020 | Mesatare mbi 7.0 (15%) - Bursë Motivimi', 15, 'f'),
(27, '2019-2020 | Mesatare mbi 6.5 (10%) - Bursë Motivimi', 10, 'f'),
(28, '2020-2021 | Mesatare mbi 7.0 (20%) - Bursë Motivimi', 20, 'f'),
(29, '2020-2021 | Mesatare mbi 7.5 (30%) - Bursë Motivimi', 30, 'f'),
(30, '2020-2021 | Mesatare mbi 8.0 (40%) - Bursë Motivimi', 40, 'f'),
(31, '2020-2021 | Mesatare mbi 8.5 (60%) - Bursë Ekselence', 60, 'f'),
(32, '2020-2021 | Mesatare mbi 9.0 (80%) - Bursë Ekselence', 80, 'f'),
(33, '2020-2021 | Mesatare mbi 9.5 (100%) - Bursë Ekselence', 100, 'f'),
(39, 'Mesatare 9.5-10 - Bursë Ekselence', 80, 't'),
(38, 'Mesatare 9.0-9.49 - Bursë Ekselence', 60, 't'),
(37, 'Mesatare 8.5-8.99 - Bursë Ekselence', 40, 't'),
(7, 'Sport - Bursë Talenti', NULL, 't'),
(6, 'Art - Bursë Talenti', NULL, 't'),
(8, 'Lidership - Bursë Talenti', NULL, 't'),
(9, 'Shkencë - Bursë Talenti', NULL, 't'),
(10, 'Olimpiada - Bursë Talenti', NULL, 't'),
(15, 'Status Jetimi - Bursë Sociale', NULL, 't'),
(16, 'Prind Invalid - Bursë Sociale', NULL, 't'),
(17, 'Pa Kujdestari Prindërore - Bursë Sociale', NULL, 't'),
(18, 'Me Pamundësi Ekonomike - Bursë Sociale', NULL, 't'),
(19, 'Fëmijë I Punonjësve Të Rënë Në Detyrë - Bursë Sociale', NULL, 't'),
(20, 'Me Status Invalidi, Paraplegjiku, Tetraplegjiku, etj - Bursë Sociale', NULL, 't'),
(36, 'Mesatare 8.0-8.49 - Bursë Ekselence', 20, 't'),
(34, 'Mesatare mbi 7.0 - Bursë Motivimi', 20, 'f'),
(35, 'Mesatare mbi 7.5 - Bursë Motivimi', 30, 'f'),
(40, 'POSIP', NULL, 't');

