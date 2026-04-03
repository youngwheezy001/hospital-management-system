<?php
require_once 'header.php';
require_once 'db.php';

// Only Admin access
if ($user['role'] !== 'admin') {
    echo "<div class='card' style='background:#ffebee; color:#b71c1c;'>Access Denied. You do not have permission to view Audit Trails.</div>";
    require_once 'footer.php';
    exit;
}
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Security & Audit Logs</h2>
            <p style="color: var(--text-light);">Comprehensive tracking of all system activities and data access.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn" style="background: #eee;"><i class="fas fa-file-csv"></i> Export Logs</button>
            <button class="btn" style="background: #eee; color: var(--danger);"><i class="fas fa-trash-alt"></i> Clear Old Logs</button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
            <div class="form-group">
                <label>User</label>
                <select>
                    <option value="">All Users</option>
                    <?php
                    $u_res = $conn->query("SELECT id, full_name FROM users");
                    while($u = $u_res->fetch_assoc()) echo "<option value='".$u['id']."'>".$u['full_name']."</option>";
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Action Type</label>
                <select>
                    <option value="">All Actions</option>
                    <option value="create">Creation (Patient/User)</option>
                    <option value="access">Data Access (Files/Records)</option>
                    <option value="delete">Deletions</option>
                    <option value="billing">Financial Transactions</option>
                </select>
            </div>
            <div class="form-group">
                <label>Date Range</label>
                <input type="date">
            </div>
            <div class="form-group" style="align-self: flex-end;">
                <button class="btn btn-primary" style="width: 100%;">Filter Logs</button>
            </div>
        </div>
    </div>

    <!-- Audit Trail Table -->
    <div class="card">
        <h3 class="card-title">Activity Feed</h3>
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Branch</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <!-- Mock audit logs for visual demonstration -->
                <tr>
                    <td><?php echo date('Y-m-d H:i:s'); ?></td>
                    <td><strong>Demo Admin</strong></td>
                    <td>Main Branch</td>
                    <td><span style="color: var(--primary);">Patient Registered</span></td>
                    <td>Patient Management</td>
                    <td>192.168.1.10</td>
                </tr>
                <tr>
                    <td><?php echo date('Y-m-d H:i:s', strtotime('-10 mins')); ?></td>
                    <td><strong>Demo Admin</strong></td>
                    <td>Main Branch</td>
                    <td><span style="color: var(--success);">M-Pesa Payment Confirmed</span></td>
                    <td>Billing & Financials</td>
                    <td>192.168.1.10</td>
                </tr>
                <tr>
                    <td><?php echo date('Y-m-d H:i:s', strtotime('-25 mins')); ?></td>
                    <td><strong>Jane Nurse</strong></td>
                    <td>Mombasa Branch</td>
                    <td><span style="color: var(--warning);">Vitals Recorded</span></td>
                    <td>Triage Station</td>
                    <td>192.168.2.42</td>
                </tr>
                <tr>
                    <td><?php echo date('Y-m-d H:i:s', strtotime('-1 hour')); ?></td>
                    <td><strong>Dr. Kibaki</strong></td>
                    <td>Main Branch</td>
                    <td><span style="color: var(--primary);">Prescription Order</span></td>
                    <td>Consultation</td>
                    <td>192.168.1.5</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
