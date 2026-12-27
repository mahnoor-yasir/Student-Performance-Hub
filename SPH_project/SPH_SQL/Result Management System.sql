create database Result_Management_System_SPH;

use Result_Management_System_SPH; 

CREATE TABLE roles (
    role_id INT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);


CREATE TABLE users (
    user_id INT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT,
    FOREIGN KEY (role_id) REFERENCES roles(role_id)
);


CREATE TABLE subjects (
    subject_id INT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES users(user_id)
);


CREATE TABLE exams (
    exam_id INT PRIMARY KEY,
    exam_name VARCHAR(100),
    exam_date DATE
);


CREATE TABLE results (
    result_id INT PRIMARY KEY,
    student_id INT,
    subject_id INT,
    exam_id INT,
    marks FLOAT,
    grade VARCHAR(5),
    status VARCHAR(20),
    FOREIGN KEY (student_id) REFERENCES users(user_id),
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
    FOREIGN KEY (exam_id) REFERENCES exams(exam_id)
);



INSERT INTO roles (role_id, role_name) VALUES
(1, 'Admin'), (2, 'Teacher'), (3, 'Student'), (4, 'Exam Controller');



INSERT INTO users (user_id, username, email, password, role_id) VALUES
(1, 'Admin One', 'admin1@sph.edu', 'a1d2m3i4n5p6a7s8s9', 1),
(2, 'Teacher Alice', 'alice.teach@sph.edu', 't3a4c5h6a7l8i9c0e', 2),
(3, 'Teacher Bob', 'bob.teach@sph.edu', 'b1o2b3t4e5a6c7h8', 2),
(4, 'Teacher Carol', 'carol.teach@sph.edu', 'c1a2r3o4l5t6e7a8', 2),
(5, 'Teacher Dave', 'dave.teach@sph.edu', 'd1a2v3e4t5e6a7c8', 2),
(6, 'Teacher Emma', 'emma.teach@sph.edu', 'e1m2m3a4t5e6a7c8', 2),
(7, 'Student John', 'john.student@sph.edu', 'j0h1n2s3t4u5d6', 3),
(8, 'Student Jane', 'jane.student@sph.edu', 'j1a2n3e4s5t6u7', 3),
(9, 'Student Mike', 'mike.student@sph.edu', 'm1i2k3e4s5t6u7', 3),
(10, 'Student Lily', 'lily.student@sph.edu', 'l1i2l3y4s5t6u7', 3),
(11, 'Student Adam', 'adam.student@sph.edu', 'a1d2a3m4s5t6u7', 3),
(12, 'Student Nora', 'nora.student@sph.edu', 'n1o2r3a4s5t6u7', 3),
(13, 'Student Zain', 'zain.student@sph.edu', 'z1a2i3n4s5t6u7', 3),
(14, 'Student Hina', 'hina.student@sph.edu', 'h1i2n3a4s5t6u7', 3),
(15, 'Student Omar', 'omar.student@sph.edu', 'o1m2a3r4s5t6u7', 3),
(16, 'Student Alia', 'alia.student@sph.edu', 'a1l2i3a4s5t6u7', 3);



INSERT INTO subjects (subject_id, subject_name, teacher_id) VALUES
(1, 'Mathematics', 2), (2, 'Physics', 3), (3, 'Chemistry', 6),
(4, 'English', 5), (5, 'Computer Science', 6),
(6, 'Biology', 4), (7, 'History', 2), (8, 'Geography', 3),
(9, 'Economics', 4), (10, 'Statistics', 5);

INSERT INTO exams (exam_id, exam_name, exam_date) VALUES
(1, 'Midterm', '2024-10-15'),
(2, 'Final', '2025-03-20');




INSERT INTO results (result_id, student_id, subject_id, exam_id, marks, grade, status) VALUES
(1, 7, 1, 1, 87, 'A', 'Pass'),
(2, 7, 2, 1, 75, 'B+', 'Pass'),
(3, 7, 3, 2, 68, 'B', 'Pass'),
(4, 8, 1, 1, 91, 'A', 'Pass'),
(5, 8, 2, 2, 55, 'C+', 'Pass'),
(6, 8, 3, 1, 64, 'B-', 'Pass'),
(7, 9, 2, 1, 48, 'D', 'Pass'),
(8, 9, 4, 2, 33, 'F', 'Fail'),
(9, 10, 3, 1, 72, 'B+', 'Pass'),
(10, 10, 1, 2, 88, 'A', 'Pass'),
(11, 11, 4, 1, 69, 'B', 'Pass'),
(12, 11, 2, 2, 74, 'B+', 'Pass'),
(13, 12, 1, 1, 42, 'C-', 'Pass'),
(14, 12, 3, 2, 57, 'C+', 'Pass'),
(15, 13, 5, 1, 39, 'D', 'Pass'),
(16, 13, 1, 2, 28, 'F', 'Fail'),
(17, 14, 2, 1, 90, 'A', 'Pass'),
(18, 14, 3, 2, 84, 'A-', 'Pass'),
(19, 15, 1, 1, 63, 'B-', 'Pass'),
(20, 15, 4, 2, 69, 'B', 'Pass'),
(21, 16, 5, 1, 92, 'A', 'Pass'),
(22, 16, 2, 2, 85, 'A-', 'Pass'),
(23, 17, 3, 1, 79, 'B+', 'Pass'),
(24, 17, 4, 2, 88, 'A', 'Pass'),
(25, 18, 1, 1, 67, 'B', 'Pass'),
(26, 18, 2, 2, 73, 'B+', 'Pass'),
(27, 19, 3, 1, 45, 'D+', 'Pass'),
(28, 19, 5, 2, 36, 'F', 'Fail'),
(29, 20, 1, 1, 82, 'A-', 'Pass'),
(30, 20, 4, 2, 76, 'B+', 'Pass'),
(31, 21, 5, 1, 58, 'C+', 'Pass'),
(32, 21, 2, 2, 61, 'B-', 'Pass'),
(33, 22, 3, 1, 74, 'B+', 'Pass'),
(34, 22, 1, 2, 69, 'B', 'Pass');



