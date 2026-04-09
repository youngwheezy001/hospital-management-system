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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Receipt - <?php echo APP_NAME; ?></title>
    <!-- Modern Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #009688;
            --secondary: #263238;
            --text: #333;
            --light-bg: #f8f9fa;
        }
        body { font-family: 'Inter', sans-serif; color: var(--text); background: #f0f2f5; margin: 0; padding: 40px 0; -webkit-print-color-adjust: exact; }
        .receipt-container { background: #fff; max-width: 700px; margin: auto; padding: 50px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #eee; padding-bottom: 30px; margin-bottom: 30px; }
        .hospital-identity h1 { font-family: 'Outfit', sans-serif; color: var(--primary); margin: 0; font-size: 1.8rem; letter-spacing: -0.5px; }
        .hospital-identity p { font-size: 0.85rem; color: #777; margin: 5px 0 0; line-height: 1.4; }
        
        .receipt-meta { text-align: right; }
        .receipt-meta h2 { font-family: 'Outfit', sans-serif; margin: 0; color: var(--secondary); font-size: 1.4rem; }
        .receipt-meta p { font-size: 0.9rem; margin: 5px 0 0; font-weight: 600; color: var(--primary); }

        .details-section { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .detail-block h4 { font-size: 0.75rem; text-transform: uppercase; color: #aaa; margin: 0 0 10px; letter-spacing: 1px; }
        .detail-block p { font-size: 0.95rem; margin: 0; font-weight: 700; color: var(--secondary); }
        .detail-item { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 0.85rem; }
        .detail-item span:first-child { color: #888; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { text-align: left; font-size: 0.8rem; color: #aaa; text-transform: uppercase; padding: 15px 10px; border-bottom: 1px solid #eee; }
        td { padding: 15px 10px; border-bottom: 1px solid #fafafa; font-size: 0.95rem; }
        .td-price { text-align: right; font-weight: 600; }

        .totals-section { margin-left: auto; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .total-row.grand-total { border-bottom: none; margin-top: 10px; background: var(--light-bg); padding: 15px; border-radius: 8px; font-weight: 700; color: var(--primary); font-size: 1.2rem; }

        .payment-status { margin-top: 40px; padding: 20px; border-radius: 10px; background: rgba(0, 150, 136, 0.05); border: 1px dashed var(--primary); display: flex; justify-content: space-between; align-items: center; }
        .status-info h5 { margin: 0; font-size: 0.9rem; color: var(--primary); }
        .status-info p { margin: 5px 0 0; font-size: 0.8rem; font-family: monospace; color: #555; }

        .footer { text-align: center; margin-top: 50px; font-size: 0.8rem; color: #aaa; }
        
        .no-print { position: fixed; top: 20px; right: 20px; display: flex; gap: 10px; }
        .btn-print { background: var(--primary); color: white; border: none; padding: 12px 25px; border-radius: 30px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(0, 150, 136, 0.3); }

        @media print {
            body { background: white; padding: 0; }
            .receipt-container { box-shadow: none; max-width: 100%; border-radius: 0; }
            .no-print { display: none; }
        }
    </style>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Print Official Receipt</button>
        <button onclick="window.close()" class="btn-print" style="background: var(--secondary);"><i class="fas fa-times"></i> Close</button>
    </div>

    <div class="receipt-container">
        <div class="header">
            <div class="hospital-identity">
                <h1><?php echo strtoupper(APP_NAME); ?></h1>
                <p>
                    CBD Main Branch, Nairobi, Kenya<br>
                    <strong>T:</strong> +254 700 000 000 | <strong>E:</strong> care@afyasmart.co.ke<br>
                    <strong>PIN:</strong> P123456789X
                </p>
            </div>
            <div class="receipt-meta">
                <h2>OFFICIAL RECEIPT</h2>
                <p>#RCP-<?php echo str_pad($invoice_id ?: rand(1000, 9999), 5, '0', STR_PAD_LEFT); ?></p>
            </div>
        </div>

        <div class="details-section">
            <div class="detail-block">
                <h4>Bill To</h4>
                <p>John Kamau</p>
                <div style="margin-top: 10px;">
                    <div class="detail-item"><span>Patient ID:</span> <span>AS-5672</span></div>
                    <div class="detail-item"><span>Gender/Age:</span> <span>Male (34Y)</span></div>
                </div>
            </div>
            <div class="detail-block">
                <h4>Payment Info</h4>
                <div class="detail-item"><span>Date Issued:</span> <span><?php echo date('d M, Y H:i'); ?></span></div>
                <div class="detail-item"><span>Service Point:</span> <span>General OPD</span></div>
                <div class="detail-item"><span>Cashier:</span> <span>Admin</span></div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Service / Medication Description</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Unit Price</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Standard Clinical Consultation</td>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: right;">500.00</td>
                    <td class="td-price">500.00</td>
                </tr>
                <tr>
                    <td>Lab: Malaria BS/MPS (Microscopy)</td>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: right;">350.00</td>
                    <td class="td-price">350.00</td>
                </tr>
                <tr>
                    <td>Phxm: Co-Artem 20/120mg (Full Course)</td>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: right;">960.00</td>
                    <td class="td-price">960.00</td>
                </tr>
            </tbody>
        </table>

        <div class="totals-section">
            <div class="total-row">
                <span>Subtotal</span>
                <span>KSh 1,810.00</span>
            </div>
            <div class="total-row">
                <span>Tax (0%)</span>
                <span>KSh 0.00</span>
            </div>
            <div class="total-row grand-total">
                <span>TOTAL PAID</span>
                <span>KSh 1,810.00</span>
            </div>
        </div>

        <div class="payment-status">
            <div class="status-info">
                <h5><i class="fas fa-check-circle"></i> PAID VIA M-PESA</h5>
                <p>TRANS REF: <strong>QRX<?php echo strtoupper(substr(md5(time()), 0, 8)); ?></strong></p>
            </div>
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/M-PESA_LOGO-01.svg/1024px-M-PESA_LOGO-01.svg.png" alt="M-Pesa" style="height: 30px;">
        </div>

        <div class="footer">
            <p>Thank you for choosing <?php echo APP_NAME; ?>. We wish you a speedy recovery.</p>
            <p style="margin-top: 10px; font-weight: 700; color: #888; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">
                Verified Digital Receipt &copy; <?php echo date('Y'); ?>
            </p>
        </div>
    </div>
</body>
</html>

