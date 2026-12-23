SET NAMES utf8mb4;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE priorities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(40) NOT NULL UNIQUE,
    rank_order TINYINT UNSIGNED NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE statuses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE difficulties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE periods (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tags (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    category_id INT UNSIGNED NOT NULL,
    priority_id INT UNSIGNED NOT NULL,
    status_id INT UNSIGNED NOT NULL,
    difficulty_id INT UNSIGNED NULL,
    period_id INT UNSIGNED NULL,
    due_date DATE NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_task_category FOREIGN KEY (category_id) REFERENCES categories(id),
    CONSTRAINT fk_task_priority FOREIGN KEY (priority_id) REFERENCES priorities(id),
    CONSTRAINT fk_task_status FOREIGN KEY (status_id) REFERENCES statuses(id),
    CONSTRAINT fk_task_difficulty FOREIGN KEY (difficulty_id) REFERENCES difficulties(id),
    CONSTRAINT fk_task_period FOREIGN KEY (period_id) REFERENCES periods(id),
    INDEX idx_tasks_due_date (due_date),
    INDEX idx_tasks_status_due (status_id, due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE task_tags (
    task_id INT UNSIGNED NOT NULL,
    tag_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (task_id, tag_id),
    INDEX idx_task_tags_tag (tag_id, task_id),
    CONSTRAINT fk_task_tag_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    CONSTRAINT fk_task_tag_tag FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Required reference data; these are intentionally stable.
INSERT INTO categories (id,name) VALUES (1,'Studies'),(2,'Work'),(3,'Shopping'),(4,'Home'),(5,'Personal');
INSERT INTO priorities (id,name,rank_order) VALUES
(1,'Not Important',1),(2,'Less Important',2),(3,'Important',3),(4,'More Important',4),(5,'Very Important',5);
INSERT INTO statuses (id,code,name) VALUES
(1,'pending','Pending'),(2,'in_progress','In Progress'),(3,'completed','Completed'),(4,'cancelled','Cancelled');
INSERT INTO difficulties (id,name) VALUES
(1,'Very Easy'),(2,'Easy'),(3,'Moderate'),(4,'Hard'),(5,'Very Hard');
INSERT INTO periods (id,name) VALUES
(1,'5 minutes'),(2,'30 minutes'),(3,'1 hour'),(4,'Half a day'),(5,'1 day'),(6,'1 week'),(7,'1 month');
