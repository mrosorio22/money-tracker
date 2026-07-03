CREATE DATABASE money_tracker;

USE money_tracker;

CREATE TABLE transactions(
id INT AUTO_INCREMENT PRIMARY KEY,
type ENUM('Income','Expense'),
category VARCHAR(100),
amount DECIMAL(10,2),
description TEXT,
date DATE
);