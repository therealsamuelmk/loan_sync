CREATE DATABASE IF NOT EXISTS loan_sync;
USE loan_sync;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(15) NOT NULL UNIQUE,
    role ENUM('agent', 'admin') NOT NULL DEFAULT 'agent',
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_role (role)
);
INSERT INTO users(first_name,last_name,phone_number,role,password) VALUES
('Admin','Admin','0000000000','admin','1234');


CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(15) NOT NULL UNIQUE,
    nrc_number VARCHAR(20) NOT NULL UNIQUE,
    nrc_front VARCHAR(255) NOT NULL,
    nrc_back VARCHAR(255) NOT NULL,
    date_of_birth DATE NOT NULL,
    employment_status ENUM('employed', 'unemployed', 'business') NOT NULL DEFAULT 'employed',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE loan_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    duration_days INT NOT NULL,
    interest_percentage DECIMAL(5,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    agent_id INT NOT NULL,
    loan_plan_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    collateral_description VARCHAR(255),
    photo_url VARCHAR(255) NOT NULL,
    return_amount DECIMAL(12,2) NOT NULL,
    date_obtained DATE DEFAULT CURRENT_TIMESTAMP,
    return_date DATE,
    loan_status ENUM('pending', 'approved', 'rejected', 'completed','overdue') DEFAULT 'pending',
    last_updated DATE,

    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES users(id),
    FOREIGN KEY (loan_plan_id) REFERENCES loan_plans(id),

    INDEX idx_loan_status (loan_status),
    INDEX idx_customer_loan (customer_id)
);


CREATE TABLE collections (
    id INT AUTO_INCREMENT PRIMARY KEY,

    loan_id INT NOT NULL,
    agent_id INT NOT NULL,
    customer_id INT NOT NULL,

    amount_paid DECIMAL(12,2) NOT NULL,
    collection_mode ENUM('partial', 'full') NOT NULL DEFAULT 'full',

    feedback_text VARCHAR(255) NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Foreign Keys
    CONSTRAINT fk_collection_loan
        FOREIGN KEY (loan_id)
        REFERENCES loans(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_collection_agent
        FOREIGN KEY (agent_id)
        REFERENCES users(id),

    -- Indexes
    INDEX idx_collection_loan (loan_id),
    INDEX idx_collection_agent (agent_id),
    INDEX idx_collection_created (created_at)
);



CREATE TABLE portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
