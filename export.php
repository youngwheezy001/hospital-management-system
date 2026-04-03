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

    case 'branch_census':
        fputcsv($output, ['Branch ID', 'Branch Name', 'Total Patients Registered']);
        $sql = "SELECT b.id, b.name, COUNT(p.id) as count FROM branches b LEFT JOIN patients p ON b.id = p.branch_id GROUP BY b.id";
        $res = $conn->query($sql);
        while ($row = $res->fetch_assoc()) {
            fputcsv($output, [$row['id'], $row['name'], $row['count']]);
        }
        break;

    default:
        fputcsv($output, ['No data for this report level / Invalid type.']);
}

fclose($output);
exit();
