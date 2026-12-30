CREATE DATABASE IF NOT EXISTS veillehub;

SHOW DATABASES;


USE veillehub;

CREATE TABLE IF NOT EXISTS learners(
    id INT PRIMARY kEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    class_name VARCHAR(10) NOT NULL
);

CREATE TABLE IF NOT EXISTS  trainers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS  subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL ,
    category VARCHAR(150) NOT NULL ,
    difficulty INT NOT NULL ,
    description TEXT,
    created_at DATETIME,
    trainer_id INT NOT NULL,
    FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS  presentations (
    id  INT PRIMARY KEY AUTO_INCREMENT,
    learner_id INT NOT NULL,
    subject_id INT NOT NULL,
    presentation_date DATE DEFAULT (CURRENT_DATE),
    grade  DECIMAL(10,2) NOT NULL,
    feedback TEXT,
    FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES  subjects(id) ON DELETE RESTRICT
);