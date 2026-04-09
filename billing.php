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

    <div id="payment_polling_status" style="display: none; margin-bottom: 2rem;">
        <div class="card" style="border-left: 5px solid var(--primary); background: #f0fdf4; display: flex; align-items: center; gap: 20px;">
            <div class="spinner" style="width: 30px; height: 30px; border: 3px solid rgba(0, 150, 136, 0.1); border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <div>
                <h4 style="color: var(--primary); margin-bottom: 5px;">Waiting for M-Pesa Payment...</h4>
                <p style="font-size: 0.85rem; color: #555;">Please complete the transaction on your phone. System is listening for confirmation.</p>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 20px;">
        <!-- Invoice Summary -->
        <div class="card">
            <h3 class="card-title"><i class="fas fa-file-invoice"></i> Bill #<?php echo $bill_no; ?> Summary</h3>
            <div style="margin-bottom: 10px; font-size: 0.9rem; color: var(--text-light);">Patient: <strong style="color: var(--secondary);"><?php echo $patient_name; ?></strong></div>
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
                        echo "<tr><td>General Consultation</td><td>OPD</td><td>1</td><td>500.00</td><td>500.00</td></tr>";
                        echo "<tr><td>Malaria BS Lab Test</td><td>Lab</td><td>1</td><td>350.00</td><td>350.00</td></tr>";
                        echo "<tr><td>Co-Artem (24s)</td><td>Pharmacy</td><td>1</td><td>960.00</td><td>960.00</td></tr>";
                    }
                    ?>
                    <tr style="border-top: 2px solid #eee; font-weight: bold;">
                        <td colspan="4" style="text-align: right; padding-top: 25px; font-size: 1.1rem; color: var(--text-light);">Total Due</td>
                        <td style="padding-top: 25px; font-size: 1.4rem; color: var(--secondary); font-family: 'Outfit';">KSh <?php echo number_format($total, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div style="display: flex; justify-content: flex-end; gap: 15px;">
                <button class="btn" style="background: #f8f9fa;"><i class="fas fa-print"></i> Print Proforma</button>
                <button class="btn" style="background: transparent; color: var(--danger);"><i class="fas fa-trash-alt"></i></button>
            </div>
        </div>

        <!-- Payment Actions -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="border-top: 5px solid var(--primary);">
                <h3 class="card-title">Settle Transaction</h3>
                <form method="POST" id="paymentForm">
                    <input type="hidden" name="amount" value="<?php echo $total; ?>">
                    <div class="form-group">
                        <label>Payment Channel</label>
                        <select name="method" id="pay_method">
                            <option value="mpesa">M-Pesa STK Push</option>
                            <option value="cash">Cash Tendered</option>
                            <option value="insurance">Insurance Claim</option>
                            <option value="bank">Bank Transfer</option>
                        </select>
                    </div>
                    
                    <div id="mpesa_fields">
                        <div class="form-group">
                            <label>Customer Mobile No.</label>
                            <input type="text" name="phone" placeholder="e.g. 254712345678" required>
                        </div>
                        <button type="submit" name="send_stk" class="btn btn-primary" style="width: 100%; margin-bottom: 12px;">
                            <i class="fas fa-paper-plane"></i> Initiate STK Push
                        </button>
                    </div>

                    <button type="submit" name="confirm_payment" class="btn" style="width: 100%; background: var(--success); color: white;">
                        <i class="fas fa-check-double"></i> Manual Confirmation
                    </button>
                </form>
            </div>

            <div class="card" style="background: #fcfcfc; border: 1px dashed rgba(0,0,0,0.1);">
                <h4 class="card-title" style="font-size: 0.9rem;">Insurance Integration</h4>
                <div class="form-group">
                    <label style="font-size: 0.75rem;">NHIF / SHIF Card Number</label>
                    <input type="text" placeholder="Card ID..." style="font-size: 0.9rem;">
                </div>
                <button class="btn" style="width: 100%; font-size: 0.8rem; background: var(--secondary); color: white;">Verify Member Status</button>
            </div>
        </div>
    </div>
</div>

<audio id="successSound" src="https://assets.mixkit.co/active_storage/sfx/2013/2013-preview.mp3"></audio>

<style>
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const billId = <?php echo $bill_id; ?>;
    const isStkSent = <?php echo isset($_POST['send_stk']) ? 'true' : 'false'; ?>;
    const statusBox = document.getElementById('payment_polling_status');
    const successSound = document.getElementById('successSound');

    if (isStkSent) {
        statusBox.style.display = 'block';
        startPolling();
    }

    function startPolling() {
        const interval = setInterval(async () => {
            try {
                const response = await fetch(`api_check_payment.php?bill_id=${billId}`);
                const data = await response.json();

                if (data.status === 'success' && data.payment_status === 'paid') {
                    clearInterval(interval);
                    successSound.play();
                    
                    // Show success state in poller box
                    statusBox.innerHTML = `
                        <div class="card" style="border-left: 5px solid var(--success); background: #ecfdf5; display: flex; align-items: center; gap: 20px;">
                            <i class="fas fa-check-circle" style="font-size: 2rem; color: var(--success);"></i>
                            <div>
                                <h4 style="color: var(--success); margin-bottom: 5px;">Payment Verified!</h4>
                                <p style="font-size: 0.85rem; color: #555;">Redirecting to official receipt in 2 seconds...</p>
                            </div>
                        </div>`;
                    
                    setTimeout(() => {
                        // Open receipt in new tab per user request
                        window.open(`receipt.php?id=${billId}`, '_blank');
                        // Reset the current page to the billing history
                        window.location.href = 'billing.php';
                    }, 2000);
                }
            } catch (error) {
                console.error("Polling Error:", error);
            }
        }, 3000); // Poll every 3 seconds
    }
});
</script>

<?php require_once 'footer.php'; ?>

