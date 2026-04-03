<?php
// install_db.php - Database Initialization for AfyaSmart HMS
require_once 'config.php';

$servername = "localhost";
$username = "root";
$password = "";
$database = "afyasmart_db";

echo "<h1>Installing AfyaSmart HMS Database</h1>";

// 1. Create Connection to MySQL Server (Without selecting DB)
$conn = new mysqli($servername, $username, $password);

// Connection check
if ($conn->connect_error) {
    die("<p style='color:red;'>Connection failed: " . $conn->connect_error . "</p>");
}

// 2. Create Database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql) === TRUE) {
    echo "<p>Database <strong>$database</strong> created or already exists.</p>";
} else {
    die("<p style='color:red;'>Error creating database: " . $conn->error . "</p>");
}

// 3. Select the Database
$conn->select_db($database);

// 1. Branches Table
$sql = "CREATE TABLE IF NOT EXISTS branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    contact VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) echo "<p>Branches table created.</p>";

// Insert Default Branch if not exists
$conn->query("INSERT INTO branches (id, name, location, contact) VALUES (1, 'Main Branch', 'Nairobi, CBD', '0700000000') ON DUPLICATE KEY UPDATE name=name");

// 2. Users Table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_id INT DEFAULT 1,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('admin', 'doctor', 'nurse', 'pharmacist', 'lab_tech', 'cashier') NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Users table created.</p>";

// Insert Admin User
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (username, password, full_name, role) VALUES ('admin', '$admin_pass', 'System Admin', 'admin') ON DUPLICATE KEY UPDATE username=username");

// 3. Patients Table (Multi-branch)
$sql = "CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_id INT DEFAULT 1,
    patient_number VARCHAR(50) UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob DATE,
    gender ENUM('male', 'female', 'other'),
    id_number VARCHAR(50),
    nhif_number VARCHAR(50),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    next_of_kin_name VARCHAR(255),
    next_of_kin_phone VARCHAR(20),
    next_of_kin_relationship VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Patients table verified.</p>";

// [MIGRATION] Check for next_of_kin_relationship column
$check_col = $conn->query("SHOW COLUMNS FROM patients LIKE 'next_of_kin_relationship'");
if ($check_col->num_rows == 0) {
    $conn->query("ALTER TABLE patients ADD COLUMN next_of_kin_relationship VARCHAR(100) AFTER next_of_kin_phone");
    echo "<p style='color:blue;'>Migrated: Added 'next_of_kin_relationship' to patients table.</p>";
}

// 4. Triage (Vital Signs)
$sql = "CREATE TABLE IF NOT EXISTS triage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    nurse_id INT NOT NULL,
    branch_id INT DEFAULT 1,
    temp DECIMAL(4,2),
    bp_sys INT,
    bp_dia INT,
    pulse INT,
    spO2 INT,
    weight DECIMAL(5,2),
    height DECIMAL(5,2),
    bmi DECIMAL(4,2),
    triage_notes TEXT,
    status ENUM('pending', 'consulted') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (nurse_id) REFERENCES users(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Triage table created.</p>";

// 5. Consultations (Doctors)
$sql = "CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    triage_id INT,
    branch_id INT DEFAULT 1,
    complaints TEXT,
    history TEXT,
    examination TEXT,
    diagnosis TEXT,
    diagnosis_code VARCHAR(20),
    treatment_plan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES users(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Consultations table created.</p>";

// 6. Pharmacy Inventory
$sql = "CREATE TABLE IF NOT EXISTS pharmacy_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_id INT DEFAULT 1,
    item_name VARCHAR(255) NOT NULL,
    batch_number VARCHAR(100),
    expiry_date DATE,
    quantity INT DEFAULT 0,
    unit_price DECIMAL(10,2) DEFAULT 0.00,
    reorder_level INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (branch_id) REFERENCES branches(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Pharmacy Inventory table created.</p>";

// 7. Prescriptions
$sql = "CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultation_id INT NOT NULL,
    item_id INT NOT NULL,
    dosage VARCHAR(255),
    duration VARCHAR(50),
    quantity INT DEFAULT 1,
    status ENUM('pending', 'dispensed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (consultation_id) REFERENCES consultations(id),
    FOREIGN KEY (item_id) REFERENCES pharmacy_inventory(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Prescriptions table created.</p>";

// 8. Lab Requests
$sql = "CREATE TABLE IF NOT EXISTS lab_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultation_id INT NOT NULL,
    test_name VARCHAR(255) NOT NULL,
    results TEXT,
    status ENUM('pending', 'sampling', 'processing', 'completed') DEFAULT 'pending',
    lab_tech_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (consultation_id) REFERENCES consultations(id),
    FOREIGN KEY (lab_tech_id) REFERENCES users(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Lab requests table created.</p>";

// 9. Billing
$sql = "CREATE TABLE IF NOT EXISTS billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    branch_id INT DEFAULT 1,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    paid_amount DECIMAL(10,2) DEFAULT 0.00,
    payment_method ENUM('cash', 'mpesa', 'insurance', 'other') DEFAULT 'cash',
    mpesa_reference VARCHAR(100),
    insurance_name VARCHAR(100),
    status ENUM('unpaid', 'partially_paid', 'paid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (branch_id) REFERENCES branches(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Billing table created.</p>";

// 10. Audit Trail
$sql = "CREATE TABLE IF NOT EXISTS audit_trail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action TEXT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Audit Trail table verified.</p>";

// 11. Billing Items (Line Items)
$sql = "CREATE TABLE IF NOT EXISTS billing_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT,
    description VARCHAR(255),
    category VARCHAR(100),
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    FOREIGN KEY (bill_id) REFERENCES billing(id)
)";
if ($conn->query($sql) === TRUE) echo "<p>Billing Items table verified.</p>";

echo "<h2>Installation Complete!</h2>";
echo "<p>Please delete this file after installation for security reasons.</p>";
?>
