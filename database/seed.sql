-- =====================================================================
-- NextStep: Virtual Career Counseling Platform (Team 38)
-- database/seed.sql : demo data. Import AFTER database/schema.sql.
--
-- Password for every demo account: password123 (stored with
-- password_hash(), bcrypt "$2y$").
-- Dates are relative to the day you import, so the free slots and the
-- upcoming bookings are always in the future. Import again to reset.
-- Owner: Ziad El-Habashy.
-- =====================================================================

USE nextstep;
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Users (ids are fixed so the rest of this file can refer to them)
--  1 Yassin (student)   2 Khaled (student)
--  3 Nour   4 Omar   5 Salma   6 Karim   7 Mariam   (active counselors)
--  8 Hana   9 Tarek                                 (pending counselors)
-- 10 Admin
-- 11 Laila  12 Mostafa  13 Nada  14 Ahmed        (students who wrote the demo reviews)
-- ---------------------------------------------------------------------
INSERT INTO users (id, full_name, email, password_hash, role, status, created_at) VALUES
(1,  'Yassin Elnaggar', 'yassin@nextstep.test', '$2y$10$OtVskq.3xE4dBDosaageJOisiL1XIGmjYEmLhJ2VWT6FzpBcqdOC6', 'student',   'active',  NOW() - INTERVAL 40 DAY),
(2,  'Khaled Mohamed',  'khaled@nextstep.test', '$2y$10$1Y0P9.eaUIBh2sGZw6prsOmY7qicC2/s7.oLVlhLdjy/m9AV75COC', 'student',   'active',  NOW() - INTERVAL 35 DAY),
(3,  'Dr. Nour Hassan', 'nour@nextstep.test',   '$2y$10$0feiO.hQbcoWH7Ir6bRK8ejwqW37N0r2sJCN3lUnGG1GG8m6rRAIu', 'counselor', 'active',  NOW() - INTERVAL 90 DAY),
(4,  'Omar Fathy',      'omar@nextstep.test',   '$2y$10$2ioQt8y6yu26ZGt9OtX7i.4NqDUFZtaJO4XCLHG.DOMyzJenolpRC', 'counselor', 'active',  NOW() - INTERVAL 85 DAY),
(5,  'Salma Mostafa',   'salma@nextstep.test',  '$2y$10$ungHKgxn/NqOd8AxiPDBSepZ6bNpPLgihBzavZbl0cB5D/MKWD5HC', 'counselor', 'active',  NOW() - INTERVAL 80 DAY),
(6,  'Karim Adel',      'karim@nextstep.test',  '$2y$10$e0.6EYJxX.d9tUQ5e.JhFeKeF54pVYgVxSQBdRujuZSohl1tOqMaq', 'counselor', 'active',  NOW() - INTERVAL 75 DAY),
(7,  'Mariam Refaat',   'mariam@nextstep.test', '$2y$10$UetzuB0aoHNQHSvs91eaouqiuar1C1KdY4lDQElEnpvp6BCEox8qK', 'counselor', 'active',  NOW() - INTERVAL 70 DAY),
(8,  'Hana Samir',      'hana@nextstep.test',   '$2y$10$fFYPRv9dattpBPai0Xi7hefeDcCFxB92ayTFn91GEPRyeBgNVaOay', 'counselor', 'pending', NOW() - INTERVAL 2 DAY),
(9,  'Tarek Ibrahim',   'tarek@nextstep.test',  '$2y$10$zImtVpBUGlKJfYHN8E0d8eTpOoNtRMOFGijrsrjF4YgJ8.loRTw5u', 'counselor', 'pending', NOW() - INTERVAL 1 DAY),
(10, 'Admin',           'admin@nextstep.test',  '$2y$10$iciniRAdmwQh2VPiCX9saO6ayQUhW2E3aSHs29T.QWKqVye61bvua', 'admin',     'active',  NOW() - INTERVAL 120 DAY),
(11, 'Laila Ahmed',     'laila@nextstep.test',   '$2y$10$uWevbew8pg0wtxv.Bh8Oj.Lf59Ww8X8gwHT.wu7LKTU2zS3CknbnS', 'student',   'active',  NOW() - INTERVAL 110 DAY),
(12, 'Mostafa Kamal',   'mostafa@nextstep.test', '$2y$10$6qcNjovHTVgkHMX3svjEt.XUcwDtMbUs7FVuv6scLmrPp4QKUY0Sq', 'student',   'active',  NOW() - INTERVAL 105 DAY),
(13, 'Nada Hesham',     'nada@nextstep.test',    '$2y$10$mqIwU8WtINCaUPVMlds3qeRuAuEMO60rXdK7F.u90HdKBUDRCoSf.', 'student',   'active',  NOW() - INTERVAL 100 DAY),
(14, 'Ahmed Samy',      'ahmed@nextstep.test',   '$2y$10$P3jfvhEJLGEfnkCuGpiWl.yztNlzJDDg841ilfALigV3J4xsD.0l.', 'student',   'active',  NOW() - INTERVAL 95 DAY);