INSERT INTO users (user_id, username, email, password, role_id)
VALUES (26, 'New Student', 'newstudent@example.com', 'hash_pass', 3);




SELECT u.username, s.subject_name, e.exam_name, r.marks, r.grade, r.status
FROM results r
JOIN users u ON r.student_id = u.user_id
JOIN subjects s ON r.subject_id = s.subject_id
JOIN exams e ON r.exam_id = e.exam_id
WHERE u.role_id = 3;


SELECT student_id,
       ROUND(SUM(
         CASE grade
           WHEN 'A' THEN 4.0
           WHEN 'B+' THEN 3.5
           WHEN 'B' THEN 3.0
           WHEN 'C' THEN 2.0
           WHEN 'F' THEN 0
         END) / COUNT(*), 2) AS GPA
FROM results
GROUP BY student_id;




UPDATE results
SET marks = 77.5, grade = 'B+', status = 'Pass'
WHERE result_id = 1;




DELETE FROM subjects WHERE subject_id = 11;




SELECT u.username AS student_name, s.subject_name, e.exam_name, r.marks, r.grade, r.status
FROM results r
JOIN users u ON r.student_id = u.user_id
JOIN subjects s ON r.subject_id = s.subject_id
JOIN exams e ON r.exam_id = e.exam_id
WHERE u.user_id = 3;




SELECT student_id, 
       ROUND(AVG(marks), 2) AS GPA 
FROM results 
WHERE student_id = 3 
GROUP BY student_id;




UPDATE subjects 
SET teacher_id = 2 
WHERE subject_id = 2;




UPDATE results
SET marks = 90.0, grade = 'A+'
WHERE result_id = 1;




UPDATE results
SET status = 'Approved'
WHERE result_id = 1;



INSERT INTO users (user_id, username, email, password, role_id) VALUES
(17, 'Student Sara', 'sara.student@sph.edu', 's1a2r3a4s5t6u7', 3),
(18, 'Student Usman', 'usman.student@sph.edu', 'u1s2m3a4n5t6u7', 3),
(19, 'Student Reema', 'reema.student@sph.edu', 'r1e2e3m4a5s6t7u', 3),
(20, 'Student Bilal', 'bilal.student@sph.edu', 'b1i2l3a4l5s6t7u', 3),
(21, 'Student Farah', 'farah.student@sph.edu', 'f1a2r3a4h5s6t7u', 3),
(22, 'Student Daniyal', 'dani.student@sph.edu', 'd1a2n3i4s5t6u7', 3);








ALTER TABLE exams
MODIFY COLUMN exam_id INT AUTO_INCREMENT;

ALTER TABLE results
ADD COLUMN score INT DEFAULT NULL; -- Or DECIMAL(5,2)

ALTER TABLE results
ADD COLUMN submission_date DATETIME DEFAULT NULL; -- Or TIMESTAMP

CREATE TABLE questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    question_text TEXT NOT NULL,
    question_type VARCHAR(50) NOT NULL, -- e.g., 'MCQ', 'True/False', 'Short Answer'
    options JSON, -- Store options for MCQ as JSON string (e.g., '["Option A", "Option B", "Option C"]')
    correct_answer VARCHAR(255) NOT NULL,
    FOREIGN KEY (exam_id) REFERENCES exams(exam_id) ON DELETE CASCADE
);

CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE teacher_subjects (
    teacher_id INT NOT NULL,
    subject_id INT NOT NULL,
    PRIMARY KEY (teacher_id, subject_id),
    FOREIGN KEY (teacher_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE
);

-- If adding subject_id to existing exams table:
ALTER TABLE exams
ADD COLUMN subject_id INT NULL; -- Can be NULL if an exam isn't tied to a specific subject yet
-- Then, add foreign key constraint if subject_id is always present
-- ALTER TABLE exams ADD CONSTRAINT fk_exam_subject FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE SET NULL;


DELETE FROM exams WHERE exam_id = 0;
ALTER TABLE exams AUTO_INCREMENT = 1;


ALTER TABLE exams
MODIFY COLUMN exam_id INT NOT NULL AUTO_INCREMENT;


INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(1, 'What is 2 + 2?', 'MCQ', '["3","4","5","6"]', '4'),
(1, 'Is the Earth flat?', 'True/False', NULL, 'False'), 
(1, 'Solve for x: x + 5 = 10', 'Short Answer', NULL, '5');

INSERT INTO exams (exam_name, subject_id, exam_date) VALUES 
('Algebra Midterm', 1, '2025-06-15'),
('Biology Final', 2, '2025-06-20'), 
('Calculus Quiz', 1, '2025-06-01');

ALTER TABLE subjects MODIFY subject_id INT AUTO_INCREMENT ;

INSERT INTO subjects (subject_name) VALUES ('Management'), ('Data Base'), ('OOP');

INSERT INTO teacher_subjects (teacher_id, subject_id) 
VALUES (1, 1), (2, 3), (1, 2);


-- 3rd Term
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(1, 'What is the capital of France?', 'MCQ', '["London","Berlin","Paris","Rome"]', 'Paris'),
(1, 'Water boils at 100°C?', 'True/False', NULL, 'True'),
(1, 'Who wrote Hamlet?', 'Short Answer', NULL, 'Shakespeare'),
(1, 'Which planet is known as the Red Planet?', 'MCQ', '["Earth","Mars","Jupiter","Venus"]', 'Mars'),
(1, 'Photosynthesis requires sunlight?', 'True/False', NULL, 'True'),
(1, '2 x 3 = ?', 'Short Answer', NULL, '6'),
(1, 'Largest mammal on Earth?', 'MCQ', '["Elephant","Whale","Giraffe","Rhino"]', 'Whale'),
(1, 'Can humans breathe underwater unaided?', 'True/False', NULL, 'False'),
(1, 'Solve for x: x - 3 = 7', 'Short Answer', NULL, '10'),
(1, 'Square root of 49?', 'Short Answer', NULL, '7');

-- Algebra Midterm
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(2, 'Simplify: 2(x + 3)', 'Short Answer', NULL, '2x + 6'),
(2, 'What is the value of x in 3x = 12?', 'Short Answer', NULL, '4'),
(2, 'Which is a linear equation?', 'MCQ', '["x^2 + 1", "3x + 2", "sin(x)", "log(x)"]', '3x + 2'),
(2, 'Factor: x^2 - 9', 'Short Answer', NULL, '(x - 3)(x + 3)'),
(2, 'True or False: All linear equations form straight lines.', 'True/False', NULL, 'True'),
(2, 'Find slope: y = 2x + 5', 'Short Answer', NULL, '2'),
(2, 'Roots of x^2 = 16?', 'Short Answer', NULL, '±4'),
(2, 'What is x in x/5 = 10?', 'Short Answer', NULL, '50'),
(2, 'Which is not a polynomial?', 'MCQ', '["x^2 + 2", "x + 1", "√x", "2x^3"]', '√x'),
(2, 'Is x = 5 a solution to x + 3 = 8?', 'True/False', NULL, 'True');

-- Biology Final
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(3, 'What is the powerhouse of the cell?', 'MCQ', '["Nucleus","Mitochondria","Ribosome","Chloroplast"]', 'Mitochondria'),
(3, 'Humans have 46 chromosomes?', 'True/False', NULL, 'True'),
(3, 'What carries genetic information?', 'Short Answer', NULL, 'DNA'),
(3, 'Organ that pumps blood?', 'Short Answer', NULL, 'Heart'),
(3, 'Function of red blood cells?', 'Short Answer', NULL, 'Carry oxygen'),
(3, 'Photosynthesis occurs in?', 'MCQ', '["Mitochondria","Chloroplast","Nucleus","Cytoplasm"]', 'Chloroplast'),
(3, 'Are viruses living organisms?', 'True/False', NULL, 'False'),
(3, 'How many bones in adult human?', 'Short Answer', NULL, '206'),
(3, 'Which vitamin is produced by sunlight?', 'Short Answer', NULL, 'Vitamin D'),
(3, 'Organisms that make their own food?', 'Short Answer', NULL, 'Autotrophs');

-- Calculus Quiz
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(4, 'Derivative of x^2?', 'Short Answer', NULL, '2x'),
(4, 'Integral of 1/x?', 'Short Answer', NULL, 'ln|x| + C'),
(4, 'Is derivative the same as slope?', 'True/False', NULL, 'True'),
(4, 'Limit of (1/x) as x approaches 0?', 'MCQ', '["0","Infinity","Does not exist","1"]', 'Does not exist'),
(4, 'Derivative of sin(x)?', 'Short Answer', NULL, 'cos(x)'),
(4, 'What is the rate of change?', 'Short Answer', NULL, 'Derivative'),
(4, 'Integral of x?', 'Short Answer', NULL, 'x^2/2 + C'),
(4, 'What is d/dx of e^x?', 'Short Answer', NULL, 'e^x'),
(4, 'Is ∫ a reverse process of d/dx?', 'True/False', NULL, 'True'),
(4, 'Slope of tangent to y = x^2 at x = 3?', 'Short Answer', NULL, '6');

-- Final
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(5, 'Capital of Japan?', 'Short Answer', NULL, 'Tokyo'),
(5, '5 + 5 = ?', 'Short Answer', NULL, '10'),
(5, 'Water is made of?', 'MCQ', '["H2O","CO2","O2","NaCl"]', 'H2O'),
(5, 'Is 10 > 9?', 'True/False', NULL, 'True'),
(5, 'Who discovered gravity?', 'Short Answer', NULL, 'Newton'),
(5, 'Which planet has rings?', 'MCQ', '["Earth","Mars","Saturn","Venus"]', 'Saturn'),
(5, 'True or False: Plants make oxygen.', 'True/False', NULL, 'True'),
(5, 'How many legs does a spider have?', 'Short Answer', NULL, '8'),
(5, 'Square of 5?', 'Short Answer', NULL, '25'),
(5, 'Language spoken in Brazil?', 'Short Answer', NULL, 'Portuguese');

-- Midterm
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(6, 'Which number is even?', 'MCQ', '["3","5","4","7"]', '4'),
(6, 'Do birds fly?', 'True/False', NULL, 'True'),
(6, 'Who painted Mona Lisa?', 'Short Answer', NULL, 'Leonardo da Vinci'),
(6, 'How many hours in a day?', 'Short Answer', NULL, '24'),
(6, 'Which is a fruit?', 'MCQ', '["Potato","Carrot","Apple","Onion"]', 'Apple'),
(6, 'Can fire burn in space?', 'True/False', NULL, 'False'),
(6, 'Square root of 81?', 'Short Answer', NULL, '9'),
(6, 'Is water wet?', 'True/False', NULL, 'True'),
(6, 'First president of the USA?', 'Short Answer', NULL, 'George Washington'),
(6, 'Solve: 6x = 18', 'Short Answer', NULL, '3');

-- Practical
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(7, 'Connect a bulb to a battery. What happens?', 'Short Answer', NULL, 'It lights up'),
(7, 'What is Ohm’s law?', 'Short Answer', NULL, 'V = IR'),
(7, 'Do conductors allow current?', 'True/False', NULL, 'True'),
(7, 'What tool measures voltage?', 'Short Answer', NULL, 'Voltmeter'),
(7, 'Which is an insulator?', 'MCQ', '["Copper","Iron","Plastic","Silver"]', 'Plastic'),
(7, 'True or False: Wood conducts electricity.', 'True/False', NULL, 'False'),
(7, 'Define current.', 'Short Answer', NULL, 'Flow of electric charge'),
(7, 'Unit of resistance?', 'Short Answer', NULL, 'Ohm'),
(7, 'Use of a fuse?', 'Short Answer', NULL, 'Prevent overcurrent'),
(7, 'Device to open or close circuit?', 'Short Answer', NULL, 'Switch');

-- Quiz
INSERT INTO questions (exam_id, question_text, question_type, options, correct_answer) VALUES
(8, 'Color of the sky?', 'Short Answer', NULL, 'Blue'),
(8, 'Which animal barks?', 'MCQ', '["Cat","Dog","Cow","Bird"]', 'Dog'),
(8, 'Do fish live in water?', 'True/False', NULL, 'True'),
(8, 'How many fingers do humans have?', 'Short Answer', NULL, '10'),
(8, 'Shape with 3 sides?', 'Short Answer', NULL, 'Triangle'),
(8, 'Is snow cold?', 'True/False', NULL, 'True'),
(8, 'Which is not a fruit?', 'MCQ', '["Banana","Tomato","Apple","Potato"]', 'Potato'),
(8, 'How many wheels on a car?', 'Short Answer', NULL, '4'),
(8, 'Animal that gives us milk?', 'Short Answer', NULL, 'Cow'),
(8, 'What is H2O?', 'Short Answer', NULL, 'Water');


CREATE TABLE exam_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_name VARCHAR(100),
    exam_id INT NOT NULL,
    score FLOAT,
    total_marks FLOAT
);


