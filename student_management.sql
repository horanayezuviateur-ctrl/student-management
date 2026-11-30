

CREATE TABLE IF NOT EXISTS users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    role            ENUM('HR', 'registrar', 'HOD', 'lecturer', 'student') NOT NULL,
    profile_picture VARCHAR(255) NOT NULL DEFAULT 'default.png',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lecturers (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL UNIQUE,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    phone       VARCHAR(30)  NOT NULL,
    gender      ENUM('Male', 'Female', 'Other') NOT NULL,
    department  VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS students (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    user_id             INT NOT NULL UNIQUE,
    registration_number VARCHAR(50) NOT NULL UNIQUE,
    full_name           VARCHAR(100) NOT NULL,
    email               VARCHAR(100) NOT NULL UNIQUE,
    phone               VARCHAR(30)  NOT NULL,
    gender              ENUM('Male', 'Female', 'Other') NOT NULL,
    department          VARCHAR(100) NOT NULL,
    academic_year       VARCHAR(20)  NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS modules (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    module_code       VARCHAR(50) NOT NULL UNIQUE,
    module_name       VARCHAR(150) NOT NULL,
    credit            INT NOT NULL DEFAULT 0,
    module_description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS assignments (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    lecturer_id   INT NOT NULL,
    module_id     INT NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    UNIQUE KEY unique_assignment (lecturer_id, module_id, academic_year),
    FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (module_id)   REFERENCES modules(id)   ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS marks (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    student_id    INT NOT NULL,
    module_id     INT NOT NULL,
    lecturer_id   INT NOT NULL,
    marks         DECIMAL(5,2) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    UNIQUE KEY unique_mark (student_id, module_id, academic_year),
    FOREIGN KEY (student_id)  REFERENCES students(id)  ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (module_id)   REFERENCES modules(id)   ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (lecturer_id) REFERENCES lecturers(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO users (id, username, password, role, profile_picture) VALUES
(1, 'hr',        '$2y$10$TuSLnHjxLyYZzw8v2BBQxu6UFYFosQ/Affq70.W/WDa8FBdKGb7Ai', 'HR',        'default.png'),
(2, 'registrar', '$2y$10$TuSLnHjxLyYZzw8v2BBQxu6UFYFosQ/Affq70.W/WDa8FBdKGb7Ai', 'registrar', 'default.png'),
(3, 'hod',       '$2y$10$TuSLnHjxLyYZzw8v2BBQxu6UFYFosQ/Affq70.W/WDa8FBdKGb7Ai', 'HOD',       'default.png');

INSERT IGNORE INTO modules (id, module_code, module_name, credit, module_description) VALUES
(1, 'PHP201', 'Backend Development Using PHP', 4, 'Server-side PHP development with MySQL and dynamic web pages.'),
(2, 'NET301', 'Large Network Administration',  4, 'Planning, configuring and managing large computer networks.'),
(3, 'DB201',  'Database Development',          4, 'Database design, SQL queries and MySQL development.'),
(4, 'JAVA301','OOP Using Java',                4, 'Object-oriented programming concepts using Java.'),
(5, 'IP401',  'Configure IP Based Device',     3, 'IP addressing, subnetting and device configuration.');
