-- =====================================================================
-- NextStep: Virtual Career Counseling Platform (Team 38)
-- database/schema.sql : creates the "nextstep" database and its tables.
--
-- Import this file first, then database/seed.sql.
-- WARNING: it deletes an existing "nextstep" database (clean start).
--
-- All dates are stored as DATETIME in Cairo local time. config/db.php
-- sets the MySQL session time zone to the Cairo offset, so NOW() in SQL
-- and date() in PHP give the same time.
-- Owner: Ziad El-Habashy. Ask Ziad for any change to this file.
-- =====================================================================

DROP DATABASE IF EXISTS nextstep;
CREATE DATABASE nextstep CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nextstep;

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- Accounts (Ziad)
-- ---------------------------------------------------------------------

-- Every person who can log in. Email is stored in lower case; the
-- case-insensitive collation also makes "A@x.test" and "a@x.test" the
-- same value for the UNIQUE key.
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('student','counselor','admin') NOT NULL,
    status        ENUM('active','pending','inactive') NOT NULL DEFAULT 'active',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_status (role, status)
) ENGINE=InnoDB;

-- Password reset links. Only the SHA-256 hash of the token is stored,
-- never the token itself.
CREATE TABLE password_resets (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    token_hash CHAR(64)     NOT NULL,
    expires_at DATETIME     NOT NULL,
    used_at    DATETIME     NULL DEFAULT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_password_resets_token (token_hash),
    KEY idx_password_resets_user (user_id),
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Student profile and assessment (Yassin)
-- ---------------------------------------------------------------------

-- One row per student. cv_path holds only the random file name.
CREATE TABLE student_profiles (
    user_id         INT UNSIGNED NOT NULL,
    field_of_study  VARCHAR(100)  NULL,
    education_level VARCHAR(30)   NULL,
    skills          VARCHAR(1000) NULL,
    interests       VARCHAR(1000) NULL,
    cv_path         VARCHAR(64)   NULL,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_student_profiles_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Assessment questions. category is the RIASEC letter.
CREATE TABLE assessment_questions (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    text      VARCHAR(255) NOT NULL,
    category  ENUM('R','I','A','S','E','C') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_questions_active (is_active, category)
) ENGINE=InnoDB;

-- Career fields suggested for each RIASEC type.
CREATE TABLE career_fields (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name     VARCHAR(100) NOT NULL,
    category ENUM('R','I','A','S','E','C') NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_career_fields (category, name)
) ENGINE=InnoDB;

-- One row per attempt, never updated. max_score is the maximum for one
-- type (number of questions of that type x 5). top_codes is e.g. "IEA".
CREATE TABLE assessment_results (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    score_r    SMALLINT UNSIGNED NOT NULL,
    score_i    SMALLINT UNSIGNED NOT NULL,
    score_a    SMALLINT UNSIGNED NOT NULL,
    score_s    SMALLINT UNSIGNED NOT NULL,
    score_e    SMALLINT UNSIGNED NOT NULL,
    score_c    SMALLINT UNSIGNED NOT NULL,
    max_score  SMALLINT UNSIGNED NOT NULL,
    top_codes  CHAR(3) NOT NULL,
    taken_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_results_student (student_id, taken_at),
    CONSTRAINT fk_results_student FOREIGN KEY (student_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Counselors, slots, bookings and notes (Khaled)
-- ---------------------------------------------------------------------

-- One row per counselor. specialties is comma-separated text without
-- spaces after the commas, e.g. "Software,Data science". avg_rating and
-- review_count are changed only by recalculate_rating().
CREATE TABLE counselor_profiles (
    user_id          INT UNSIGNED NOT NULL,
    title            VARCHAR(120)  NULL,
    bio              VARCHAR(1500) NULL,
    specialties      VARCHAR(255)  NULL,
    experience_years TINYINT UNSIGNED NOT NULL DEFAULT 0,
    qualifications   VARCHAR(255)  NULL,
    avg_rating       DECIMAL(2,1)  NOT NULL DEFAULT 0.0,
    review_count     INT UNSIGNED  NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id),
    KEY idx_counselor_rating (avg_rating, review_count),
    CONSTRAINT chk_counselor_years  CHECK (experience_years BETWEEN 0 AND 60),
    CONSTRAINT chk_counselor_rating CHECK (avg_rating BETWEEN 0 AND 5),
    CONSTRAINT fk_counselor_profiles_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Times a counselor is free. A counselor can not have two slots at the
-- same time.
CREATE TABLE availability_slots (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    counselor_id INT UNSIGNED NOT NULL,
    start_time   DATETIME NOT NULL,
    is_booked    TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_slots_counselor_time (counselor_id, start_time),
    KEY idx_slots_free (is_booked, start_time),
    CONSTRAINT fk_slots_counselor FOREIGN KEY (counselor_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Session bookings. active_slot_id is filled automatically: it equals
-- slot_id while the booking is pending, confirmed or completed, and NULL
-- when it is declined or cancelled. Its UNIQUE key means a slot can have
-- only one live booking (a second safety net next to the locked row in
-- book.php). Never write to active_slot_id yourself.
CREATE TABLE bookings (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id     INT UNSIGNED NOT NULL,
    counselor_id   INT UNSIGNED NOT NULL,
    slot_id        INT UNSIGNED NOT NULL,
    topic          VARCHAR(255) NULL,
    status         ENUM('pending','confirmed','declined','cancelled','completed') NOT NULL DEFAULT 'pending',
    meeting_link   VARCHAR(255) NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    active_slot_id INT UNSIGNED AS (IF(status IN ('pending','confirmed','completed'), slot_id, NULL)) PERSISTENT,
    PRIMARY KEY (id),
    UNIQUE KEY uq_bookings_active_slot (active_slot_id),
    UNIQUE KEY uq_bookings_meeting_link (meeting_link),
    KEY idx_bookings_student (student_id, status),
    KEY idx_bookings_counselor (counselor_id, status),
    KEY idx_bookings_created (created_at),
    CONSTRAINT fk_bookings_student FOREIGN KEY (student_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_counselor FOREIGN KEY (counselor_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_slot FOREIGN KEY (slot_id)
        REFERENCES availability_slots (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Notes after a session. notes are private to the counselor; the student
-- only ever sees recommendations.
CREATE TABLE session_notes (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    booking_id      INT UNSIGNED NOT NULL,
    notes           TEXT NULL,
    recommendations TEXT NOT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_session_notes_booking (booking_id),
    CONSTRAINT fk_session_notes_booking FOREIGN KEY (booking_id)
        REFERENCES bookings (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Messages and reviews (Youssef)
-- ---------------------------------------------------------------------

CREATE TABLE messages (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    sender_id   INT UNSIGNED NOT NULL,
    receiver_id INT UNSIGNED NOT NULL,
    body        VARCHAR(2000) NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    sent_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_messages_unread (receiver_id, is_read),
    KEY idx_messages_thread (sender_id, receiver_id, sent_at),
    CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_messages_receiver FOREIGN KEY (receiver_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- One review per completed session (UNIQUE booking_id).
CREATE TABLE reviews (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    booking_id INT UNSIGNED NOT NULL,
    rating     TINYINT UNSIGNED NOT NULL,
    comment    VARCHAR(1000) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_reviews_booking (booking_id),
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_reviews_booking FOREIGN KEY (booking_id)
        REFERENCES bookings (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Resources (Marwan)
-- ---------------------------------------------------------------------

CREATE TABLE resources (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title        VARCHAR(200) NOT NULL,
    category     ENUM('Guide','Interview tips','Article') NOT NULL,
    content      TEXT NOT NULL,
    video_url    VARCHAR(255) NULL,          -- optional YouTube link (youtube.com or youtu.be)
    published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_resources_category (category, published_at)
) ENGINE=InnoDB;