-- ---------------------------------------------------------------------
-- Profiles
-- ---------------------------------------------------------------------
INSERT INTO student_profiles (user_id, field_of_study, education_level, skills, interests, cv_path) VALUES
(1, 'Computer Science',        'Undergraduate', 'Python, SQL, HTML and CSS',         'Data science, Software', NULL),
(2, 'Business Administration', 'Undergraduate', 'Excel, presentations, teamwork',    'Marketing, Product management', NULL),
(11, 'Software Engineering',    'Graduate',      'Java, Git, problem solving',         'Backend development', NULL),
(12, 'Mechanical Engineering',  'Undergraduate', 'AutoCAD, MATLAB',                    'Career change into tech', NULL),
(13, 'Graphic Design',          'Undergraduate', 'Figma, Illustrator',                 'UX design, Freelancing', NULL),
(14, 'Commerce',                'High school',   'Communication, Excel',               'Choosing a major', NULL);

-- avg_rating and review_count start at 0 and are calculated from the demo
-- reviews further down, so they always match the reviews table.
INSERT INTO counselor_profiles (user_id, title, bio, specialties, experience_years, qualifications, avg_rating, review_count) VALUES
(3, 'Career counselor',
    'I help computer science and engineering students choose a direction, plan internships and prepare for graduate applications. I worked as a data analyst before moving into career counseling.',
    'Software,Data science,Graduate studies', 9,
    'PhD in Educational Psychology · Certified Career Development Facilitator', 0.0, 0),
(4, 'HR manager and CV coach',
    'Ten years of hiring for multinationals. I review CVs and run mock interviews so you walk in prepared.',
    'CV review,Interview prep,Business', 7, 'CIPD Level 5', 0.0, 0),
(5, 'Design lead',
    'I mentor junior designers on portfolios, freelancing and moving into UX.',
    'UI/UX,Portfolio review,Freelancing', 6, 'BA Applied Arts', 0.0, 0),
(6, 'Engineering manager',
    'I have led engineering teams for over a decade and help people plan career changes into tech.',
    'Engineering,Career change,Leadership', 12, 'MSc Computer Engineering', 0.0, 0),
(7, 'Psychologist and career coach',
    'I help students who feel stuck choosing a major or worried about their first job.',
    'Choosing a major,Career anxiety,Psychology', 8, 'MA Counseling Psychology', 0.0, 0),
(8, 'Recruitment specialist',
    'I have recruited graduates for five years and help students understand what employers look for.',
    'Recruitment,Interview prep', 5, 'BA Human Resources', 0.0, 0),
(9, 'Software architect',
    'I design large software systems and want to help students plan a path into software engineering.',
    'Software,Architecture', 14, 'BSc Computer Science', 0.0, 0);

-- ---------------------------------------------------------------------
-- Assessment questions: 30 active, 5 per RIASEC type (same as Phase 1)
-- ---------------------------------------------------------------------
INSERT INTO assessment_questions (text, category, is_active) VALUES
('I enjoy fixing or assembling things with my hands.', 'R', 1),
('I like working with tools, machines or equipment.', 'R', 1),
('I would rather work outdoors than in an office.', 'R', 1),
('I enjoy building physical models or prototypes.', 'R', 1),
('I like tasks with clear, practical results I can see.', 'R', 1),
('I enjoy solving complex problems or puzzles.', 'I', 1),
('I like understanding how and why things work.', 'I', 1),
('I enjoy reading about science or technology.', 'I', 1),
('I like analysing data to find patterns.', 'I', 1),
('I enjoy doing research before making a decision.', 'I', 1),
('I enjoy drawing, designing or creating visual work.', 'A', 1),
('I like expressing ideas through writing, music or video.', 'A', 1),
('I prefer tasks where I can be original.', 'A', 1),
('I notice design details that others miss.', 'A', 1),
('I would enjoy a job without strict routines.', 'A', 1),
('I enjoy helping people with their problems.', 'S', 1),
('I like teaching or explaining things to others.', 'S', 1),
('I work best as part of a team.', 'S', 1),
('People often come to me for advice.', 'S', 1),
('I would enjoy volunteering in my community.', 'S', 1),
('I like leading groups and making decisions.', 'E', 1),
('I enjoy convincing people to support an idea.', 'E', 1),
('I would like to start my own business one day.', 'E', 1),
('I am comfortable taking calculated risks.', 'E', 1),
('I enjoy negotiating and closing deals.', 'E', 1),
('I like keeping things organised and in order.', 'C', 1),
('I enjoy working with numbers and records.', 'C', 1),
('I prefer clear instructions and procedures.', 'C', 1),
('I pay close attention to accuracy and detail.', 'C', 1),
('I enjoy planning schedules and budgets.', 'C', 1);

