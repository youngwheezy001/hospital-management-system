<?php
require_once 'header.php';
require_once 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'inventory';
$message = "";

if (isset($_POST['add_inventory'])) {
    // Add inventory logic
    $stmt = $conn->prepare("INSERT INTO pharmacy_inventory (branch_id, item_name, batch_number, expiry_date, quantity, unit_price) VALUES (?, ?, ?, ?, ?, ?)");
    $branch_id = 1;
    $stmt->bind_param("isssdi", $branch_id, $_POST['iname'], $_POST['batch'], $_POST['expiry'], $_POST['qty'], $_POST['price']);
    
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>Inventory Updated Successfully!</div>";
    }
}
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Pharmacy Management</h2>
            <p style="color: var(--text-light);">Inventory Control & Drug Dispensing Queue</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="pharmacy.php?action=dispense" class="btn <?php echo ($action == 'dispense') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'dispense') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-hand-holding-medical"></i> Dispensing Queue
            </a>
            <a href="pharmacy.php?action=inventory" class="btn <?php echo ($action == 'inventory') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'inventory') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-boxes"></i> Inventory / Stock
            </a>
            <a href="pharmacy.php?action=add" class="btn <?php echo ($action == 'add') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'add') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-plus-circle"></i> Add Stock
            </a>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($action == 'add'): ?>
        <div class="card">
            <h3 class="card-title">Add New Stock / Inventory</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div class="form-group">
                    <label>Item Name*</label>
                    <input type="text" name="iname" required placeholder="e.g. Paracetamol 500mg Tablets">
                </div>
                <div class="form-group">
                    <label>Batch Number</label>
                    <input type="text" name="batch" required placeholder="BN-XXXX">
                </div>
                <div class="form-group">
                    <label>Expiry Date*</label>
                    <input type="date" name="expiry" required>
                </div>
                <div class="form-group">
                    <label>Quantity in Stock*</label>
                    <input type="number" name="qty" required placeholder="0">
                </div>
                <div class="form-group">
                    <label>Unit Price (KSh)*</label>
                    <input type="number" step="0.5" name="price" required placeholder="0.00">
                </div>
                <div style="grid-column: span 2; text-align: right;">
                    <button type="submit" name="add_inventory" class="btn btn-primary">Add to Inventory</button>
                </div>
            </form>
        </div>
    <?php elseif ($action == 'dispense'): ?>
        <div class="card">
            <h3 class="card-title">Pending Prescription Queue</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient No.</th>
                        <th>Name</th>
                        <th>Doctor</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>AS-5672</td>
                        <td><strong>John Kamau</strong></td>
                        <td>Demo Admin</td>
                        <td><span style="color: var(--warning);">Pending Billing</span></td>
                        <td><button class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">Dispense Item</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Inventory Summary</h3>
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Batch No.</th>
                        <th>Stock Qty</th>
                        <th>Expiry</th>
                        <th>Unit Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Dynamic Inventory with Expiry Tracking
                    $sql = "SELECT *, DATEDIFF(expiry_date, CURDATE()) as days_to_expiry FROM pharmacy_inventory ORDER BY expiry_date ASC";
                    $res = $conn->query($sql);
                    while($i = $res->fetch_assoc()) {
                        $status_color = "var(--success)";
                        $status_label = "In Stock";
                        if ($i['quantity'] <= $i['reorder_level']) {
                            $status_color = "var(--danger)";
                            $status_label = "Low Stock";
                        }
                        if ($i['days_to_expiry'] <= 30) {
                            $status_color = "var(--warning)";
                            $status_label = "Expiring Soon";
                        }
                        if ($i['days_to_expiry'] <= 0) {
                            $status_color = "var(--danger)";
                            $status_label = "Expired";
                        }
                        echo "<tr>";
                        echo "<td><strong>" . $i['item_name'] . "</strong></td>";
                        echo "<td>" . $i['batch_number'] . "</td>";
                        echo "<td>" . $i['quantity'] . " pkts</td>";
                        echo "<td>" . $i['expiry_date'] . "</td>";
                        echo "<td>" . number_format($i['unit_price'], 2) . "</td>";
                        echo "<td><span style='background: " . $status_color . "1a; color: " . $status_color . "; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;'>" . $status_label . "</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
