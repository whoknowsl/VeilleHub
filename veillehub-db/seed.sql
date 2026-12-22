-- seed.sql : test data for VeilleHub
USE veillehub;

-- Needed so the 3 ungraded presentations can have an empty grade.
-- (In your schema, grade is NOT NULL, which would reject NULL.)
ALTER TABLE presentations MODIFY grade DECIMAL(10,2) NULL;

-- 3 trainers
INSERT INTO trainers (full_name, email) VALUES
('Hamza Idrissi',  'hamza.idrissi@veillehub.ma'),
('Salma Bennani',  'salma.bennani@veillehub.ma'),
('Karim Alaoui',   'karim.alaoui@veillehub.ma');

-- 10 subjects (ids 9 and 10 are never presented)
INSERT INTO subjects (title, category, difficulty, description, created_at, trainer_id) VALUES
('Agile et Scrum',                         'soft skills', 1, 'Les rôles, les cérémonies et les sprints de Scrum.',          '2026-10-05 09:00:00', 1),
('Les jointures SQL',                      'database',    2, 'INNER JOIN, LEFT JOIN et jointure avec GROUP BY.',            '2026-10-06 09:00:00', 1),
('Validation de formulaires avec Parsley.js', 'front-end', 2, 'Valider un formulaire côté navigateur.',                      '2026-10-07 09:00:00', 2),
('Promises et async/await',                'front-end',   3, 'Gérer l’asynchrone en JavaScript.',                            '2026-10-08 09:00:00', 2),
('Git et GitHub',                          'tools',       1, 'Commits, branches et dépôt distant.',                          '2026-10-12 09:00:00', 3),
('Introduction à PHP',                     'back-end',    1, 'Variables, tableaux, fonctions et formulaires en PHP.',        '2026-10-13 09:00:00', 3),
('PDO et requêtes préparées',              'back-end',    2, 'Se connecter à MySQL et éviter les injections SQL.',           '2026-10-14 09:00:00', 1),
('Docker pour débutants',                  'tools',       2, 'Images, conteneurs et commandes de base.',                     '2026-10-15 09:00:00', 3),
('Bien gérer son temps',                   'soft skills', 1, NULL,                                                           '2026-10-19 09:00:00', 2),
('Modélisation de données (ERD)',          'database',    3, 'Dessiner un MCD et le traduire en tables.',                    '2026-10-20 09:00:00', 1);

-- 12 learners (id 12 has no presentation)
INSERT INTO learners (full_name, email, class_name) VALUES
('Amine Tazi',       'amine.tazi@mail.com',       'A1'),
('Sara El Idrissi',  'sara.elidrissi@mail.com',   'A1'),
('Omar Berrada',     'omar.berrada@mail.com',     'A1'),
('Imane Chraibi',    'imane.chraibi@mail.com',    'A1'),
('Yassine Lahlou',   'yassine.lahlou@mail.com',   'A1'),
('Khadija Mouline',  'khadija.mouline@mail.com',  'A1'),
('Mehdi Fassi',      'mehdi.fassi@mail.com',      'A1'),
('Salma Ouazzani',   'salma.ouazzani@mail.com',   'A1'),
('Anas Benjelloun',  'anas.benjelloun@mail.com',  'A2'),
('Hajar Kettani',    'hajar.kettani@mail.com',    'A2'),
('Ilyas Sqalli',     'ilyas.sqalli@mail.com',     'A2'),
('Zineb Tahiri',     'zineb.tahiri@mail.com',     'A2');

-- 15 presentations (3 not graded: grade and feedback are NULL)
INSERT INTO presentations (learner_id, subject_id, presentation_date, grade, feedback) VALUES
(1,  1, '2026-11-16', 16.50, 'Présentation claire et bien structurée.'),
(2,  1, '2026-11-17', 14.00, 'Bon contenu, parler un peu moins vite.'),
(3,  2, '2026-11-18', 15.00, 'Bons exemples de jointures.'),
(4,  2, '2026-11-19', 12.50, 'Il manque un exemple avec LEFT JOIN.'),
(5,  3, '2026-11-23', 17.00, 'Démo très convaincante.'),
(6,  4, '2026-11-24', 11.00, 'Notions de base correctes, async/await à approfondir.'),
(7,  5, '2026-11-25', 18.00, 'Excellente maîtrise de Git.'),
(8,  6, '2026-11-30', 13.50, 'Bonne introduction, manque de démonstration.'),
(9,  7, '2026-12-01', 14.50, 'Bonne explication des requêtes préparées.'),
(10, 8, '2026-12-02', 16.00, 'Très bonne démo de Docker.'),
(1,  5, '2026-12-07', 15.50, 'Bon rythme, supports clairs.'),
(2,  4, '2026-12-08', 10.00, 'Trop de lecture des slides.'),
(3,  7, '2026-12-22', NULL,  NULL),
(11, 6, '2026-12-23', NULL,  NULL),
(5,  2, '2026-12-24', NULL,  NULL);