Alter Table exam_results add constraint FK_STUDENT_id foreign key (exam_id) references  exams (exam_id);


SELECT r.result_id, u.username AS student_name, s.subject_name, e.exam_name,
       r.marks, r.grade, r.status, r.submission_date
FROM results r
JOIN users u ON r.student_id = u.user_id
JOIN subjects s ON r.subject_id = s.subject_id
JOIN exams e ON r.exam_id = e.exam_id
ORDER BY r.submission_date DESC;


SELECT COUNT(*) AS total_results FROM results;


SELECT status, COUNT(*) AS total FROM results GROUP BY status;


SELECT status, COUNT(*) AS count_by_status FROM results GROUP BY status;


SELECT student_id,
       ROUND(AVG(
         CASE grade
           WHEN 'A+' THEN 4.3
           WHEN 'A' THEN 4.0
           WHEN 'A-' THEN 3.7
           WHEN 'B+' THEN 3.3
           WHEN 'B' THEN 3.0
           WHEN 'B-' THEN 2.7
           WHEN 'C+' THEN 2.3
           WHEN 'C' THEN 2.0
           WHEN 'C-' THEN 1.7
           WHEN 'D' THEN 1.0
           WHEN 'F' THEN 0
           ELSE NULL
         END
       ), 2) AS GPA
FROM results
GROUP BY student_id;


UPDATE results SET status = 'Approved' WHERE result_id = 5;


INSERT INTO results (result_id, student_id, subject_id, exam_id, marks, grade, status)
VALUES (35, 23, 2, 1, 81, 'A-', 'Pass');


SELECT * FROM roles;


SELECT * FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Student');


SELECT 
    r.result_id,
    u.username AS student_name,
    s.subject_name,
    e.exam_name,
    r.marks,
    r.grade,
    r.status,
    r.submission_date
FROM results r
JOIN users u ON r.student_id = u.user_id
JOIN subjects s ON r.subject_id = s.subject_id
JOIN exams e ON r.exam_id = e.exam_id
WHERE u.role_id = 3 -- This ensures only students, not teachers/admins
ORDER BY r.student_id, r.exam_id, r.subject_id;


SELECT 
    u.user_id,
    u.username AS student_name,
    s.subject_name,
    e.exam_name,
    r.marks,
    r.grade,
    r.status,
    r.submission_date
FROM users u
LEFT JOIN results r ON u.user_id = r.student_id
LEFT JOIN subjects s ON r.subject_id = s.subject_id
LEFT JOIN exams e ON r.exam_id = e.exam_id
WHERE u.role_id = 3
ORDER BY u.user_id, e.exam_id;

CREATE TABLE student_answers (
    answer_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    exam_id INT,
    question_id INT,
    selected_option CHAR(1),
    submission_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id),
    FOREIGN KEY (exam_id) REFERENCES exams(exam_id),
    FOREIGN KEY (question_id) REFERENCES questions(question_id)
);


INSERT INTO results (
    student_id,
    subject_id,
    exam_id,
    marks,
    grade,
    status,
    score,
    submission_date
) VALUES (
    2,              -- student_id
    1,              -- subject_id
    3,              -- exam_id
    85,             -- marks
    'A',            -- grade
    'Passed',       -- status
    85.00,          -- score (e.g., can be same as marks or GPA scaled)
    NOW()           -- submission_date
);


ALTER TABLE results MODIFY result_id INT AUTO_INCREMENT;


-- Student 1 results
INSERT INTO results (student_id, subject_id, exam_id, marks, grade, status, score, submission_date)
VALUES
(1, 1, 1, 88, 'A', 'Passed', 88.00, NOW()),
(1, 2, 2, 76, 'B+', 'Passed', 76.00, NOW());

-- Student 2 results
INSERT INTO results (student_id, subject_id, exam_id, marks, grade, status, score, submission_date)
VALUES
(2, 1, 1, 65, 'C+', 'Passed', 65.00, NOW()),
(2, 3, 3, 90, 'A', 'Passed', 90.00, NOW());

-- Student 3 results
INSERT INTO results (student_id, subject_id, exam_id, marks, grade, status, score, submission_date)
VALUES
(3, 2, 2, 59, 'D', 'Passed', 59.00, NOW()),
(3, 3, 3, 72, 'B', 'Passed', 72.00, NOW());

-- Student 4 results
INSERT INTO results (student_id, subject_id, exam_id, marks, grade, status, score, submission_date)
VALUES
(4, 1, 1, 45, 'F', 'Failed', 45.00, NOW());


