<?php
require_once 'header.php';
require_once 'db.php';
require_once 'mpesa_class.php';

$bill_id = isset($_GET['bill_id']) ? (int)$_GET['bill_id'] : 1;
$message = "";

// Fetch Billing Header
$b_stmt = $conn->prepare("SELECT b.*, p.first_name, p.last_name FROM billing b JOIN patients p ON b.patient_id = p.id WHERE b.id = ?");
$b_stmt->bind_param("i", $bill_id);
$b_stmt->execute();
$bill = $b_stmt->get_result()->fetch_assoc();

if (!$bill) {
    // If no bill found, create a placeholder for demo
    $total = 1810.00;
    $patient_name = "John Kamau";
    $bill_no = "INV-4591";
} else {
    $total = $bill['total_amount'];
    $patient_name = $bill['first_name'] . " " . $bill['last_name'];
    $bill_no = $bill['bill_number'];
}

if (isset($_POST['send_stk'])) {
    $mpesa = new Mpesa();
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    
    $response = $mpesa->stk_push($phone, $amount, $bill_no, "Hospital Bill Payment");
    
    if (isset($response['ResponseCode']) && $response['ResponseCode'] == "0") {
        $message = "<div class='card' style='background: #e1f5fe; color: #01579b; border-left: 5px solid #0288d1;'>
            <i class='fas fa-mobile-alt'></i> <strong>STK Push Sent Successfully!</strong><br>
            Please check your phone and enter your M-Pesa PIN to pay <strong>KSh ".number_format($amount, 2)."</strong>.
        </div>";
    } else {
        $msg = $response['errorMessage'] ?? "Communication Error with Safaricom";
        $message = "<div class='card' style='background: #ffebee; color: #b71c1c;'>
            <i class='fas fa-exclamation-triangle'></i> <strong>Error:</strong> $msg
        </div>";
    }
}

if (isset($_POST['confirm_payment'])) {
    // Update Billing Status in DB
    $u_stmt = $conn->prepare("UPDATE billing SET status = 'paid', paid_amount = total_amount, payment_method = ? WHERE id = ?");
    $u_stmt->bind_param("si", $_POST['method'], $bill_id);
    $u_stmt->execute();

    $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>
        <i class='fas fa-check-circle'></i> <strong>Payment Confirmed!</strong> Official Receipt generated.
        <br><br>
        <a href='receipt.php?id=$bill_id' target='_blank' class='btn btn-primary'><i class='fas fa-print'></i> Print Official Receipt</a>
    </div>";
}
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Billing & Financials</h2>
            <p style="color: var(--text-light);">Revenue Management, M-Pesa STK Push & Insurance Claims</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-primary"><i class="fas fa-file-invoice"></i> Pending Bills</button>
            <button class="btn" style="background: #eee;"><i class="fas fa-history"></i> Payment History</button>
        </div>
    </div>

    <?php if (isset($message)) echo $message; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 20px;">
        <!-- Invoice Summary -->
        <div class="card">
            <h3 class="card-title">Invoice: <?php echo $bill_no; ?> (Patient: <?php echo $patient_name; ?>)</h3>
            <table style="margin-bottom: 30px;">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i_res = $conn->query("SELECT * FROM billing_items WHERE bill_id = $bill_id");
                    if ($i_res && $i_res->num_rows > 0) {
                        while($item = $i_res->fetch_assoc()) {
                            echo "<tr>
                                <td>".$item['description']."</td>
                                <td>".$item['category']."</td>
                                <td>".$item['quantity']."</td>
                                <td>".number_format($item['unit_price'], 2)."</td>
                                <td>".number_format($item['subtotal'], 2)."</td>
                            </tr>";
                        }
                    } else {
                        // Mock items if empty for demo
                        echo "<tr><td>Consultation</td><td>OPD</td><td>1</td><td>500.00</td><td>500.00</td></tr>";
                        echo "<tr><td>Lab: Malaria BS</td><td>Lab</td><td>1</td><td>350.00</td><td>350.00</td></tr>";
                        echo "<tr><td>Drug: Co-Artem</td><td>Pharmacy</td><td>24</td><td>40.00</td><td>960.00</td></tr>";
                    }
                    ?>
                    <tr style="border-top: 2px solid #333; font-weight: bold;">
                        <td colspan="4" style="text-align: right; padding-top: 20px;">TOTAL DUE</td>
                        <td style="padding-top: 20px;">KSh <?php echo number_format($total, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div style="display: flex; justify-content: flex-end; gap: 15px;">
                <button class="btn" style="background: #eee;"><i class="fas fa-print"></i> Print Proforma</button>
                <button class="btn" style="background: #eee; color: var(--danger);"><i class="fas fa-times-circle"></i> Cancel Invoice</button>
            </div>
        </div>

        <!-- Payment Actions -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="border-top: 5px solid var(--primary);">
                <h3 class="card-title">Settle Payment</h3>
                <form method="POST">
                    <input type="hidden" name="amount" value="1810">
                    <div class="form-group">
                        <label>Select Payment Method</label>
                        <select name="method" id="pay_method">
                            <option value="mpesa">M-Pesa (STK Push)</option>
                            <option value="cash">Cash Payment</option>
                            <option value="insurance">Insurance (NHIF/SHIF)</option>
                            <option value="bank">Bank Transfer / Card</option>
                        </select>
                    </div>
                    
                    <div id="mpesa_fields">
                        <div class="form-group">
                            <label>M-Pesa Phone Number (254XXXXXXXXX)</label>
                            <input type="text" name="phone" placeholder="e.g. 254712345678" required>
                        </div>
                        <button type="submit" name="send_stk" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                            <i class="fas fa-mobile-alt"></i> Send M-Pesa STK Push
                        </button>
                    </div>

                    <button type="submit" name="confirm_payment" class="btn" style="width: 100%; background: var(--success); color: white;">
                        <i class="fas fa-check-double"></i> Confirm Payment Received
                    </button>
                </form>
            </div>

            <div class="card" style="background: #fdfdfd; border: 1px dashed #ccc;">
                <h3 class="card-title" style="font-size: 0.9rem;">Insurance Authorization</h3>
                <div class="form-group">
                    <label style="font-size: 0.8rem;">NHIF / SHIF Card No.</label>
                    <input type="text" placeholder="Enter Card Number..." style="padding: 8px; font-size: 0.9rem;">
                </div>
                <button class="btn" style="width: 100%; font-size: 0.8rem; background: var(--secondary); color: white;">Verify Insurance Online</button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
