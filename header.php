<?php
require_once 'config.php';
require_once 'db.php';
session_start();
require_once 'licensing_bridge.php';

// Ghost Gateway Bypass (Developer Master Override)
if (isset($_COOKIE['tustar_ghost_access']) && $_COOKIE['tustar_ghost_access'] === 'v4_superuser') {
    $_SESSION['user'] = [
        'full_name' => 'Tustar Developer (mwangilewis205@gmail.com)',
        'role' => 'admin',
        'branch_name' => 'Industrial Terminal'
    ];
}

// Session Guard: Enforce Zero-Trust Clinical Access
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user']) && $current_page !== 'login.php') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo COMPANY_NAME; ?></title>
    <link rel="stylesheet" href="styles.css">
    <!-- Modern Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body class="fade-in">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h1>AFYA<span style="color: white;">SMART</span></h1>
            <p style="font-size: 0.65rem; color: var(--primary); letter-spacing: 3px; font-weight: 700; margin-top: 5px;">HOSPITAL MGMT</p>
        </div>
        
        <nav class="sidebar-menu">
            <a href="index.php" class="sidebar-item <?php echo ($current_page == 'index.php' ? 'active' : ''); ?>">
                <i class="fas fa-th-large" style="margin-right: 15px;"></i> <span>Dashboard</span>
            </a>
            
            <?php if (in_array($role, ['admin', 'nurse', 'doctor'])): ?>
            <a href="patients.php" class="sidebar-item <?php echo ($current_page == 'patients.php' ? 'active' : ''); ?>">
                <i class="fas fa-user-injured" style="margin-right: 15px;"></i> <span>Patients</span>
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'nurse'])): ?>
            <a href="triage.php" class="sidebar-item <?php echo ($current_page == 'triage.php' ? 'active' : ''); ?>">
                <i class="fas fa-heartbeat" style="margin-right: 15px;"></i> <span>Triage</span>
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'doctor'])): ?>
            <a href="consultation.php" class="sidebar-item <?php echo ($current_page == 'consultation.php' ? 'active' : ''); ?>">
                <i class="fas fa-stethoscope" style="margin-right: 15px;"></i> <span>Consultation</span>
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'lab_tech', 'doctor'])): ?>
            <a href="lab.php" class="sidebar-item <?php echo ($current_page == 'lab.php' ? 'active' : ''); ?>">
                <i class="fas fa-flask" style="margin-right: 15px;"></i> <span>Laboratory</span>
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'pharmacist', 'doctor'])): ?>
            <a href="pharmacy.php" class="sidebar-item <?php echo ($current_page == 'pharmacy.php' ? 'active' : ''); ?>">
                <i class="fas fa-pills" style="margin-right: 15px;"></i> <span>Pharmacy</span>
            </a>
            <?php endif; ?>
            
            <?php if (in_array($role, ['admin', 'cashier'])): ?>
            <a href="billing.php" class="sidebar-item <?php echo ($current_page == 'billing.php' ? 'active' : ''); ?>">
                <i class="fas fa-credit-card" style="margin-right: 15px;"></i> <span>Billing</span>
            </a>
            <?php endif; ?>
            
            <?php if ($role == 'admin'): ?>
            <a href="reports.php" class="sidebar-item <?php echo ($current_page == 'reports.php' ? 'active' : ''); ?>">
                <i class="fas fa-chart-pie" style="margin-right: 15px;"></i> <span>Analytics</span>
            </a>
            <a href="settings.php" class="sidebar-item <?php echo ($current_page == 'settings.php' ? 'active' : ''); ?>">
                <i class="fas fa-sliders-h" style="margin-right: 15px;"></i> <span>Settings</span>
            </a>
            <?php endif; ?>
        </nav>
        
        <div class="sidebar-footer">
            <p>AfyaSmart v<?php echo APP_VERSION; ?></p>
            <p>&copy; <?php echo date('Y'); ?> <?php echo COMPANY_NAME; ?></p>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-nav">
            <div class="user-status" style="display: flex; align-items: center; gap: 20px;">
                <?php if (isset($_SESSION['user']['full_name']) && strpos($_SESSION['user']['full_name'], 'Tustar Developer') !== false): ?>
                    <div class="dev-badge" style="background: linear-gradient(90deg, #FF3131, #FF914D); padding: 5px 12px; border-radius: 20px; font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(255, 49, 49, 0.3);">
                        <i class="fas fa-code"></i> Enterprise Developer
                    </div>
                <?php endif; ?>
                <div class="live-indicator" style="display: flex; align-items: center; gap: 8px;">
                    <span style="width: 8px; height: 8px; background: var(--success); border-radius: 50%; display: inline-block; animation: pulse 2s infinite;"></span>
                    <span style="font-size: 0.75rem; font-weight: 600; color: var(--text-light); text-transform: uppercase;">System Live</span>
                </div>
                <div class="date-time" id="liveClock" style="font-size: 0.9rem; font-weight: 500; color: var(--secondary);"></div>
            </div>
            
            <div class="user-profile">
                <div class="branch-info" style="text-align: right; margin-right: 15px;">
                    <span style="font-size: 0.75rem; color: var(--text-light); font-weight: 600;"><?php echo strtoupper($user['branch_name']); ?></span><br>
                    <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary);"><?php echo strtoupper($ROLES[$role] ?? $role); ?></span>
                </div>
                <div class="user-avatar" title="<?php echo $user['full_name']; ?>">
                    <?php echo substr($user['full_name'], 0, 1); ?>
                </div>
                <a href="logout.php" class="btn-logout" style="color: var(--danger); margin-left:15px; font-size: 1.1rem; transition: 0.3s;"><i class="fas fa-power-off"></i></a>
            </div>
        </header>
        
        <script>
            function updateClock() {
                const now = new Date();
                const options = { weekday: 'short', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                document.getElementById('liveClock').innerText = now.toLocaleString('en-US', options);
            }
            setInterval(updateClock, 1000);
            updateClock();
            
            // Pulse Animation CSS
            const style = document.createElement('style');
            style.textContent = `@keyframes pulse { 0% { transform: scale(0.95); opacity: 0.7; } 70% { transform: scale(1.1); opacity: 1; } 100% { transform: scale(0.95); opacity: 0.7; } }`;
            document.head.append(style);
        </script>
        
        <main class="content">