INSERT INTO exam_results (student_name, exam_id, score, total_marks)
VALUES
('Ayesha Khan', 1, 88.00, 100.00),
('Ali Raza', 1, 76.00, 100.00),
('Hina Shah', 2, 92.50, 100.00),
('Zain Malik', 2, 67.00, 100.00),
('Fatima Noor', 3, 81.25, 100.00);

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(255) NOT NULL,
    email_contact VARCHAR(255) NOT NULL
);


INSERT INTO settings (site_name, email_contact) 
VALUES ('Result Management System', 'f2023266580@umt.edu.pk');


INSERT INTO student_classes (student_id, subject_id)
VALUES
(1, 1),   -- Mathematics
(2, 1),   -- Mathematics
(3, 2),   -- Physics
(4, 3),   -- Chemistry
(5, 1),   -- Mathematics
(6, 2),   -- Physics
(7, 4),   -- English
(8, 5),   -- Computer Science
(9, 3),   -- Chemistry
(10, 4);  -- English


CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    class VARCHAR(50)
);


INSERT INTO students (student_name, email, password, class)
VALUES
('Ali Khan', 'ali.khan@example.com', 'pass123', '10-A'),
('Ayesha Ahmed', 'ayesha.ahmed@example.com', 'pass123', '10-B'),
('Bilal Raza', 'bilal.raza@example.com', 'pass123', '10-A'),
('Zara Sheikh', 'zara.sheikh@example.com', 'pass123', '10-B'),
('Usman Tariq', 'usman.tariq@example.com', 'pass123', '10-C'),
('Hira Noor', 'hira.noor@example.com', 'pass123', '10-A'),
('Danish Qureshi', 'danish.qureshi@example.com', 'pass123', '10-C'),
('Sara Iqbal', 'sara.iqbal@example.com', 'pass123', '10-A'),
('Ahmed Faraz', 'ahmed.faraz@example.com', 'pass123', '10-B'),
('Mina Ali', 'mina.ali@example.com', 'pass123', '10-C');


SELECT student_id FROM students;


SELECT * FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Student');


SHOW CREATE TABLE users;


-- Check if Haris (user_id 23) is assigned to any subjects
SELECT ts.teacher_id, ts.subject_id, s.subject_name
FROM teacher_subjects ts
JOIN subjects s ON ts.subject_id = s.subject_id
WHERE ts.teacher_id = 23;