-- ---------------------------------------------------------------------
-- Career fields: 4 per type (same as the Phase 1 results page)
-- ---------------------------------------------------------------------
INSERT INTO career_fields (name, category) VALUES
('Mechanical engineering', 'R'), ('Civil engineering', 'R'), ('Network technician', 'R'), ('Architecture technologist', 'R'),
('Software engineering', 'I'), ('Data science', 'I'), ('Medical research', 'I'), ('Cybersecurity analysis', 'I'),
('UI/UX design', 'A'), ('Graphic design', 'A'), ('Content creation', 'A'), ('Interior design', 'A'),
('Teaching', 'S'), ('Human resources', 'S'), ('Psychology and counseling', 'S'), ('Nursing', 'S'),
('Marketing', 'E'), ('Sales management', 'E'), ('Entrepreneurship', 'E'), ('Product management', 'E'),
('Accounting', 'C'), ('Financial analysis', 'C'), ('Data administration', 'C'), ('Quality assurance', 'C');

-- ---------------------------------------------------------------------
-- Resources: 5 (same as Phase 1), each with one YouTube video on its topic
-- (checked to exist on 13 Dec 2026). The admin can publish more resources
-- with their own video on the admin dashboard.
-- ---------------------------------------------------------------------
INSERT INTO resources (title, category, content, video_url, published_at) VALUES
('How to write your first CV', 'Guide',
 'Keep it to one page, lead with projects, and tailor it to each role you apply for.',
 'https://www.youtube.com/watch?v=aArb68OBFPg', NOW() - INTERVAL 30 DAY),
('Building a portfolio as a student', 'Guide',
 'Pick three projects you can explain end to end. For each, show the problem, what you did, and the result.',
 'https://www.youtube.com/watch?v=nlSgxeT2_dc', NOW() - INTERVAL 25 DAY),
('10 questions to expect in a tech interview', 'Interview tips',
 'Prepare a short story for each project on your CV, and practise explaining one technical decision you would make differently.',
 'https://www.youtube.com/watch?v=1t1_a1BZ04o', NOW() - INTERVAL 20 DAY),
('Answering "Tell me about yourself"', 'Interview tips',
 'Use present, past, future: what you do now, what led you here, and why this role is the next step.',
 'https://www.youtube.com/watch?v=es7XtrloDIQ', NOW() - INTERVAL 15 DAY),
('What does a data analyst do all day?', 'Article',
 'Most of the work is cleaning data, building reports and explaining findings to people who are not analysts.',
 'https://www.youtube.com/watch?v=uSTtLpstV-o', NOW() - INTERVAL 10 DAY);

-- ---------------------------------------------------------------------
-- Availability slots
-- 1) The slots used by the demo bookings below.
-- 2) Free slots for every active counselor over the next 14 days, at
--    10:00, 13:00, 16:00 and 18:00 (about a third of them, so each
--    counselor has a different pattern). INSERT IGNORE skips any time
--    already added in step 1.
-- ---------------------------------------------------------------------
INSERT INTO availability_slots (counselor_id, start_time) VALUES
(3, TIMESTAMP(CURDATE() - INTERVAL 7 DAY, '16:00:00')),  -- past, completed (Yassin + Nour)
(3, TIMESTAMP(CURDATE() + INTERVAL 2 DAY, '18:00:00')),  -- confirmed (Yassin + Nour)
(4, TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '13:00:00')),  -- pending (Yassin + Omar)
(7, TIMESTAMP(CURDATE() + INTERVAL 4 DAY, '16:00:00'));  -- pending (Khaled + Mariam)

