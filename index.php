<?php 
require_once 'header.php'; 
require_once 'db.php';
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Dashboard Overview</h2>
            <p style="color: var(--text-light);">Welcome back, <strong><?php echo $user['full_name']; ?></strong>!</p>
        </div>
        <div class="branch-pill" style="background: var(--primary); color: white; padding: 10px 20px; border-radius: 30px; font-weight: 600;">
            <i class="fas fa-hospital"></i> <?php echo $user['branch_name']; ?>
        </div>
    </div>

    <!-- Dashboard Quick Stats -->
    <?php
    // Fetch Real-Time Stats
    $today = date('Y-m-d');
    $pats_today = $conn->query("SELECT COUNT(id) as count FROM patients WHERE DATE(created_at) = '$today'")->fetch_assoc();
    $pending_triage = $conn->query("SELECT COUNT(id) as count FROM patients WHERE id NOT IN (SELECT patient_id FROM triage)")->fetch_assoc();
    $low_stock = $conn->query("SELECT COUNT(id) as count FROM pharmacy_inventory WHERE quantity <= reorder_level")->fetch_assoc();
    $total_bill = $conn->query("SELECT SUM(total_amount) as total FROM billing WHERE DATE(created_at) = '$today'")->fetch_assoc();
    ?>
    <div class="stat-grid">
        <div class="stat-card">
            <span class="label">Patients Today</span>
            <span class="value"><?php echo $pats_today['count']; ?></span>
            <span style="font-size: 0.8rem; color: var(--success);"><i class="fas fa-arrow-up"></i> Live Count</span>
        </div>
        <div class="stat-card">
            <span class="label">Pending Vitals</span>
            <span class="value"><?php echo $pending_triage['count']; ?></span>
            <span style="font-size: 0.8rem; color: var(--warning);">Needs Attention</span>
        </div>
        <div class="stat-card">
            <span class="label">Pharmacy Alerts</span>
            <span class="value"><?php echo $low_stock['count']; ?></span>
            <span style="font-size: 0.8rem; color: var(--danger);">Low Stock / Expiring</span>
        </div>
        <div class="stat-card">
            <span class="label">Revenue Today (KSh)</span>
            <span class="value"><?php echo number_format($total_bill['total'] ?? 0, 2); ?></span>
            <span style="font-size: 0.8rem; color: var(--primary);">Settled & Pending</span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 2rem;">
        <!-- Recent Activities Table -->
        <div class="card">
            <h3 class="card-title">Recent Patient Activity</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Time</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Kamau</td>
                        <td>10:15 AM</td>
                        <td>Triage</td>
                        <td><span style="background: #e1f5fe; color: #01579b; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Vitals Taken</span></td>
                        <td><a href="triage.php" style="color: var(--primary);"><i class="fas fa-arrow-right"></i></a></td>
                    </tr>
                    <tr>
                        <td>Mary Waithera</td>
                        <td>09:45 AM</td>
                        <td>OPD Consultation</td>
                        <td><span style="background: #fff3e0; color: #e65100; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Waiting Doctor</span></td>
                        <td><a href="consultation.php" style="color: var(--primary);"><i class="fas fa-arrow-right"></i></a></td>
                    </tr>
                    <tr>
                        <td>Peter Omolo</td>
                        <td>09:12 AM</td>
                        <td>Laboratory</td>
                        <td><span style="background: #e8f5e9; color: #1b5e20; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Results Done</span></td>
                        <td><a href="lab.php" style="color: var(--primary);"><i class="fas fa-arrow-right"></i></a></td>
                    </tr>
                    <tr>
                        <td>Sarah Njeri</td>
                        <td>08:50 AM</td>
                        <td>Pharmacy</td>
                        <td><span style="background: #fce4ec; color: #c2185b; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Pending Dispense</span></td>
                        <td><a href="pharmacy.php" style="color: var(--primary);"><i class="fas fa-arrow-right"></i></a></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Quick Actions & Warnings -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="border-left: 5px solid var(--danger);">
                <h3 class="card-title" style="color: var(--danger); border-bottom-color: var(--danger);">Low Stock Alerts</h3>
                <ul style="list-style: none; padding-top: 10px;">
                    <li style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                        <span>Paracetamol 500mg</span>
                        <span style="font-weight: bold; color: var(--danger);">12 Left</span>
                    </li>
                    <li style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                        <span>Amoxicillin Syrup</span>
                        <span style="font-weight: bold; color: var(--danger);">5 Left</span>
                    </li>
                    <li style="margin-bottom: 5px;">
                        <a href="pharmacy.php" class="btn btn-primary" style="font-size: 0.8rem; width: 100%; text-align: center;">Reorder Now</a>
                    </li>
                </ul>
            </div>

            <div class="card">
                <h3 class="card-title">Quick Actions</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <a href="patients.php?action=add" class="card" style="text-align: center; padding: 15px; text-decoration: none; margin: 0;">
                        <i class="fas fa-user-plus" style="font-size: 1.5rem; color: var(--primary);"></i><br>
                        <span style="font-size: 0.8rem; color: var(--secondary);">New Patient</span>
                    </a>
                    <a href="billing.php?action=new" class="card" style="text-align: center; padding: 15px; text-decoration: none; margin: 0;">
                        <i class="fas fa-money-bill-wave" style="font-size: 1.5rem; color: var(--primary);"></i><br>
                        <span style="font-size: 0.8rem; color: var(--secondary);">Quick Bill</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
