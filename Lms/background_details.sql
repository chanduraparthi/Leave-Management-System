CREATE TABLE background_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    dob DATE,
    address TEXT,
    contact_no VARCHAR(15),
    parent_name VARCHAR(100),
    parent_contact VARCHAR(15),
    previous_school VARCHAR(150),
    hobbies TEXT,
    achievements TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
