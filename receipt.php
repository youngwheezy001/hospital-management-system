<?php
require_once 'config.php';
require_once 'db.php';
session_start();

$invoice_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// In production, we'd fetch actual invoice data here.
// Using mock data for demonstration.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Receipt - <?php echo APP_NAME; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #333; font-size: 14px; padding: 20px; max-width: 500px; margin: auto; border: 1px solid #ddd; border-radius: 8px; background: #fff; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px dashed #eee; padding-bottom: 10px; }
        .hospital-name { font-size: 1.5rem; font-weight: bold; color: #009688; }
        .hospital-details { font-size: 0.8rem; color: #777; margin-top: 5px; }
        .receipt-title { font-size: 1.1rem; font-weight: bold; margin-top: 15px; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 20px; font-size: 0.85rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; border-bottom: 1px solid #333; padding: 8px 0; }
        td { padding: 8px 0; border-bottom: 1px dashed #eee; }
        .total-area { margin-top: 25px; border-top: 2px solid #333; padding-top: 10px; font-weight: bold; text-align: right; font-size: 1.1rem; }
        .footer { text-align: center; margin-top: 30px; font-size: 0.75rem; color: #777; border-top: 1px dashed #eee; padding-top: 10px; }
        @media print {
            .no-print { display: none; }
            body { border: none; padding: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #009688; color: white; border: none; border-radius: 5px;">Print Receipt</button>
        <button onclick="window.close()" style="padding: 10px; cursor: pointer; border: 1px solid #ddd; background: #eee;">Close</button>
    </div>

    <div class="header">
        <div class="hospital-name"><?php echo strtoupper(APP_NAME); ?></div>
        <div class="hospital-details">
            Nairobi Main Branch, CBD<br>
            Tel: 0700 000 000 | Email: billing@afyasmart.co.ke<br>
            PIN: P123456789X
        </div>
        <div class="receipt-title">OFFICIAL RECEIPT</div>
    </div>

    <div class="details-grid">
        <div><strong>Patient:</strong> John Kamau</div>
        <div><strong>Receipt No:</strong> RCP-<?php echo rand(1000,9999); ?></div>
        <div><strong>Date:</strong> <?php echo date('Y-m-d H:i'); ?></div>
        <div><strong>Cashier:</strong> Demo Admin</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item / Service</th>
                <th style="text-align: right;">Price</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Consultation Fee</td>
                <td style="text-align: right;">500.00</td>
            </tr>
            <tr>
                <td>Lab - Malaria BS/MPS</td>
                <td style="text-align: right;">350.00</td>
            </tr>
            <tr>
                <td>Pharmacy - Co-Artem (Course)</td>
                <td style="text-align: right;">960.00</td>
            </tr>
        </tbody>
    </table>

    <div class="total-area">
        TOTAL AMOUNT: KSh 1,810.00
    </div>

    <div style="margin-top: 15px; font-size: 0.85rem; font-weight: bold;">
        Payment Method: M-PESA STK PUSH<br>
        Transaction Ref: QRX<?php echo strtoupper(substr(md5(time()), 0, 8)); ?>
    </div>

    <div class="footer">
        THANK YOU FOR CHOOSING AFIYASMART HMS<br>
        WE WISH YOU A QUICK RECOVERY.<br><br>
        <span style="font-weight: bold;">Powered by <?php echo COMPANY_NAME; ?></span>
    </div>
</body>
</html>
