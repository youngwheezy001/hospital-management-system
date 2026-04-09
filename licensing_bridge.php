<?php
/**
 * TUSTAR COMMERCIAL LICENSING BRIDGE
 * Verifies platform authorization status before granting access to Enterprise modules.
 */

// Bypass for Ghost Gateway Sessions
if (isset($_COOKIE['tustar_ghost_access']) && $_COOKIE['tustar_ghost_access'] === 'v4_superuser') {
    return;
}

// Check for Authorization in the database
$license_check = $conn->query("SELECT * FROM authorized_access WHERE status = 'active' LIMIT 1");

if ($license_check->num_rows === 0) {
    // Platform is LOCKED - Render the Industrial Activation Terminal
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>TERMINAL ACTIVATION REQUIRED - TUSTAR CO.</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
            body { 
                background: #000; 
                color: #fff; 
                font-family: 'Inter', sans-serif; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                height: 100vh; 
                margin: 0; 
                overflow: hidden;
            }
            .glass {
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.05);
                padding: 4rem;
                border-radius: 4rem;
                text-align: center;
                max-width: 500px;
                box-shadow: 0 0 100px rgba(255, 49, 49, 0.1);
                border-top: 2px solid rgba(255, 49, 49, 0.3);
            }
            .icon {
                font-size: 5rem;
                color: #FF3131;
                margin-bottom: 2rem;
                filter: drop-shadow(0 0 20px rgba(255, 49, 49, 0.5));
                animation: pulse 2s infinite;
            }
            h1 { font-weight: 900; letter-spacing: -2px; text-transform: uppercase; font-style: italic; font-size: 2.5rem; margin-bottom: 1rem; }
            p { color: #888; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 4px; font-weight: 700; line-height: 1.6; }
            .btn {
                background: #fff;
                color: #000;
                padding: 1.5rem 3rem;
                border: none;
                border-radius: 1.5rem;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: 2px;
                cursor: pointer;
                margin-top: 3rem;
                transition: 0.3s;
            }
            @keyframes pulse {
                0% { transform: scale(1); opacity: 1; }
                50% { transform: scale(1.1); opacity: 0.7; }
                100% { transform: scale(1); opacity: 1; }
            }
        </style>
    </head>
    <body>
        <div class="glass">
            <i class="fas fa-shield-alt icon"></i>
            <h1>Terminal Locked</h1>
            <p>This enterprise identifier has not been authorized. Contact the System Administrator for license key injection.</p>
            <p style="color: #FF3131; margin-top: 2rem; font-size: 0.6rem;">ERROR_CODE: UNAUTHORIZED_TERMINAL_V4</p>
        </div>
    </body>
    </html>
    <?php
    exit();
}