INSERT IGNORE INTO availability_slots (counselor_id, start_time)
SELECT u.id, TIMESTAMP(CURDATE() + INTERVAL d.n DAY, t.tm)
FROM users u
CROSS JOIN (SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
            UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8
            UNION ALL SELECT 9 UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
            UNION ALL SELECT 13 UNION ALL SELECT 14) d
CROSS JOIN (SELECT 0 AS k, '10:00:00' AS tm UNION ALL SELECT 1, '13:00:00'
            UNION ALL SELECT 2, '16:00:00' UNION ALL SELECT 3, '18:00:00') t
WHERE u.role = 'counselor' AND u.status = 'active'
  AND MOD(u.id + d.n + t.k, 3) = 0;

-- ---------------------------------------------------------------------
-- Demo bookings (match the Phase 1 student dashboard)
-- ---------------------------------------------------------------------
INSERT INTO bookings (id, student_id, counselor_id, slot_id, topic, status, meeting_link, created_at) VALUES
(1, 1, 3,
    (SELECT id FROM availability_slots WHERE counselor_id = 3 AND start_time = TIMESTAMP(CURDATE() - INTERVAL 7 DAY, '16:00:00')),
    'Planning my internship applications', 'completed', 'https://meet.google.com/nxs-demo-aaa', NOW() - INTERVAL 12 DAY),
(2, 1, 3,
    (SELECT id FROM availability_slots WHERE counselor_id = 3 AND start_time = TIMESTAMP(CURDATE() + INTERVAL 2 DAY, '18:00:00')),
    'Choosing between data science and software', 'confirmed', 'https://meet.google.com/nxs-demo-bbb', NOW() - INTERVAL 3 DAY),
(3, 1, 4,
    (SELECT id FROM availability_slots WHERE counselor_id = 4 AND start_time = TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '13:00:00')),
    'CV review', 'pending', NULL, NOW() - INTERVAL 1 DAY),
(4, 2, 7,
    (SELECT id FROM availability_slots WHERE counselor_id = 7 AND start_time = TIMESTAMP(CURDATE() + INTERVAL 4 DAY, '16:00:00')),
    'Choosing a major', 'pending', NULL, NOW() - INTERVAL 1 DAY);

-- ---------------------------------------------------------------------
-- Demo reviews: past completed sessions of the students 11-14, so that
-- each counselor's rating comes from real rows (Phase 1 ratings: Nour 4.9,
-- Omar 4.6, Salma 4.8, Karim 4.3, Mariam 4.7). Booking 1 (Yassin + Nour)
-- is left without a review so posting a review can be shown in the demo.
-- ---------------------------------------------------------------------
CREATE TEMPORARY TABLE demo_reviews (
    counselor_id INT UNSIGNED, student_id INT UNSIGNED, days_ago INT, tm TIME,
    topic VARCHAR(255), rating TINYINT UNSIGNED, comment VARCHAR(1000)
);
INSERT INTO demo_reviews VALUES
(3, 11, 60, '10:00:00', 'Moving from Java to data engineering', 5, 'Clear plan for my first data projects. Very practical.'),
(3, 12, 52, '13:00:00', 'Is a master''s degree worth it?', 5, 'She helped me compare programs honestly.'),
(3, 13, 45, '10:00:00', 'Data science internships', 5, 'Great list of internships to apply for.'),
(3, 14, 38, '13:00:00', 'Choosing between CS and IS', 4, 'Useful, but the session felt a bit short.'),
(3, 11, 31, '10:00:00', 'Graduate school applications', 5, 'My statement of purpose is much stronger now.'),
(3, 12, 24, '13:00:00', 'Learning Python as an engineer', 5, 'Exactly the roadmap I needed.'),
(3, 13, 17, '10:00:00', 'Portfolio for data roles', 5, 'Very kind and very specific feedback.'),
(4, 12, 58, '10:00:00', 'CV review', 5, 'My CV is one page and much clearer now.'),
(4, 14, 50, '13:00:00', 'First job interview', 5, 'The mock interview made me far less nervous.'),
(4, 11, 43, '10:00:00', 'LinkedIn profile', 5, 'Good tips on how recruiters search.'),
(4, 13, 36, '13:00:00', 'Cover letters', 4, 'Helpful, I wanted more examples.'),
(4, 12, 29, '10:00:00', 'Salary questions in interviews', 4, 'Good advice, session started late.'),
(5, 13, 57, '13:00:00', 'Design portfolio review', 5, 'Honest portfolio feedback, exactly what I needed.'),
(5, 11, 49, '10:00:00', 'Moving into UX', 5, 'Showed me how to present case studies.'),
(5, 13, 42, '13:00:00', 'Freelancing basics', 5, 'Clear advice on pricing my first projects.'),
(5, 14, 35, '10:00:00', 'Is design a good major?', 5, 'She answered all my questions patiently.'),
(5, 12, 28, '13:00:00', 'UX for engineers', 4, 'Good session, some tools were new to me.'),
(6, 12, 55, '10:00:00', 'Career change into software', 5, 'Realistic plan for switching to tech.'),
(6, 11, 41, '13:00:00', 'Becoming a team lead', 4, 'Good insights on leadership.'),
(6, 14, 27, '10:00:00', 'Engineering majors', 4, 'Helpful, but a lot of information at once.'),
(7, 14, 54, '13:00:00', 'Choosing a major', 5, 'I finally feel calm about my choice.'),
(7, 13, 40, '10:00:00', 'Anxiety about my first job', 5, 'Very supportive and practical.'),
(7, 12, 26, '13:00:00', 'Feeling stuck in my studies', 4, 'Helpful exercises to try at home.');

