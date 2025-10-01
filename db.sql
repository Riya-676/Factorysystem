CREATE DATABASE factory_db;

USE factory_db;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(100)
);

INSERT INTO users (username, password) VALUES ('admin', 'admin123');

-- Workers Table
CREATE TABLE workers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    role VARCHAR(100),
    salary INT
);

-- Departments Table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL,
    manager VARCHAR(100),
    location VARCHAR(100),
    contact VARCHAR(20),
    description VARCHAR(100)
);


-- ✅ Fixed Machines Table (with department_id + location)
CREATE TABLE machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    status VARCHAR(50) NOT NULL,
    location VARCHAR(100),
    department_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Sample data for machines


-- Attendance Table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    worker_id INT,
    date DATE,
    status VARCHAR(20),
    FOREIGN KEY (worker_id) REFERENCES workers(id)
);

-- Production Table
CREATE TABLE production (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product VARCHAR(100),
    quantity INT,
    date DATE
);
INSERT INTO departments (name, code, manager, location, contact, description) VALUES
('Production', 'PROD', 'Mr. Sharma', 'Block A', '9876543210', 'Handles chocolate manufacturing'),
('Quality Control', 'QC', 'Ms. Patel', 'Block B', '9123456780', 'Maintains quality & food safety'),
('Research & Development', 'RND', 'Dr. Mehta', 'Block C', '9988776655', 'Develops new recipes & products'),
('Procurement', 'PROC', 'Mr. Verma', 'Office 1', '9900223344', 'Sources raw materials & packaging'),
('Maintenance', 'MAIN', 'Mr. Das', 'Workshop', '9011223344', 'Machine maintenance & repair'),
('Packaging', 'PACK', 'Mr. Iyer', 'Block D', '9012345678', 'Wrapping & labeling chocolates'),
('Sales & Marketing', 'SALE', 'Ms. Khan', 'Office 2', '9812345678', 'Promotes and sells chocolates'),
('Logistics', 'LOG', 'Mr. Khan', 'Warehouse', '9900112233', 'Manages storage & distribution'),
('Inventory', 'INV', 'Mr. Roy', 'Storehouse', '9876501234', 'Tracks raw materials & finished stock'),
('Human Resources', 'HR', 'Ms. Gupta', 'Admin Block', '9090909090', 'Manages hiring & training'),
('Finance', 'FIN', 'Mr. Singh', 'Accounts Office', '9123456123', 'Handles accounts & payroll'),
('IT & Automation', 'IT', 'Mr. Joseph', 'Tech Room', '9345678901', 'Manages ERP & systems'),
('Safety & Compliance', 'SAFE', 'Mr. Nair', 'Security Office', '9321456780', 'Ensures worker & food safety'),
('Export Department', 'EXP', 'Ms. Rao', 'Export Office', '9001122334', 'Handles international sales'),
('Customer Service', 'CUST', 'Mr. Sen', 'Help Desk', '9334456677', 'Resolves customer feedback & complaints');


-- workers
INSERT INTO workers (name, role, salary) VALUES
('Ravi Kumar', 'Production Manager', 600000),
('Priya Sharma', 'Quality Control Specialist', 500000),
('Vikram Reddy', 'Packaging Supervisor', 450000),
('Anjali Gupta', 'Supply Chain Coordinator', 550000),
('Amit Yadav', 'Maintenance Technician', 400000),
('Suresh Patel', 'Factory Supervisor', 480000),
('Neha Singh', 'Inventory Manager', 470000),
('Arjun Deshmukh', 'Logistics Coordinator', 530000),
('Pooja Mehta', 'Human Resources Manager', 620000),
('Rajesh Nair', 'Machine Operator', 350000);

-- machine


-- Corrected Machine Insert with department_id references
INSERT INTO machines (name, status, location, department_id) VALUES
('Chocolate Mixer', 'Active', 'Production Area 1', 1),   -- Production
('Tempering Machine', 'Inactive', 'Production Area 2', 1),  -- Production
('Molding Machine', 'Active', 'Production Area 3', 1),  -- Production
('Packaging Machine', 'Active', 'Packaging Area', 4),  -- Packaging
('Conche Machine', 'Maintenance', 'Production Area 1', 1),  -- Production
('Cooling Tunnel', 'Active', 'Production Area 4', 1),  -- Production
('Conveyor Belt', 'Active', 'Production Area 2', 4),  -- Packaging
('Chocolate Refining Machine', 'Inactive', 'Production Area 5', 1),  -- Production
('Wrapping Machine', 'Active', 'Packaging Area', 4),  -- Packaging
('Sugar Mixer', 'Maintenance', 'Production Area 3', 1);  -- Production

