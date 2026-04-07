CREATE DATABASE bracu_alumni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bracu_alumni;

CREATE TABLE User (
    User_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Department VARCHAR(50),
    LinkedIn_profile VARCHAR(255),
    password_hash VARCHAR(255) NOT NULL,
    user_type ENUM('student','alumni','authority') NOT NULL
);

CREATE TABLE Student (
    Student_ID INT PRIMARY KEY,
    semester VARCHAR(20) NOT NULL,
    FOREIGN KEY (Student_ID) REFERENCES User(User_ID) ON DELETE CASCADE
);

CREATE TABLE Alumni (
    Alumni_ID INT PRIMARY KEY,
    Student_ID INT,
    Current_work_place VARCHAR(100),
    graduation_year INT,
    FOREIGN KEY (Alumni_ID) REFERENCES User(User_ID) ON DELETE CASCADE,
    FOREIGN KEY (Student_ID) REFERENCES Student(Student_ID) ON DELETE SET NULL
);

CREATE TABLE Authority (
    Authority_ID INT AUTO_INCREMENT PRIMARY KEY,
    department VARCHAR(50) NOT NULL,
    User_ID INT UNIQUE,
    FOREIGN KEY (User_ID) REFERENCES User(User_ID) ON DELETE CASCADE
);

-- You can keep Mentor / Mentee tables if you want to mention them in the report,
-- but they are not used by the code anymore.

CREATE TABLE Events (
    Event_ID INT AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(150) NOT NULL,
    event_details TEXT,
    event_type VARCHAR(50),
    Authority_ID INT,
    event_status ENUM('active','postponed','cancelled') DEFAULT 'active',
    event_date DATETIME,
    FOREIGN KEY (Authority_ID) REFERENCES Authority(Authority_ID) ON DELETE SET NULL
);

CREATE TABLE Attend (
    Event_ID INT,
    User_ID INT,
    PRIMARY KEY (Event_ID, User_ID),
    FOREIGN KEY (Event_ID) REFERENCES Events(Event_ID) ON DELETE CASCADE,
    FOREIGN KEY (User_ID) REFERENCES User(User_ID) ON DELETE CASCADE
);

CREATE TABLE Tasks (
    Task_ID INT AUTO_INCREMENT PRIMARY KEY,
    Task_type VARCHAR(50),
    Mentor_ID INT,   -- stores User_ID of alumni mentor
    Mentee_ID INT,   -- stores User_ID of student mentee
    task_title VARCHAR(150),
    task_details TEXT,
    due_date DATE,
    status ENUM('assigned','submitted','evaluated') DEFAULT 'assigned'
);

CREATE TABLE Assessments (
    Assessment_code INT AUTO_INCREMENT PRIMARY KEY,
    assessment_type VARCHAR(50),
    assessment_results INT,
    feedback TEXT,
    Mentor_ID INT,
    Mentee_ID INT
);

CREATE TABLE Messages (
    Message_ID INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message_text TEXT NOT NULL,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES User(User_ID) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES User(User_ID) ON DELETE CASCADE
);

CREATE TABLE Enrollment (
    Enrollment_ID INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    alumni_id INT NOT NULL,
    status ENUM('pending','accepted','rejected') DEFAULT 'pending',
    requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES Student(Student_ID) ON DELETE CASCADE,
    FOREIGN KEY (alumni_id) REFERENCES Alumni(Alumni_ID) ON DELETE CASCADE
);

CREATE TABLE Posts (
    Post_ID INT AUTO_INCREMENT PRIMARY KEY,
    Alumni_ID INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Alumni_ID) REFERENCES Alumni(Alumni_ID) ON DELETE CASCADE
);

CREATE TABLE Comments (
    Comment_ID INT AUTO_INCREMENT PRIMARY KEY,
    Post_ID INT NOT NULL,
    User_ID INT NOT NULL,
    comment_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (Post_ID) REFERENCES Posts(Post_ID) ON DELETE CASCADE,
    FOREIGN KEY (User_ID) REFERENCES User(User_ID) ON DELETE CASCADE
);


USE bracu_alumni;

ALTER TABLE Assessments
  ADD COLUMN Assessment_code VARCHAR(50) NULL,
  ADD COLUMN grade VARCHAR(5) NULL,
  ADD COLUMN Task_ID INT NULL;