-- Create 'Mathematics' with subject_id 101 (if it doesn't exist)
INSERT INTO subjects (subject_id, subject_name) VALUES (101, 'Mathematics');
-- OR, if subject_id is AUTO_INCREMENT, just insert the name:
-- INSERT INTO subjects (subject_name) VALUES ('Mathematics');
-- Then get the auto-generated ID if you need to use it elsewhere.


INSERT INTO teacher_subjects (teacher_id, subject_id) VALUES (23, 101);


-- Get the subject_ids that Haris teaches (e.g., from the previous query result)
-- For example, if Haris teaches subjects 101 and 102.

-- Check if any students are assigned to these subjects
SELECT sc.student_id, sc.subject_id, u.username AS student_name, s.subject_name
FROM student_classes sc
JOIN users u ON sc.student_id = u.user_id
JOIN subjects s ON sc.subject_id = s.subject_id
WHERE sc.subject_id IN (101, 102); -- Replace with the actual subject_ids Haris teaches



SELECT subject_id FROM subjects WHERE subject_name = 'Mathematics';


SELECT user_id, username FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Student');



SELECT
    ts.teacher_id,
    u_teacher.username AS teacher_username,
    s.subject_id,
    s.subject_name
FROM
    teacher_subjects ts
JOIN
    users u_teacher ON ts.teacher_id = u_teacher.user_id
JOIN
    subjects s ON ts.subject_id = s.subject_id
WHERE
    ts.teacher_id = 23 AND ts.subject_id = 101;


CREATE TABLE options (
    option_id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text TEXT NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0, -- 1 for correct, 0 for incorrect
    FOREIGN KEY (question_id) REFERENCES questions(question_id) ON DELETE CASCADE
);



SELECT e.exam_id, e.exam_name, e.exam_date 
FROM exams e
WHERE e.exam_date >= CURDATE() 
AND e.exam_id NOT IN (
    SELECT exam_id FROM results WHERE student_id = 1
)
ORDER BY e.exam_date ASC



SELECT q.* FROM questions q
WHERE q.exam_id = 1
ORDER BY RAND()


ALTER TABLE questions ADD marks INT DEFAULT 1;


-- Assign subjects to exams with NULL subject_id

UPDATE exams SET subject_id = 3 WHERE exam_id = 2; -- Final → Chemistry
UPDATE exams SET subject_id = 4 WHERE exam_id = 3; -- Quiz → Physics
UPDATE exams SET subject_id = 2 WHERE exam_id = 4; -- 3rd Term → Biology
UPDATE exams SET subject_id = 1 WHERE exam_id = 5; -- Practical → Mathematics



-- Assign valid subject IDs to exams with NULL subject_id

UPDATE exams SET subject_id = 1 WHERE exam_id = 2; -- Final → Mathematics
UPDATE exams SET subject_id = 1 WHERE exam_id = 1; -- Midterm → Mathematics
UPDATE exams SET subject_id = 1 WHERE exam_id = 5; -- Practical → Mathematics



-- Insert sample questions into the questions table
INSERT INTO questions (question_id, exam_id, question_text, question_type, options, correct_answer, marks)
VALUES
(1, 1, 'What is 2 + 2?', 'Multiple Choice', '["A) 3", "B) 4", "C) 5", "D) 6"]', 'B', 5),  -- Question 1 for Exam 1
(89, 1, 'What is the chemical symbol for water?', 'Multiple Choice', '["A) CO2", "B) O2", "C) H2O", "D) N2"]', 'C', 5),  -- Question 2 for Exam 1
(91, 4, 'Who developed the theory of relativity?', 'Multiple Choice', '["A) Einstein", "B) Newton", "C) Galileo", "D) Curie"]', 'A', 10);  -- Question 1 for Exam 2


-- Insert corresponding sample answers into the student_answers table
INSERT INTO student_answers (student_id, exam_id, question_id, selected_option, submission_time)
VALUES
(1, 1, 1, 'B', '2025-06-01 10:00:00'),     -- Student 1 answers Q1 of Exam 1
(1, 1, 89, 'C', '2025-06-01 10:05:00'),    -- Student 1 answers Q2 of Exam 1
(2, 1, 1, 'A', '2025-06-01 10:10:00'),     -- Student 2 answers Q1 of Exam 1
(2, 1, 89, 'D', '2025-06-01 10:15:00'),    -- Student 2 answers Q2 of Exam 1
(1, 4, 91, 'A', '2025-06-05 09:30:00'),    -- Student 1 answers Q1 of Exam 4
(3, 4, 91, 'B', '2025-06-05 09:35:00');    -- Student 3 answers Q1 of Exam 4


-- Options for Question ID 1
INSERT INTO options (question_id, option_text, is_correct) VALUES
(1, 'A) 3', 0),
(1, 'B) 4', 1),
(1, 'C) 5', 0),
(1, 'D) 6', 0);

-- Options for Question ID 89
INSERT INTO options (question_id, option_text, is_correct) VALUES
(89, 'A) CO2', 0),
(89, 'B) O2', 0),
(89, 'C) H2O', 1),
(89, 'D) N2', 0);

-- Options for Question ID 91
INSERT INTO options (question_id, option_text, is_correct) VALUES
(91, 'A) Einstein', 1),
(91, 'B) Newton', 0),
(91, 'C) Galileo', 0),
(91, 'D) Curie', 0);



SELECT u.username AS student_name, s.subject_name, e.exam_name, e.exam_date, r.score, r.status, r.submission_date
    FROM results r
    JOIN users u ON r.student_id = u.user_id
    JOIN exams e ON r.exam_id = e.exam_id
    JOIN subjects s ON e.subject_id = s.subject_id
    JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
    WHERE ts.teacher_id = 1
    ORDER BY u.username ASC, s.subject_name ASC, e.exam_date DESC



SELECT u.username, s.subject_name, e.exam_name, r.score
FROM results r
JOIN users u ON r.student_id = u.user_id
JOIN exams e ON r.exam_id = e.exam_id
JOIN subjects s ON e.subject_id = s.subject_id
JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
WHERE ts.teacher_id = 1;



SELECT * FROM teacher_subjects WHERE teacher_id = 1; -- Replace 1 with your teacher's ID



SELECT u.username, s.subject_name
FROM users u
JOIN student_classes sc ON u.user_id = sc.student_id
JOIN subjects s ON s.subject_id = sc.subject_id
WHERE s.subject_id IN (
    SELECT subject_id FROM teacher_subjects WHERE teacher_id = 1
);



SELECT u.username, s.subject_name
FROM users u
JOIN student_classes sc ON u.user_id = sc.student_id
JOIN subjects s ON s.subject_id = sc.subject_id
WHERE s.subject_id IN (
    SELECT subject_id FROM teacher_subjects WHERE teacher_id = 1
);



SELECT * FROM exams WHERE subject_id IN (
    SELECT subject_id FROM teacher_subjects WHERE teacher_id = 1
);




INSERT INTO student_classes (student_id, subject_id)
VALUES (7, 2); -- Replace with real student_id and subject_id


ALTER TABLE options
ADD CONSTRAINT fk_question_id
FOREIGN KEY (question_id) REFERENCES questions(question_id)
ON DELETE CASCADE;



SELECT 
    question_id, 
    exam_id, 
    question_text, 
    question_type, 
    options, 
    correct_answer, 
    marks 
FROM 
    questions
ORDER BY 
    question_id ASC;



ALTER TABLE users MODIFY user_id INT AUTO_INCREMENT;


SELECT s.subject_id, s.subject_name
FROM subjects s
JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
WHERE ts.teacher_id = 23  -- Replace 23 with the actual teacher's user_id
ORDER BY s.subject_name ASC;



SELECT r.result_id,
       u.username AS student_name,
       e.exam_name,
       e.exam_date,
       r.score,
       r.status,
       r.submission_date,
       s.subject_name
FROM results r
JOIN users u ON r.student_id = u.user_id
JOIN exams e ON r.exam_id = e.exam_id
JOIN subjects s ON e.subject_id = s.subject_id
JOIN teacher_subjects ts ON s.subject_id = ts.subject_id
WHERE ts.teacher_id = 23  -- Replace 23 with the actual teacher's user_id
ORDER BY s.subject_name, r.submission_date DESC;



DELETE FROM results
WHERE result_id IN (51, 56, 35, 86, 80, 76, 48, 83, 54, 85, 47, 50, 55, 52, 74, 78, 87, 82, 53, 84, 49);


DELETE FROM results
WHERE result_id IN (
    71, 60, 43, 62, 75, 89, 77, 68, 59, 67, 63, 73, 64
);


DELETE FROM results
WHERE result_id IN (
    99,70,98,97
);


DELETE FROM questions
WHERE question_id IN (
   103
);


DELETE FROM results
WHERE result_id IN (
   103,105,44,101,102,104,100
);



-- Insert exams for each subject
INSERT INTO exams (exam_id, exam_name, exam_date, subject_id) VALUES
(14, 'English', '2025-06-15', 4),    -- English
(15, 'General Science', '2025-06-16', 8),      -- General Science
(16, 'Management', '2025-06-17', 11),   -- Management
(17, 'Data Base', '2025-06-18', 12);     -- Database



INSERT INTO questions (question_id, exam_id, question_text, question_type, options, correct_answer, marks) VALUES
(301, 14, 'Who is the author of "Pride and Prejudice"?', 'Multiple Choice', NULL, 'A', 5),
(302, 14, 'Is "run" a noun?', 'True/False', NULL, 'False', 5),
(303, 14, 'Which is a synonym for "happy"?', 'Multiple Choice', NULL, 'C', 5),
(304, 14, 'Spell the plural form of "child".', 'Short Answer', NULL, 'children', 5),
(305, 14, 'Is "He goes to school" in present tense?', 'True/False', NULL, 'True', 5),
(306, 14, 'Choose the adjective: "She wore a beautiful dress."', 'Short Answer', NULL, 'beautiful', 5),
(307, 14, 'Identify the verb: "Birds fly in the sky."', 'Short Answer', NULL, 'fly', 5),
(308, 14, 'Complete the sentence: "The sun ___ in the east."', 'Short Answer', NULL, 'rises', 5),
(309, 14, 'Select the preposition: "The book is on the table."', 'Short Answer', NULL, 'on', 5),
(310, 14, 'Which of these is a proper noun?', 'Multiple Choice', NULL, 'C', 5);




INSERT INTO options (question_id, option_text, is_correct) VALUES
(301, 'A) Jane Austen', 1),
(301, 'B) Emily Brontë', 0),
(301, 'C) Charles Dickens', 0),
(301, 'D) Mark Twain', 0),

(303, 'A) Angry', 0),
(303, 'B) Sad', 0),
(303, 'C) Joyful', 1),
(303, 'D) Scared', 0),

(310, 'A) table', 0),
(310, 'B) car', 0),
(310, 'C) London', 1),
(310, 'D) pen', 0);



-- Student 1 answers
INSERT INTO student_answers (student_id, exam_id, question_id, selected_option, submission_time) VALUES
(1, 14, 301, 'A', '2025-06-15 09:01:00'),
(1, 14, 302, 'False', '2025-06-15 09:02:00'),
(1, 14, 303, 'C', '2025-06-15 09:03:00'),
(1, 14, 304, 'children', '2025-06-15 09:04:00'),
(1, 14, 305, 'True', '2025-06-15 09:05:00'),
(1, 14, 306, 'beautiful', '2025-06-15 09:06:00'),
(1, 14, 307, 'fly', '2025-06-15 09:07:00'),
(1, 14, 308, 'rises', '2025-06-15 09:08:00'),
(1, 14, 309, 'on', '2025-06-15 09:09:00'),
(1, 14, 310, 'C', '2025-06-15 09:10:00');

-- Student 2 answers
INSERT INTO student_answers (student_id, exam_id, question_id, selected_option, submission_time) VALUES
(2, 14, 301, 'B', '2025-06-15 09:01:30'),
(2, 14, 302, 'True', '2025-06-15 09:02:30'),
(2, 14, 303, 'A', '2025-06-15 09:03:30'),
(2, 14, 304, 'childs', '2025-06-15 09:04:30'),
(2, 14, 305, 'True', '2025-06-15 09:05:30'),
(2, 14, 306, 'dress', '2025-06-15 09:06:30'),
(2, 14, 307, 'Birds', '2025-06-15 09:07:30'),
(2, 14, 308, 'sets', '2025-06-15 09:08:30'),
(2, 14, 309, 'in', '2025-06-15 09:09:30'),
(2, 14, 310, 'A', '2025-06-15 09:10:30');



INSERT INTO questions (question_id, exam_id, question_text, question_type, options, correct_answer, marks) VALUES
(401, 15, 'What is the boiling point of water?', 'Multiple Choice', '["A) 90°C", "B) 100°C", "C) 110°C", "D) 80°C"]', 'B', 5),
(402, 15, 'True or False: Humans have three lungs.', 'True/False', NULL, 'False', 2),
(403, 15, 'Which gas is essential for human respiration?', 'Multiple Choice', '["A) Nitrogen", "B) Carbon Dioxide", "C) Oxygen", "D) Hydrogen"]', 'C', 5),
(404, 15, 'The heart is an organ that pumps what?', 'Short Answer', NULL, 'blood', 3),
(405, 15, 'True or False: Water is made of two hydrogen atoms and one oxygen atom.', 'True/False', NULL, 'True', 2),
(406, 15, 'Which planet is known as the Red Planet?', 'Multiple Choice', '["A) Earth", "B) Mars", "C) Jupiter", "D) Venus"]', 'B', 5),
(407, 15, 'Photosynthesis occurs in which part of a plant?', 'Short Answer', NULL, 'leaves', 3),
(408, 15, 'Which part of the human body contains the brain?', 'Short Answer', NULL, 'skull', 2),
(409, 15, 'True or False: The sun is a star.', 'True/False', NULL, 'True', 2),
(410, 15, 'Which of the following is a mammal?', 'Multiple Choice', '["A) Shark", "B) Whale", "C) Crocodile", "D) Octopus"]', 'B', 5);



INSERT INTO questions (question_id, exam_id, question_text, question_type, options, correct_answer, marks) VALUES
(501, 16, 'Who is known as the father of modern management?', 'Multiple Choice', '["A) Peter Drucker", "B) Henry Fayol", "C) Taylor", "D) Max Weber"]', 'A', 5),
(502, 16, 'True or False: Planning is the first step in the management process.', 'True/False', NULL, 'True', 2),
(503, 16, 'What does SWOT stand for?', 'Short Answer', NULL, 'Strengths, Weaknesses, Opportunities, Threats', 5),
(504, 16, 'Which of the following is not a function of management?', 'Multiple Choice', '["A) Planning", "B) Organizing", "C) Designing", "D) Controlling"]', 'C', 5),
(505, 16, 'True or False: Leadership is part of the directing function.', 'True/False', NULL, 'True', 2),
(506, 16, 'Which level of management is responsible for long-term decisions?', 'Multiple Choice', '["A) Top", "B) Middle", "C) Lower", "D) Operational"]', 'A', 5),
(507, 16, 'Maslow’s theory relates to what?', 'Short Answer', NULL, 'motivation', 3),
(508, 16, 'True or False: Delegation means transferring responsibility without authority.', 'True/False', NULL, 'False', 2),
(509, 16, 'Which skill is most important at the top level of management?', 'Multiple Choice', '["A) Technical", "B) Human", "C) Conceptual", "D) Operational"]', 'C', 5),
(510, 16, 'Define span of control.', 'Short Answer', NULL, 'number of subordinates a manager can effectively manage', 5);



INSERT INTO questions (question_id, exam_id, question_text, question_type, options, correct_answer, marks) VALUES
(601, 17, 'Which command is used to remove a table in SQL?', 'Multiple Choice', '["A) DELETE", "B) REMOVE", "C) DROP", "D) TRUNCATE"]', 'C', 5),
(602, 17, 'True or False: SQL stands for Structured Query Language.', 'True/False', NULL, 'True', 2),
(603, 17, 'What does a foreign key do?', 'Short Answer', NULL, 'links one table to another', 5),
(604, 17, 'Which of the following is a DML command?', 'Multiple Choice', '["A) SELECT", "B) DROP", "C) CREATE", "D) ALTER"]', 'A', 5),
(605, 17, 'True or False: Primary keys must contain unique values.', 'True/False', NULL, 'True', 2),
(606, 17, 'Which normal form removes partial dependency?', 'Multiple Choice', '["A) 1NF", "B) 2NF", "C) 3NF", "D) BCNF"]', 'B', 5),
(607, 17, 'What is the purpose of the GROUP BY clause?', 'Short Answer', NULL, 'to group rows that have the same values', 4),
(608, 17, 'Which SQL clause filters records?', 'Multiple Choice', '["A) SELECT", "B) WHERE", "C) ORDER BY", "D) GROUP BY"]', 'B', 5),
(609, 17, 'True or False: TRUNCATE removes all rows but keeps the structure.', 'True/False', NULL, 'True', 2),
(610, 17, 'What is a composite key?', 'Short Answer', NULL, 'a primary key made of more than one column', 4);




-- Q401: Boiling point of water
INSERT INTO options (question_id, option_text, is_correct) VALUES
(401, 'A) 90°C', 0),
(401, 'B) 100°C', 1),
(401, 'C) 110°C', 0),
(401, 'D) 80°C', 0);

-- Q403: Gas essential for respiration
INSERT INTO options (question_id, option_text, is_correct) VALUES
(403, 'A) Nitrogen', 0),
(403, 'B) Carbon Dioxide', 0),
(403, 'C) Oxygen', 1),
(403, 'D) Hydrogen', 0);

-- Q406: Red Planet
INSERT INTO options (question_id, option_text, is_correct) VALUES
(406, 'A) Earth', 0),
(406, 'B) Mars', 1),
(406, 'C) Jupiter', 0),
(406, 'D) Venus', 0);

-- Q410: Mammal
INSERT INTO options (question_id, option_text, is_correct) VALUES
(410, 'A) Shark', 0),
(410, 'B) Whale', 1),
(410, 'C) Crocodile', 0),
(410, 'D) Octopus', 0);




-- Q501: Father of modern management
INSERT INTO options (question_id, option_text, is_correct) VALUES
(501, 'A) Peter Drucker', 1),
(501, 'B) Henry Fayol', 0),
(501, 'C) Taylor', 0),
(501, 'D) Max Weber', 0);

-- Q504: Not a function of management
INSERT INTO options (question_id, option_text, is_correct) VALUES
(504, 'A) Planning', 0),
(504, 'B) Organizing', 0),
(504, 'C) Designing', 1),
(504, 'D) Controlling', 0);

-- Q506: Level for long-term decisions
INSERT INTO options (question_id, option_text, is_correct) VALUES
(506, 'A) Top', 1),
(506, 'B) Middle', 0),
(506, 'C) Lower', 0),
(506, 'D) Operational', 0);

-- Q509: Important skill for top management
INSERT INTO options (question_id, option_text, is_correct) VALUES
(509, 'A) Technical', 0),
(509, 'B) Human', 0),
(509, 'C) Conceptual', 1),
(509, 'D) Operational', 0);




-- Q601: Command to remove a table
INSERT INTO options (question_id, option_text, is_correct) VALUES
(601, 'A) DELETE', 0),
(601, 'B) REMOVE', 0),
(601, 'C) DROP', 1),
(601, 'D) TRUNCATE', 0);

-- Q604: DML command
INSERT INTO options (question_id, option_text, is_correct) VALUES
(604, 'A) SELECT', 1),
(604, 'B) DROP', 0),
(604, 'C) CREATE', 0),
(604, 'D) ALTER', 0);

-- Q606: Normal form for partial dependency
INSERT INTO options (question_id, option_text, is_correct) VALUES
(606, 'A) 1NF', 0),
(606, 'B) 2NF', 1),
(606, 'C) 3NF', 0),
(606, 'D) BCNF', 0);

-- Q608: Clause to filter records
INSERT INTO options (question_id, option_text, is_correct) VALUES
(608, 'A) SELECT', 0),
(608, 'B) WHERE', 1),
(608, 'C) ORDER BY', 0),
(608, 'D) GROUP BY', 0);


SELECT exam_id, student_id, COUNT(*) as total
FROM results
GROUP BY exam_id, student_id
HAVING total > 1;


SELECT * FROM results
WHERE exam_id = 3 AND student_id = 2;


ALTER TABLE results ADD UNIQUE KEY exam_student_unique (exam_id, student_id);


SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME 
FROM information_schema.KEY_COLUMN_USAGE 
WHERE TABLE_NAME = 'results' 
  AND CONSTRAINT_SCHEMA = 'result_management_system_sph';


SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME 
FROM information_schema.KEY_COLUMN_USAGE 
WHERE TABLE_NAME = 'results' 
  AND CONSTRAINT_SCHEMA = 'result_management_system_sph'
  AND REFERENCED_TABLE_NAME IS NOT NULL;


ALTER TABLE results DROP FOREIGN KEY results_ibfk_3;

ALTER TABLE results DROP INDEX exam_student_unique;


