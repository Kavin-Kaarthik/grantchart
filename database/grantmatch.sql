-- GrantMatch DB Schema
DROP DATABASE IF EXISTS grantmatch;
CREATE DATABASE grantmatch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE grantmatch;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','admin') DEFAULT 'student',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE student_profiles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  education VARCHAR(50),
  gender VARCHAR(20),
  community VARCHAR(50),
  religion VARCHAR(50),
  percentage DECIMAL(5,2),
  income DECIMAL(12,2),
  sports ENUM('Yes','No') DEFAULT 'No',
  disability ENUM('Yes','No') DEFAULT 'No',
  exservice ENUM('Yes','No') DEFAULT 'No',
  country VARCHAR(50) DEFAULT 'India',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE scholarships (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  provider VARCHAR(190),
  description TEXT,
  website VARCHAR(255),
  category VARCHAR(80),
  country VARCHAR(50) DEFAULT 'India',
  deadline DATE,
  image VARCHAR(255),
  status ENUM('active','inactive') DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE eligibility_rules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  scholarship_id INT NOT NULL,
  education TEXT, gender TEXT, community TEXT, religion TEXT,
  percentage TEXT, income TEXT, sports TEXT, disability TEXT,
  exservice TEXT, country TEXT, outcome TINYINT DEFAULT 1,
  FOREIGN KEY (scholarship_id) REFERENCES scholarships(id) ON DELETE CASCADE
);

CREATE TABLE bookmarks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  scholarship_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_bm (user_id, scholarship_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (scholarship_id) REFERENCES scholarships(id) ON DELETE CASCADE
);

-- Default admin (password: admin123)
INSERT INTO users (fullname, email, password, role) VALUES
('Administrator','admin@grantmatch.local','$2y$12$20oE7TcldoyYqYQZqbBdDuVwLozfGx62bjIP0wpqecx91pn4zDGXu','admin'),
('Demo Student','student@grantmatch.local','$2y$12$20oE7TcldoyYqYQZqbBdDuVwLozfGx62bjIP0wpqecx91pn4zDGXu','student');

INSERT INTO student_profiles (user_id, education, gender, community, religion, percentage, income, sports, disability, exservice, country) VALUES
(2,'Undergraduate','Female','OBC','Hindu',92,180000,'Yes','No','No','India');

-- Scholarships & rules
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('AAI Sports Scholarship Scheme in India 2022-23','Airports Authority of India','Official scholarship: AAI Sports Scholarship Scheme in India 2022-23. Provided by Airports Authority of India. Applicants are evaluated as per government eligibility norms.','https://www.aai.aero','Sports','India','2026-02-28','assets/images/schol1.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Postgraduate,Undergraduate','Female,Male','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('Abdul Kalam Technology Innovation National Fellowship','INAE / DST','Official scholarship: Abdul Kalam Technology Innovation National Fellowship. Provided by INAE / DST. Applicants are evaluated as per government eligibility norms.','https://inae.in','Research','India','2026-03-28','assets/images/schol2.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Doctrate,Postgraduate','Female,Male','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','No,Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('Dr. Ambedkar post matric Scholarship','Ministry of Social Justice','Official scholarship: Dr. Ambedkar post matric Scholarship. Provided by Ministry of Social Justice. Applicants are evaluated as per government eligibility norms.','https://socialjustice.gov.in','Community','India','2026-04-28','assets/images/schol3.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Postgraduate,Undergraduate','Female,Male','Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','Upto 1.5L','No,Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('Glow and lovely Career Foundation Scholarship','Glow and Lovely Careers','Official scholarship: Glow and lovely Career Foundation Scholarship. Provided by Glow and Lovely Careers. Applicants are evaluated as per government eligibility norms.','https://www.glowandlovelycareers.in','Merit','India','2026-05-28','assets/images/schol4.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Postgraduate,Undergraduate','Female','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Upto 1.5L','No,Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('INSPIRE Scholarship 2022-23 - Scholarship for Higher Education (SHE)','Department of Science & Technology','Official scholarship: INSPIRE Scholarship 2022-23 - Scholarship for Higher Education (SHE). Provided by Department of Science & Technology. Applicants are evaluated as per government eligibility norms.','https://online-inspire.gov.in','Science','India','2026-06-28','assets/images/schol5.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Undergraduate','Female,Male','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','No,Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('Indira Gandhi Scholarship for Single Girl Child UGC Scholarship for PG Programmes','UGC','Official scholarship: Indira Gandhi Scholarship for Single Girl Child UGC Scholarship for PG Programmes. Provided by UGC. Applicants are evaluated as per government eligibility norms.','https://www.ugc.gov.in','Girl Child','India','2026-07-28','assets/images/schol6.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Postgraduate','Female','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','No,Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('National Fellowship for Persons with Disabilities','Department of Empowerment of PwD','Official scholarship: National Fellowship for Persons with Disabilities. Provided by Department of Empowerment of PwD. Applicants are evaluated as per government eligibility norms.','https://disabilityaffairs.gov.in','Disability','India','2026-08-28','assets/images/schol7.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Doctrate,Postgraduate','Female,Male','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','No,Yes','Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('National Overseas Scholarship Scheme 2021-22','Ministry of Social Justice','Official scholarship: National Overseas Scholarship Scheme 2021-22. Provided by Ministry of Social Justice. Applicants are evaluated as per government eligibility norms.','https://nosmsje.gov.in','Overseas','India','2026-09-28','assets/images/schol8.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Doctrate,Postgraduate','Female,Male','Minority,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','No,Yes','No,Yes','No,Yes','Out',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('ONGC Sports Scholarship Scheme 2022-23','ONGC','Official scholarship: ONGC Sports Scholarship Scheme 2022-23. Provided by ONGC. Applicants are evaluated as per government eligibility norms.','https://www.ongcindia.com','Sports','India','2026-10-28','assets/images/schol9.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Postgraduate,Undergraduate','Female,Male','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','60-70,70-80,80-90,90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','Yes','No,Yes','No,Yes','In',1);
INSERT INTO scholarships (title,provider,description,website,category,country,deadline,image,status) VALUES ('Pragati Scholarship - AICTE-Scholarship Scheme to Girl Child','AICTE','Official scholarship: Pragati Scholarship - AICTE-Scholarship Scheme to Girl Child. Provided by AICTE. Applicants are evaluated as per government eligibility norms.','https://www.aicte-india.org','Girl Child','India','2026-11-28','assets/images/schol10.jpg','active');
INSERT INTO eligibility_rules (scholarship_id,education,gender,community,religion,percentage,income,sports,disability,exservice,country,outcome) VALUES (LAST_INSERT_ID(),'Undergraduate','Female','General,Minority,OBC,SC/ST','Chirstian,Hindu,Muslim,Others','90-100','1.5L to 3L,3L to 6L,Above 6L,Upto 1.5L','No,Yes','No,Yes','No,Yes','In',1);