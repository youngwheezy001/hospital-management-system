<?php
require_once 'db.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'error';
$filename = $type . "_" . date('Ymd_His') . ".csv";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

switch ($type) {
    case 'cash_ledger':
        fputcsv($output, ['ID', 'Bill No', 'Amount', 'Amount Paid', 'Method', 'Timestamp']);
        $sql = "SELECT * FROM billing WHERE created_at >= CURDATE()";
        $res = $conn->query($sql);
        while ($row = $res->fetch_assoc()) {
            fputcsv($output, [$row['id'], $row['bill_number'] ?? 'N/A', $row['total_amount'], $row['paid_amount'], $row['payment_method'], $row['created_at']]);
        }
        break;

    case 'pharmacy_expiry':
        fputcsv($output, ['Item Name', 'Batch', 'Qty', 'Expiry Date', 'Status']);
        $sql = "SELECT *, DATEDIFF(expiry_date, CURDATE()) as days_to_expiry FROM pharmacy_inventory ORDER BY expiry_date ASC";
        $res = $conn->query($sql);
        while ($row = $res->fetch_assoc()) {
            $status = ($row['days_to_expiry'] <= 0) ? "EXPIRED" : ($row['days_to_expiry'] <= 30 ? "EXPIRING SOON" : "STABLE");
            fputcsv($output, [$row['item_name'], $row['batch_number'], $row['quantity'], $row['expiry_date'], $status]);
        }
        break;

    case 'nhif_summary':
        fputcsv($output, ['Patient Name', 'Patient ID/Passport', 'NHIF Card Number', 'Total Claims Count', 'Last Claim Date']);
        $sql = "SELECT p.first_name, p.last_name, p.id_number, p.nhif_number, COUNT(b.id) as claims, MAX(b.created_at) as last_date 
                FROM patients p 
                JOIN billing b ON p.id = b.patient_id 
                WHERE p.nhif_number IS NOT NULL AND p.nhif_number != ''
                GROUP BY p.id";
        $res = $conn->query($sql);
        while ($row = $res->fetch_assoc()) {
            fputcsv($output, [$row['first_name'] . ' ' . $row['last_name'], $row['id_number'], $row['nhif_number'], $row['claims'], $row['last_date']]);
        }
        break;

    case 'patients':
        fputcsv($output, ['Reg Date', 'Patient No', 'Full Name', 'ID/Passport', 'Phone', 'Gender', 'DOB']);
        $sql = "SELECT created_at, patient_number, first_name, last_name, id_number, phone, gender, dob FROM patients ORDER BY created_at DESC";
        $res = $conn->query($sql);
        while ($row = $res->fetch_assoc()) {
            fputcsv($output, [$row['created_at'], $row['patient_number'], $row['first_name'] . ' ' . $row['last_name'], $row['id_number'], $row['phone'], $row['gender'], $row['dob']]);
        }
        break;

    default:
        fputcsv($output, ['Report Export System - Error']);
        fputcsv($output, ['Requested Type:', $type]);
        fputcsv($output, ['Status:', 'Invalid Report Type or Access Denied']);
}

fclose($output);
exit();
