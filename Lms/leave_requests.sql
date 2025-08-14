CREATE TABLE leave_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50),
    leave_type VARCHAR(50),
    from_date DATE,
    to_date DATE,
    reason TEXT,
    status VARCHAR(20) DEFAULT 'Pending',
    applied_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO leave_requests (student_id, leave_type, from_date, to_date, reason)
VALUES ('1', 'Casual Leave', '2025-08-01', '2025-08-02', 'Personal work');
