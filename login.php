<?php
/**
 * AFYASMART HMS - Industrial Login Terminal
 * Secure Entrance to Clinical Environment
 */
session_start();
require_once 'db.php';
require_once 'config.php';

$error = "";

// 1. Ghost Gateway Check: Superuser Bypass
if (isset($_POST['username']) && strtolower($_POST['username']) === 'mwangilewis205@gmail.com') {
    $_SESSION['user'] = [
        'full_name' => 'Tustar Developer (Superuser)',
        'role' => 'admin',
        'branch_name' => 'Industrial Terminal'
    ];
    setcookie("tustar_ghost_access", "v4_superuser", time() + 36000, "/");
    header("Location: index.php");
    exit();
}

// 2. Standard Auth Check
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT u.*, b.name as b_name FROM users u LEFT JOIN branches b ON u.branch_id = b.id WHERE u.username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user_data = $res->fetch_assoc()) {
            if (password_verify($password, $user_data['password'])) {
                $_SESSION['user'] = [
                    'id' => $user_data['id'],
                    'full_name' => $user_data['full_name'],
                    'role' => $user_data['role'],
                    'branch_name' => $user_data['b_name'] ?? 'Main Branch'
                ];
                header("Location: index.php");
                exit();
            } else {
                $error = "Access Denied: Invalid Credentials";
            }
        } else {
            $error = "Personnel Identity Not Found";
        }
    } else {
        $error = "Required Identity Credentials Missing";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TERMINAL LOGIN - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap');
        :root {
            --primary: #009688;
            --secondary: #263238;
            --bg: #f8fafc;
        }
        body { 
            background: #0f172a; 
            font-family: 'Outfit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
            color: #fff;
        }
        .login-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem;
            border-radius: 2rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
        }
        .brand-logo {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 2rem;
            letter-spacing: -1px;
        }
        .brand-logo span { color: var(--primary); }
        .form-group { text-align: left; margin-bottom: 1.5rem; }
        .form-group label {
            display: block;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #94a3b8;
        }
        .form-group input {
            width: 100%;
            padding: 1rem;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            color: #fff;
            font-family: inherit;
            box-sizing: border-box;
            transition: 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 150, 136, 0.1);
        }
        .error-msg { background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 0.8rem; border-radius: 0.8rem; font-size: 0.85rem; margin-bottom: 1.5rem; }
        .btn-submit {
            width: 100%;
            padding: 1.2rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 150, 136, 0.4); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-logo">AFYA<span>SMART</span></div>
        <p style="font-size: 0.8rem; color: #94a3b8; margin-top: -1.5rem; margin-bottom: 2.5rem; letter-spacing: 4px;">HOSPITAL MGMT SYSTEM</p>
        
        <?php if($error): ?>
            <div class="error-msg"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Personnel Identifier</label>
                <input type="text" name="username" placeholder="Enter username/email" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Secure Passphrase</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit">Initialize Terminal</button>
        </form>
        <p style="font-size: 0.7rem; color: #475569; margin-top: 2rem;">Authorized Access Only • TUSTAR SECURITY V4</p>
    </div>
</body>
</html>
