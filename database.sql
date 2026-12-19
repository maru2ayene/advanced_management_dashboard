CREATE DATABASE IF NOT EXISTS advanced_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE advanced_dashboard;

CREATE TABLE roles (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(60) NOT NULL UNIQUE, description VARCHAR(255) NULL
) ENGINE=InnoDB;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL, email VARCHAR(160) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, role_id INT NOT NULL, status ENUM('Active','Suspended') DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, last_login DATETIME NULL,
 FOREIGN KEY (role_id) REFERENCES roles(id), INDEX(status), INDEX(created_at)
) ENGINE=InnoDB;
CREATE TABLE profiles (
 user_id INT PRIMARY KEY, phone VARCHAR(40), address VARCHAR(255), job_title VARCHAR(100),
 biography TEXT, avatar VARCHAR(255), website VARCHAR(255), FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE user_settings (
 user_id INT PRIMARY KEY, theme ENUM('light','dark') DEFAULT 'light', sidebar_style VARCHAR(30) DEFAULT 'expanded',
 preferences JSON NULL, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE departments (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE, description TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE employees (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, employee_code VARCHAR(40) UNIQUE, department_id INT NULL,
 designation VARCHAR(100), hire_date DATE NULL, phone VARCHAR(40), status ENUM('Active','On Leave','Inactive') DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
 FOREIGN KEY(department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE projects (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(160) NOT NULL, description TEXT, priority ENUM('Low','Medium','High','Urgent') DEFAULT 'Medium',
 status ENUM('Pending','In Progress','Completed','On Hold','Cancelled') DEFAULT 'Pending',
 progress TINYINT UNSIGNED DEFAULT 0, start_date DATE NULL, due_date DATE NULL, owner_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(owner_id) REFERENCES users(id), INDEX(status), INDEX(due_date)
) ENGINE=InnoDB;
CREATE TABLE project_members (
 project_id INT NOT NULL, user_id INT NOT NULL, PRIMARY KEY(project_id,user_id),
 FOREIGN KEY(project_id) REFERENCES projects(id) ON DELETE CASCADE, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE tasks (
 id INT AUTO_INCREMENT PRIMARY KEY, project_id INT NULL, title VARCHAR(180) NOT NULL, description TEXT,
 assigned_to INT NULL, created_by INT NOT NULL, status ENUM('To Do','In Progress','Review','Completed') DEFAULT 'To Do',
 priority ENUM('Low','Medium','High','Urgent') DEFAULT 'Medium', due_date DATE NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(project_id) REFERENCES projects(id) ON DELETE SET NULL,
 FOREIGN KEY(assigned_to) REFERENCES users(id) ON DELETE SET NULL, FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX(status), INDEX(due_date)
) ENGINE=InnoDB;
CREATE TABLE task_comments (
 id INT AUTO_INCREMENT PRIMARY KEY, task_id INT NOT NULL, user_id INT NOT NULL, comment TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(task_id) REFERENCES tasks(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE folders (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, parent_id INT NULL, owner_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(parent_id) REFERENCES folders(id) ON DELETE CASCADE,
 FOREIGN KEY(owner_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE files (
 id INT AUTO_INCREMENT PRIMARY KEY, folder_id INT NULL, owner_id INT NOT NULL, original_name VARCHAR(255) NOT NULL,
 stored_name VARCHAR(255) NOT NULL, mime_type VARCHAR(120), file_size BIGINT UNSIGNED, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(folder_id) REFERENCES folders(id) ON DELETE SET NULL, FOREIGN KEY(owner_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE notifications (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, title VARCHAR(180) NOT NULL, body TEXT,
 is_read TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE, INDEX(user_id,is_read)
) ENGINE=InnoDB;
CREATE TABLE conversations (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160), is_group TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE conversation_members (
 conversation_id INT NOT NULL, user_id INT NOT NULL, PRIMARY KEY(conversation_id,user_id),
 FOREIGN KEY(conversation_id) REFERENCES conversations(id) ON DELETE CASCADE, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE messages (
 id INT AUTO_INCREMENT PRIMARY KEY, conversation_id INT NOT NULL, sender_id INT NOT NULL, body TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
 FOREIGN KEY(sender_id) REFERENCES users(id), INDEX(conversation_id,created_at)
) ENGINE=InnoDB;
CREATE TABLE events (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL, description TEXT, starts_at DATETIME NOT NULL,
 ends_at DATETIME NULL, color VARCHAR(20) DEFAULT '#4f46e5', created_by INT NOT NULL,
 FOREIGN KEY(created_by) REFERENCES users(id), INDEX(starts_at)
) ENGINE=InnoDB;
CREATE TABLE transactions (
 id INT AUTO_INCREMENT PRIMARY KEY, type ENUM('Income','Expense') NOT NULL, category VARCHAR(100) NOT NULL,
 description VARCHAR(255), amount DECIMAL(12,2) NOT NULL, transaction_date DATE NOT NULL,
 created_by INT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(created_by) REFERENCES users(id), INDEX(transaction_date)
) ENGINE=InnoDB;
CREATE TABLE invoices (
 id INT AUTO_INCREMENT PRIMARY KEY, invoice_number VARCHAR(50) NOT NULL UNIQUE, client_name VARCHAR(160) NOT NULL,
 amount DECIMAL(12,2) NOT NULL, status ENUM('Draft','Sent','Paid','Overdue') DEFAULT 'Draft',
 issue_date DATE NOT NULL, due_date DATE NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE expenses (
 id INT AUTO_INCREMENT PRIMARY KEY, category VARCHAR(100) NOT NULL, description VARCHAR(255), amount DECIMAL(12,2) NOT NULL,
 expense_date DATE NOT NULL, created_by INT NOT NULL, FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE reports (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL, report_type VARCHAR(80) NOT NULL,
 generated_by INT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(generated_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE activity_logs (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, action VARCHAR(120) NOT NULL, details TEXT,
 ip_address VARCHAR(45), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL, INDEX(created_at)
) ENGINE=InnoDB;
CREATE TABLE support_tickets (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, subject VARCHAR(180) NOT NULL, message TEXT NOT NULL,
 status ENUM('Open','In Progress','Resolved','Closed') DEFAULT 'Open', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id), INDEX(status)
) ENGINE=InnoDB;
CREATE TABLE ticket_replies (
 id INT AUTO_INCREMENT PRIMARY KEY, ticket_id INT NOT NULL, user_id INT NOT NULL, reply TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT INTO roles(name,description) VALUES
('Super Administrator','Full system access'),('Administrator','Administrative access'),
('Manager','Manage teams and work'),('Editor','Create and update content'),
('Employee','Assigned work access'),('Viewer','Read-only access');

-- Demo account password is Admin@123. Change it immediately after first login.
INSERT INTO users(full_name,email,password_hash,role_id)
VALUES ('System Administrator','admin@example.com',
'$2y$12$hSo5agJBJfeGlk9bNz7MC.Qn/2KHaay6Rcnb.7x4z8znPAtewMC9a',1);
INSERT INTO profiles(user_id,job_title) VALUES (1,'System Administrator');
INSERT INTO user_settings(user_id) VALUES (1);
INSERT INTO departments(name,description) VALUES ('Administration','System administration'),('Technology','Technology and development'),('Finance','Financial operations');