INSERT INTO availability_slots (counselor_id, start_time)
SELECT counselor_id, TIMESTAMP(CURDATE() - INTERVAL days_ago DAY, tm) FROM demo_reviews;

INSERT INTO bookings (student_id, counselor_id, slot_id, topic, status, created_at)
SELECT d.student_id, d.counselor_id, s.id, d.topic, 'completed', s.start_time - INTERVAL 5 DAY
FROM demo_reviews d
JOIN availability_slots s ON s.counselor_id = d.counselor_id
 AND s.start_time = TIMESTAMP(CURDATE() - INTERVAL d.days_ago DAY, d.tm)
ORDER BY s.start_time;

INSERT INTO reviews (booking_id, rating, comment, created_at)
SELECT b.id, d.rating, d.comment, s.start_time + INTERVAL 1 DAY
FROM demo_reviews d
JOIN availability_slots s ON s.counselor_id = d.counselor_id
 AND s.start_time = TIMESTAMP(CURDATE() - INTERVAL d.days_ago DAY, d.tm)
JOIN bookings b ON b.slot_id = s.id;

DROP TEMPORARY TABLE demo_reviews;

-- Ratings from the reviews (same formula as recalculate_rating()).
UPDATE counselor_profiles cp
SET cp.avg_rating = (SELECT COALESCE(ROUND(AVG(r.rating), 1), 0) FROM reviews r JOIN bookings b ON b.id = r.booking_id WHERE b.counselor_id = cp.user_id),
    cp.review_count = (SELECT COUNT(*) FROM reviews r JOIN bookings b ON b.id = r.booking_id WHERE b.counselor_id = cp.user_id);

UPDATE availability_slots s
JOIN bookings b ON b.slot_id = s.id AND b.status IN ('pending', 'confirmed', 'completed')
SET s.is_booked = 1;

INSERT INTO session_notes (booking_id, notes, recommendations, created_at) VALUES
(1, 'Strong interest in data work. Unsure about statistics background. Follow up on internship list next session.',
    'Build two small data projects this term and apply to summer internship programs that open in February. Focus on Python and SQL first.',
    NOW() - INTERVAL 7 DAY);

-- ---------------------------------------------------------------------
-- Demo assessment result for Yassin (code IEA, as on the Phase 1 pages)
-- ---------------------------------------------------------------------
INSERT INTO assessment_results (student_id, score_r, score_i, score_a, score_s, score_e, score_c, max_score, top_codes, taken_at) VALUES
(1, 11, 23, 18, 14, 20, 9, 25, 'IEA', NOW() - INTERVAL 14 DAY);

-- ---------------------------------------------------------------------
-- Demo messages (Yassin has one unread message from Nour)
-- ---------------------------------------------------------------------
INSERT INTO messages (sender_id, receiver_id, body, is_read, sent_at) VALUES
(1, 3, 'Hello Dr. Nour, thank you for the session. I will start the two projects this week.', 1, NOW() - INTERVAL 6 DAY),
(3, 1, 'Great. Bring your first project to our next session and we will look at it together.', 0, NOW() - INTERVAL 5 DAY);
