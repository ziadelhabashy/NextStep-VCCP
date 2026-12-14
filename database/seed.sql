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
(10, 'Admin',           'admin@nextstep.test',  '$2y$10$iciniRAdmwQh2VPiCX9saO6ayQUhW2E3aSHs29T.QWKqVye61bvua', 'admin',     'active',  NOW() - INTERVAL 120 DAY);

-- ---------------------------------------------------------------------
-- Profiles
-- ---------------------------------------------------------------------
INSERT INTO student_profiles (user_id, field_of_study, education_level, skills, interests, cv_path) VALUES
(1, 'Computer Science',        'Undergraduate', 'Python, SQL, HTML and CSS',         'Data science, Software', NULL),
(2, 'Business Administration', 'Undergraduate', 'Excel, presentations, teamwork',    'Marketing, Product management', NULL);

-- Ratings and review counts match the Phase 1 pages.
INSERT INTO counselor_profiles (user_id, title, bio, specialties, experience_years, qualifications, avg_rating, review_count) VALUES
(3, 'Career counselor',
    'I help computer science and engineering students choose a direction, plan internships and prepare for graduate applications. I worked as a data analyst before moving into career counseling.',
    'Software,Data science,Graduate studies', 9,
    'PhD in Educational Psychology · Certified Career Development Facilitator', 4.9, 42),
(4, 'HR manager and CV coach',
    'Ten years of hiring for multinationals. I review CVs and run mock interviews so you walk in prepared.',
    'CV review,Interview prep,Business', 7, 'CIPD Level 5', 4.6, 31),
(5, 'Design lead',
    'I mentor junior designers on portfolios, freelancing and moving into UX.',
    'UI/UX,Portfolio review,Freelancing', 6, 'BA Applied Arts', 4.8, 19),
(6, 'Engineering manager',
    'I have led engineering teams for over a decade and help people plan career changes into tech.',
    'Engineering,Career change,Leadership', 12, 'MSc Computer Engineering', 4.3, 27),
(7, 'Psychologist and career coach',
    'I help students who feel stuck choosing a major or worried about their first job.',
    'Choosing a major,Career anxiety,Psychology', 8, 'MA Counseling Psychology', 4.7, 36),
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
