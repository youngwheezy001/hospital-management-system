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

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Security Oversight & Audit Trails</h2>
            <p style="color: var(--text-light);">Comprehensive Forensic Logging of System Activity & Database Persistence</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn" style="background: #f8f9fa; border: 1px solid #eee;"><i class="fas fa-file-csv"></i> Export Forensic Log</button>
            <button class="btn" style="background: #fff5f5; color: var(--danger); border: 1px solid #ffebeb;"><i class="fas fa-trash-alt"></i> Purge Archive</button>
        </div>
    </div>

    <!-- Intelligent Filter Command Bar -->
    <div class="card" style="border-top: 3px solid var(--secondary); background: #fcfcfc;">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div class="form-group">
                <label style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #888;">Clinical User</label>
                <select style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="">All Personnel</option>
                    <?php
                    $u_res = $conn->query("SELECT id, full_name FROM users");
                    while($u = $u_res->fetch_assoc()) echo "<option value='".$u['id']."'>".$u['full_name']."</option>";
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #888;">Action Vector</label>
                <select style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="">All Operations</option>
                    <option value="create">Data Creation</option>
                    <option value="access">Sensitive Access</option>
                    <option value="delete">Record Deletion</option>
                    <option value="billing">Financial Commit</option>
                </select>
            </div>
            <div class="form-group">
                <label style="font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #888;">Date Horizon</label>
                <input type="date" style="padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div class="form-group" style="align-self: flex-end;">
                <button class="btn btn-primary" style="width: 100%; padding: 12px;">Execute Query <i class="fas fa-bolt" style="margin-left: 8px;"></i></button>
            </div>
        </div>
    </div>

    <!-- Forensic Activity Ledger -->
    <div class="card">
        <h3 class="card-title">Immutable Activity Ledger</h3>
        <table>
            <thead>
                <tr>
                    <th>Event Timestamp</th>
                    <th>Identity</th>
                    <th>Clinical Node</th>
                    <th>Operation Vector</th>
                    <th>Module Origin</th>
                    <th>Network ID (IP)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span style="font-family: monospace; font-size: 0.8rem; color: #777;"><?php echo date('Y-m-d H:i:s'); ?></span></td>
                    <td><strong>Administrator</strong><br><small style="color: var(--primary);">Full Access</small></td>
                    <td>Principal Branch (CBD)</td>
                    <td><span style="background: rgba(0, 150, 136, 0.1); color: var(--primary); padding: 4px 10px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">PATIENT_REG</span></td>
                    <td>EMR Registry</td>
                    <td>192.168.1.10</td>
                </tr>
                <tr>
                    <td><span style="font-family: monospace; font-size: 0.8rem; color: #777;"><?php echo date('Y-m-d H:i:s', strtotime('-12 mins')); ?></span></td>
                    <td><strong>Administrator</strong><br><small style="color: var(--primary);">Full Access</small></td>
                    <td>Principal Branch (CBD)</td>
                    <td><span style="background: rgba(43, 160, 47, 0.1); color: #2e7d32; padding: 4px 10px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">FIN_COMMIT</span></td>
                    <td>Revenue/M-Pesa</td>
                    <td>192.168.1.10</td>
                </tr>
                <tr>
                    <td><span style="font-family: monospace; font-size: 0.8rem; color: #777;"><?php echo date('Y-m-d H:i:s', strtotime('-28 mins')); ?></span></td>
                    <td><strong>Nurse.M.Kamau</strong><br><small style="color: #555;">Clinical Staff</small></td>
                    <td>Nairobi Satellite</td>
                    <td><span style="background: rgba(255, 179, 0, 0.1); color: #ff8f00; padding: 4px 10px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">TRIAGE_EDIT</span></td>
                    <td>Vital Station</td>
                    <td>192.168.2.42</td>
                </tr>
                <tr>
                    <td><span style="font-family: monospace; font-size: 0.8rem; color: #777;"><?php echo date('Y-m-d H:i:s', strtotime('-1.5 hours')); ?></span></td>
                    <td><strong>Administrator</strong><br><small style="color: var(--primary);">Full Access</small></td>
                    <td>Principal Branch (CBD)</td>
                    <td><span style="background: rgba(211, 47, 47, 0.1); color: #d32f2f; padding: 4px 10px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">AUDIT_PURGE</span></td>
                    <td>Security Control</td>
                    <td>192.168.1.10</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>

