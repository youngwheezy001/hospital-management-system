<?php
// AfyaSmart HMS Configuration
// Powered by Tustar Co.
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

define('APP_NAME', 'AfyaSmart HMS');
define('APP_VERSION', '1.0.0');
define('COMPANY_NAME', 'Tustar Co.');

// Brand Colors
define('COLOR_PRIMARY', '#009688'); // Mint/Teal
define('COLOR_SECONDARY', '#263238'); // Deep Sea/Dark Grey

// M-Pesa Safaricom API Credentials (Sandbox/Test)
define('MPESA_SHORTCODE', '174379');
define('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919');
define('MPESA_CONSUMER_KEY', 'PXmRp65JrWkvG2jJQbVrZvj9AZtYvKLrGbbzJeiopP1Bn5Nx'); // Needs actual sandbox key for real use
define('MPESA_CONSUMER_SECRET', 'bUDWMLvAv8SSWVBeBetJSw1rOFJb6lCmxifJNUxClXszT4JJZMyJIO1Y4EsZMOCC');
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/mpesa_callback.php');

// Branch Settings (Default Branch)
define('DEFAULT_BRANCH_ID', 1);

// Role Definitions
$ROLES = [
    'admin' => 'Administrator',
    'doctor' => 'Doctor',
    'nurse' => 'Nurse',
    'pharmacist' => 'Pharmacist',
    'lab_tech' => 'Laboratory Technician',
    'cashier' => 'Cashier'
];

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
