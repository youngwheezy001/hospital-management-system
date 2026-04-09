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

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Pharmacy Management</h2>
            <p style="color: var(--text-light);">Inventory Control, Stock Alerts & Dispensing Analytics</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="pharmacy.php?action=inventory" class="btn <?php echo ($action == 'inventory' || $action == 'add') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'inventory' || $action == 'add') ? 'var(--primary)' : '#f8f9fa'; ?>; color: <?php echo ($action == 'inventory' || $action == 'add') ? 'white' : 'inherit'; ?>;">
                <i class="fas fa-boxes"></i> Inventory
            </a>
            <a href="pharmacy.php?action=dispense" class="btn <?php echo ($action == 'dispense') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'dispense') ? 'var(--primary)' : '#f8f9fa'; ?>; color: <?php echo ($action == 'dispense') ? 'white' : 'inherit'; ?>;">
                <i class="fas fa-hand-holding-medical"></i> Clinical Queue
            </a>
            <a href="pharmacy.php?action=add" class="btn btn-secondary" style="background: var(--secondary); color: white;">
                <i class="fas fa-plus-circle"></i> Add Stock
            </a>
        </div>
    </div>

    <?php echo $message; ?>

    <!-- Stock Analytics Card Row -->
    <?php if ($action == 'inventory'): ?>
    <?php
    $total_skus = $conn->query("SELECT COUNT(*) as count FROM pharmacy_inventory")->fetch_assoc();
    $low_stock = $conn->query("SELECT COUNT(*) as count FROM pharmacy_inventory WHERE quantity <= reorder_level")->fetch_assoc();
    $expiring = $conn->query("SELECT COUNT(*) as count FROM pharmacy_inventory WHERE DATEDIFF(expiry_date, CURDATE()) <= 30")->fetch_assoc();
    ?>
    <div class="stat-grid" style="margin-bottom: 2rem;">
        <div class="stat-card" style="border-bottom: 4px solid var(--primary);">
            <span class="label">Total Stock Items</span>
            <span class="value"><?php echo $total_skus['count']; ?> SKU</span>
            <span style="font-size: 0.8rem; color: var(--text-light);">Unique Drug Profiles</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--danger);">
            <span class="label">Low Stock Alerts</span>
            <span class="value"><?php echo $low_stock['count']; ?> Items</span>
            <span style="font-size: 0.8rem; color: var(--danger);"><i class="fas fa-exclamation-triangle"></i> Needs Restock</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--warning);">
            <span class="label">Expiring Soon</span>
            <span class="value"><?php echo $expiring['count']; ?> Batches</span>
            <span style="font-size: 0.8rem; color: var(--warning);"><i class="fas fa-clock"></i> Next 30 Days</span>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($action == 'add'): ?>
        <div class="card" style="max-width: 800px; margin: 0 auto; border-top: 5px solid var(--secondary);">
            <h3 class="card-title"><i class="fas fa-plus-circle"></i> Add New Batch / SKU</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Drug Description*</label>
                    <input type="text" name="iname" required placeholder="e.g. Amoxicillin 250mg Suspension">
                </div>
                <div class="form-group">
                    <label>Batch No.*</label>
                    <input type="text" name="batch" required placeholder="e.g. BATCH-2024-X">
                </div>
                <div class="form-group">
                    <label>Expiry Date*</label>
                    <input type="date" name="expiry" required>
                </div>
                <div class="form-group">
                    <label>Opening Quantity*</label>
                    <input type="number" name="qty" required placeholder="0">
                </div>
                <div class="form-group">
                    <label>Pharmacy Unit Price (KSh)*</label>
                    <input type="number" step="0.5" name="price" required placeholder="0.00">
                </div>
                <div style="grid-column: span 2; text-align: right; padding-top: 10px; border-top: 1px solid #eee;">
                    <a href="pharmacy.php" class="btn" style="background: transparent; color: var(--text-light);">Cancel</a>
                    <button type="submit" name="add_inventory" class="btn btn-primary" style="padding-left: 30px; padding-right: 30px;">Initialize Stock</button>
                </div>
            </form>
        </div>
    <?php elseif ($action == 'dispense'): ?>
        <div class="card">
            <h3 class="card-title">Pending Fulfillment Queue</h3>
            <table>
                <thead>
                    <tr>
                        <th>Visit ID</th>
                        <th>Patient Identity</th>
                        <th>Prescribing Clinician</th>
                        <th>Order Status</th>
                        <th>Interaction</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>VST-9021</td>
                        <td><strong>John Kamau</strong><br><small style="color: grey;">AS-5672</small></td>
                        <td>Dr. Demo Admin</td>
                        <td><span style="background: rgba(255, 152, 0, 0.1); color: #f57c00; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Awaiting Payment</span></td>
                        <td><button class="btn btn-primary" style="padding: 6px 16px; font-size: 0.8rem;">View Order</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Master Inventory Ledger</h3>
            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <input type="text" placeholder="Filter by drug name or batch..." style="flex: 1; border: 1px solid #eee; border-radius: 8px; padding: 0 15px;">
                <button class="btn btn-primary" style="padding: 10px 25px;"><i class="fas fa-search"></i> Search</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Clinical Item Description</th>
                        <th>Batch Number</th>
                        <th>Stock Count</th>
                        <th>Expiry Date</th>
                        <th>Price (KSh)</th>
                        <th>Stock Health</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT *, DATEDIFF(expiry_date, CURDATE()) as days_to_expiry FROM pharmacy_inventory ORDER BY expiry_date ASC";
                    $res = $conn->query($sql);
                    while($i = $res->fetch_assoc()) {
                        $status_color = "#43a047";
                        $status_label = "Healthy";
                        if ($i['quantity'] <= $i['reorder_level']) {
                            $status_color = "#e53935";
                            $status_label = "Critical Low";
                        }
                        if ($i['days_to_expiry'] <= 30) {
                            $status_color = "#ffb300";
                            $status_label = "Expiring Soon";
                        }
                        if ($i['days_to_expiry'] <= 0) {
                            $status_color = "#d32f2f";
                            $status_label = "EXPIRED";
                        }
                        echo "<tr>";
                        echo "<td><div style='font-weight: 600; color: var(--secondary);'>" . $i['item_name'] . "</div></td>";
                        echo "<td>" . $i['batch_number'] . "</td>";
                        echo "<td>" . $i['quantity'] . " Units</td>";
                        echo "<td>" . date('M d, Y', strtotime($i['expiry_date'])) . "</td>";
                        echo "<td>" . number_format($i['unit_price'], 2) . "</td>";
                        echo "<td><span style='background: " . $status_color . "1a; color: " . $status_color . "; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; border: 1px solid " . $status_color . "33;'>" . $status_label . "</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>


<?php require_once 'footer.php'; ?>
