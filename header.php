<?php
require_once 'config.php';
session_start();

// Mock User for UI Development
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'full_name' => 'Demo Admin',
        'role' => 'admin',
        'branch_name' => 'Main Branch'
    ];
}

$user = $_SESSION['user'];
$role = $user['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo COMPANY_NAME; ?></title>
    <link rel="stylesheet" href="styles.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="fade-in">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h1>AFYA<br>SMART</h1>
            <p style="font-size: 0.7rem; color: var(--primary); letter-spacing: 2px;">HMS SYSTEM</p>
        </div>
        
        <nav class="sidebar-menu">
            <a href="index.php" class="sidebar-item active">
                <i class="fas fa-home" style="margin-right: 15px;"></i> Dashboard
            </a>
            
            <?php if (in_array($role, ['admin', 'nurse', 'doctor'])): ?>
            <a href="patients.php" class="sidebar-item">
                <i class="fas fa-user-injured" style="margin-right: 15px;"></i> Patients
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'nurse'])): ?>
            <a href="triage.php" class="sidebar-item">
                <i class="fas fa-stethoscope" style="margin-right: 15px;"></i> Triage Station
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'doctor'])): ?>
            <a href="consultation.php" class="sidebar-item">
                <i class="fas fa-user-md" style="margin-right: 15px;"></i> Consultation
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'lab_tech', 'doctor'])): ?>
            <a href="lab.php" class="sidebar-item">
                <i class="fas fa-microscope" style="margin-right: 15px;"></i> Laboratory
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'pharmacist', 'doctor'])): ?>
            <a href="pharmacy.php" class="sidebar-item">
                <i class="fas fa-pills" style="margin-right: 15px;"></i> Pharmacy
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'cashier'])): ?>
            <a href="billing.php" class="sidebar-item">
                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i> Billing & M-Pesa
            </a>
            <?php endif; ?>
            
            <?php if ($role == 'admin'): ?>
            <a href="reports.php" class="sidebar-item">
                <i class="fas fa-chart-line" style="margin-right: 15px;"></i> Reports
            </a>
            <a href="settings.php" class="sidebar-item">
                <i class="fas fa-cog" style="margin-right: 15px;"></i> Settings
            </a>
            <?php endif; ?>
        </nav>
        
        <div class="sidebar-footer">
            <p>AfyaSmart v<?php echo APP_VERSION; ?></p>
            <p>Powered by <?php echo COMPANY_NAME; ?></p>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-nav">
            <div class="search-bar">
                <i class="fas fa-search" style="color: var(--text-light);"></i>
                <input type="text" placeholder="Search Patients or Records..." style="border: none; background: transparent; width: 300px; padding: 10px;">
            </div>
            
            <div class="user-profile">
                <div class="branch-info" style="text-align: right; margin-right: 15px;">
                    <span style="font-size: 0.8rem; color: var(--text-light);"><?php echo $user['branch_name']; ?></span><br>
                    <span style="font-size: 0.9rem; font-weight: 600; color: var(--primary);"><?php echo strtoupper($role); ?></span>
                </div>
                <div class="user-avatar">
                    <?php echo substr($user['full_name'], 0, 1); ?>
                </div>
                <a href="logout.php" style="color: var(--danger); margin-left: 10px;"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>
        
        <main class="content">