-- production record
INSERT INTO production (product, quantity, date) VALUES
('Milk Chocolate Bars', 1200, '2025-09-01'),
('Dark Chocolate Bars', 800, '2025-09-01'),
('White Chocolate Bars', 600, '2025-09-01'),
('Chocolate Truffles', 450, '2025-09-02'),
('Cocoa Powder Packets', 1000, '2025-09-02'),
('Chocolate Cookies', 700, '2025-09-02'),
('Hot Chocolate Mix', 900, '2025-09-03'),
('Chocolate Wafers', 650, '2025-09-03'),
('Hazelnut Chocolate Bars', 500, '2025-09-03'),
('Chocolate Spread Jars', 400, '2025-09-04'),

('Mint Chocolate Bars', 550, '2025-09-04'),
('Caramel Chocolate Bars', 750, '2025-09-04'),
('Strawberry Choco Bites', 480, '2025-09-05'),
('Almond Chocolate Bars', 620, '2025-09-05'),
('Peanut Butter Choco Cups', 570, '2025-09-05'),
('Crispy Chocolate Wafers', 690, '2025-09-06'),
('Fudge Brownie Choco', 800, '2025-09-06'),
('Dark Choco Almond Clusters', 420, '2025-09-06'),
('Chocolate Ice Cream Tubs', 1100, '2025-09-07'),
('Mini Chocolate Donuts', 950, '2025-09-07'),

('Chocolate Chip Muffins', 720, '2025-09-08'),
('Mocha Chocolate Bars', 530, '2025-09-08'),
('Raspberry Choco Bars', 480, '2025-09-08'),
('White Choco Truffles', 400, '2025-09-09'),
('Milk Choco Lollipops', 610, '2025-09-09'),
('Chocolate-Covered Raisins', 580, '2025-09-09'),
('Coconut Choco Bars', 500, '2025-09-10'),
('Hazelnut Spread Packets', 700, '2025-09-10'),
('Cookies & Cream Bars', 650, '2025-09-10'),
('Caramel Fudge Choco Squares', 450, '2025-09-11'),

('Chocolate Protein Bars', 770, '2025-09-11'),
('Dark Choco Mint Squares', 420, '2025-09-11'),
('White Choco Almond Bark', 510, '2025-09-12'),
('Triple Layer Choco Cake', 300, '2025-09-12'),
('Chocolate Cupcakes', 800, '2025-09-12'),
('Choco Coated Pretzels', 620, '2025-09-13'),
('Nougat Choco Bars', 700, '2025-09-13'),
('Marshmallow Choco Bites', 580, '2025-09-13'),
('Hot Fudge Sauce Jars', 420, '2025-09-14'),
('Dark Cocoa Powder Bags', 900, '2025-09-14'),

('Chocolate Syrup Bottles', 760, '2025-09-15'),
('Choco Granola Bars', 640, '2025-09-15'),
('White Choco Strawberry Bites', 560, '2025-09-15'),
('Choco Energy Balls', 500, '2025-09-16'),
('Chocolate-Dipped Cookies', 740, '2025-09-16'),
('Dark Chocolate Pralines', 480, '2025-09-16'),
('Choco Pudding Cups', 850, '2025-09-17'),
('Chocolate Ice Cream Cones', 920, '2025-09-17'),
('Caramel Choco Rolls', 600, '2025-09-17'),
('Dark Choco Peanut Bars', 550, '2025-09-18');



SELECT * FROM production ORDER BY id ASC;
SELECT * FROM production ORDER BY date ASC;
SELECT * FROM production ORDER BY id DESC;



-- raw material
CREATE TABLE raw_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    material_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    supplier_name VARCHAR(100) NOT NULL,
    quantity FLOAT NOT NULL,
    unit_price FLOAT NOT NULL,
    last_purchase_date DATE NOT NULL
);


-- insert into rawmaterial

INSERT INTO raw_materials (material_name, category, supplier_name, quantity, unit_price, last_purchase_date)
VALUES
('Cocoa Powder', 'Raw Material', 'ChocoSuppliers Ltd.', 500, 400, '2025-09-25'),
('Sugar', 'Raw Material', 'SweetPack Ltd.', 1000, 50, '2025-09-28'),
('Milk Powder', 'Raw Material', 'DairyBest Ltd.', 300, 250, '2025-09-30'),
('Cocoa Butter', 'Raw Material', 'CocoaSupreme Ltd.', 200, 600, '2025-09-27'),
('Hazelnuts', 'Nuts/Flavoring', 'NutriCo Ltd.', 150, 800, '2025-09-20'),
('Vanilla Extract', 'Flavoring', 'AromaFlavors Ltd.', 50, 1200, '2025-09-29'),
('Lecithin', 'Emulsifier', 'FoodChem Ltd.', 30, 1500, '2025-09-26'),
('Chocolate Molds', 'Equipment/Tool', 'MoldFactory Ltd.', 100, 200, '2025-09-22'),
('Packaging Foil', 'Packaging', 'PackIt Ltd.', 500, 15, '2025-09-30'),
('Boxes & Wrappers', 'Packaging', 'BoxPack Ltd.', 200, 50, '2025-10-01');
