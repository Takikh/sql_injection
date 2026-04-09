DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL,
  password TEXT NOT NULL,
  email TEXT NOT NULL,
  ssn TEXT NOT NULL,
  role TEXT NOT NULL
);

INSERT INTO users (username, password, email, ssn, role) VALUES
('admin', 'password123', 'admin@university.local', '111-22-3333', 'admin'),
('nora', 'nora2026', 'nora@university.local', '222-33-4444', 'student'),
('sami', 'sami2026', 'sami@university.local', '333-44-5555', 'student'),
('teacher', 'teach2026', 'teacher@university.local', '444-55-6666', 'staff'),
('lab1', 'labpass1', 'lab1@university.local', '555-66-7777', 'assistant'),
('lab2', 'labpass2', 'lab2@university.local', '666-77-8888', 'assistant');
