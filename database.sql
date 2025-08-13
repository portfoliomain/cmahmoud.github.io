CREATE TABLE nutrition (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(255) NOT NULL,
    meals JSON,
    days JSON,
    items JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
