CREATE DATABASE IF NOT EXISTS resume_db;
USE resume_db;

DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS education;
DROP TABLE IF EXISTS experiences;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    photo_url VARCHAR(255),
    bio VARCHAR(255)
);

CREATE TABLE experiences (
    experience_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    company VARCHAR(150),
    start_date DATE NOT NULL,
    end_date DATE,
    description TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE education (
    education_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    degree VARCHAR(150) NOT NULL,
    institution VARCHAR(150) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE skills (
    skill_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    level ENUM('beginner', 'proficient', 'expert') NOT NULL,
    category VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

INSERT INTO users (user_id, name, first_name, email, phone, photo_url, bio) VALUES
(1, 'Chalopin', 'Alexis', 'alexis.chalopin@epitech.eu', '06 12 45 43 69', 'images/alexis.jpg', 'Cybersecurity student at Epitech Lille'),
(2, 'Benziane', 'Yanis', 'yanis.benziane@epitech.eu', '06 03 38 28 97', 'images/yanis.jpg', 'Software development student at Epitech Lille');

INSERT INTO experiences (user_id, title, company, start_date, end_date, description) VALUES
(1, 'Axecibles Internship', 'Marcq en Baroeul', '2022-01-01', '2022-06-30', 'Web Agency, website creation and SEO. 5 and 3 day internships'),
(1, 'Course en cours Project', 'Regional Project', '2023-01-01', '2024-12-31', 'Creating an electric car from A to Z to win a race'),
(2, 'Third Grade Internship', 'Optician', '2021-01-01', '2021-01-31', 'Discovery of the optician profession'),
(2, 'Leisure Center Leader', 'Leisure Center', '2024-06-01', '2024-08-31', 'Children animation and supervision during summer'),
(2, 'IT Internship', 'IT Company', '2026-06-01', '2026-08-31', 'Development and IT maintenance internship');

INSERT INTO education (user_id, degree, institution, start_date, end_date) VALUES
(1, 'STI2D High School - Information Systems option', 'Ozanam High School, Lille', '2022-09-01', '2025-06-30'),
(1, 'Secondary School', 'Ste Marie College, Linselles', '2018-09-01', '2021-06-30'),
(1, 'IT Bachelor - First Year Cybersecurity', 'Epitech, Lille', '2025-09-01', NULL),
(2, 'Secondary School', 'Jeanne de Constantinople College, Nieppe', '2018-09-01', '2021-06-30'),
(2, 'General High School Diploma', 'Gustave Eiffel High School, Armentieres', '2021-09-01', '2024-06-30'),
(2, 'IT Bachelor - First Year Development', 'Epitech, Lille', '2025-09-01', NULL);

INSERT INTO skills (user_id, skill_name, level, category) VALUES
(1, 'HTML5', 'expert', 'Web'),
(1, 'CSS3', 'expert', 'Web'),
(1, 'JavaScript', 'proficient', 'Web'),
(1, 'PHP', 'proficient', 'Backend'),
(1, 'SQL', 'proficient', 'Database'),
(1, 'MySQL', 'proficient', 'Database'),
(1, 'Cybersecurity', 'proficient', 'Security'),
(1, 'Python', 'proficient', 'Programming'),
(1, 'C', 'beginner', 'Programming'),
(1, 'Git', 'proficient', 'Tools'),
(1, 'Database', 'proficient', 'Database'),
(2, 'HTML5', 'expert', 'Web'),
(2, 'CSS3', 'expert', 'Web'),
(2, 'JavaScript', 'proficient', 'Web'),
(2, 'PHP', 'proficient', 'Backend'),
(2, 'SQL', 'proficient', 'Database'),
(2, 'Cybersecurity', 'proficient', 'Security'),
(2, 'Artificial Intelligence', 'beginner', 'AI'),
(2, 'C', 'proficient', 'Programming'),
(2, 'C#', 'proficient', 'Programming'),
(2, 'Python', 'proficient', 'Programming'),
(2, 'Java', 'proficient', 'Programming');