<?php 
require_once 'header.php'; 
require_once 'db.php';
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem;">
        <div>
            <h2 style="font-family: 'Outfit', sans-serif; font-size: 2rem; color: var(--secondary); font-weight: 700;">Dashboard Hub</h2>
            <p style="color: var(--text-light); font-weight: 500;">Welcome back, <span style="color: var(--primary); font-weight: 700;"><?php echo $user['full_name']; ?></span>. Here's your clinic overview.</p>
        </div>
        <div class="actions" style="display: flex; gap: 10px;">
            <button class="btn btn-primary" onclick="window.location.reload()"><i class="fas fa-sync-alt"></i> Refresh Data</button>
            <a href="reports.php" class="btn" style="background: white; border: 1px solid var(--primary-light); color: var(--primary);"><i class="fas fa-file-export"></i> Reports</a>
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
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span class="label">Patients Today</span>
                    <span class="value"><?php echo $pats_today['count']; ?></span>
                </div>
                <div style="background: var(--primary-light); color: var(--primary); padding: 12px; border-radius: 12px;">
                    <i class="fas fa-users" style="font-size: 1.5rem;"></i>
                </div>
            </div>
            <span style="font-size: 0.8rem; color: var(--success); font-weight: 600;"><i class="fas fa-caret-up"></i> +4% from yesterday</span>
        </div>
        
        <div class="stat-card" style="border-bottom-color: var(--warning);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span class="label">Pending Vitals</span>
                    <span class="value"><?php echo $pending_triage['count']; ?></span>
                </div>
                <div style="background: rgba(243, 156, 18, 0.1); color: var(--warning); padding: 12px; border-radius: 12px;">
                    <i class="fas fa-clock" style="font-size: 1.5rem;"></i>
                </div>
            </div>
            <span style="font-size: 0.8rem; color: var(--warning); font-weight: 600;">Avg wait: 12 mins</span>
        </div>

        <div class="stat-card" style="border-bottom-color: var(--danger);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span class="label">Inventory Alerts</span>
                    <span class="value"><?php echo $low_stock['count']; ?></span>
                </div>
                <div style="background: rgba(231, 76, 60, 0.1); color: var(--danger); padding: 12px; border-radius: 12px;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem;"></i>
                </div>
            </div>
            <span style="font-size: 0.8rem; color: var(--danger); font-weight: 600;">Stock critical</span>
        </div>

        <div class="stat-card" style="border-bottom-color: var(--success);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span class="label">Daily Revenue</span>
                    <span class="value">KSh <?php echo number_format($total_bill['total'] ?? 0, 0); ?></span>
                </div>
                <div style="background: rgba(39, 174, 96, 0.1); color: var(--success); padding: 12px; border-radius: 12px;">
                    <i class="fas fa-wallet" style="font-size: 1.5rem;"></i>
                </div>
            </div>
            <span style="font-size: 0.8rem; color: var(--success); font-weight: 600;"><i class="fas fa-check-circle"></i> Payments synced</span>
        </div>
    </div>

    <!-- Visual Analytics Row -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 2.5rem;">
        <div class="card">
            <h3 class="card-title"><i class="fas fa-chart-line"></i> Patient Flux Trends</h3>
            <canvas id="fluxChart" height="120"></canvas>
        </div>
        <div class="card">
            <h3 class="card-title"><i class="fas fa-bullseye"></i> Revenue Goal</h3>
            <canvas id="revenueGauge" height="250"></canvas>
            <div style="text-align: center; margin-top: 15px;">
                <span style="font-size: 1.2rem; font-weight: 700; color: var(--secondary);">72% Achieved</span><br>
                <span style="font-size: 0.8rem; color: var(--text-light);">Target: KSh 150,000</span>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2.5fr 1fr; gap: 2rem; margin-top: 2rem;">
        <!-- Recent Activities Table -->
        <div class="card">
            <h3 class="card-title"><i class="fas fa-history"></i> Recent Arrivals & Status</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Record ID</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">JK</div>
                            John Kamau
                        </td>
                        <td>#AS-9921</td>
                        <td>Triage</td>
                        <td><span class="status-pill" style="background: #e1f5fe; color: #01579b;">Vitals Taken</span></td>
                        <td style="text-align: center;"><a href="triage.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.75rem;">Proceed</a></td>
                    </tr>
                    <tr>
                        <td style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">MW</div>
                            Mary Waithera
                        </td>
                        <td>#AS-9918</td>
                        <td>OPD Consultation</td>
                        <td><span class="status-pill" style="background: #fff3e0; color: #e65100;">In Queue</span></td>
                        <td style="text-align: center;"><a href="consultation.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.75rem;">Call</a></td>
                    </tr>
                    <tr>
                        <td style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">PO</div>
                            Peter Omolo
                        </td>
                        <td>#AS-9915</td>
                        <td>Laboratory</td>
                        <td><span class="status-pill" style="background: #e8f5e9; color: #1b5e20;">Ready</span></td>
                        <td style="text-align: center;"><a href="lab.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.75rem;">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Quick Actions & Alerts -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <div class="card" style="border-left: 5px solid var(--danger); background: rgba(231, 76, 60, 0.05);">
                <h3 class="card-title" style="color: var(--danger); border-bottom-color: var(--danger);">Stock Critical</h3>
                <div style="margin-top: 10px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 0.85rem; font-weight: 500;">Paracetamol 500mg</span>
                        <span style="color: var(--danger); font-weight: 700;">12</span>
                    </div>
                    <div style="width: 100%; height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                        <div style="width: 15%; background: var(--danger); height: 100%;"></div>
                    </div>
                </div>
                <div style="margin-top: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 0.85rem; font-weight: 500;">Amoxicillin Syrup</span>
                        <span style="color: var(--danger); font-weight: 700;">5</span>
                    </div>
                    <div style="width: 100%; height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                        <div style="width: 8%; background: var(--danger); height: 100%;"></div>
                    </div>
                </div>
                <a href="pharmacy.php" class="btn btn-primary" style="width: 100%; margin-top: 20px; text-align: center;">Refill Inventory</a>
            </div>

            <div class="card">
                <h3 class="card-title">One-Click Actions</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
                    <a href="patients.php?action=add" class="card" style="margin: 0; padding: 15px; text-align: center; text-decoration: none; border: 1px solid var(--primary-light);">
                        <i class="fas fa-user-plus" style="font-size: 1.5rem; color: var(--primary);"></i><br>
                        <span style="font-size: 0.8rem; font-weight: 600; color: var(--secondary); margin-top: 8px; display: block;">Registration</span>
                    </a>
                    <a href="billing.php" class="card" style="margin: 0; padding: 15px; text-align: center; text-decoration: none; border: 1px solid var(--primary-light);">
                        <i class="fas fa-receipt" style="font-size: 1.5rem; color: var(--primary);"></i><br>
                        <span style="font-size: 0.8rem; font-weight: 600; color: var(--secondary); margin-top: 8px; display: block;">Quick Bill</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Flux Chart
    const fluxCtx = document.getElementById('fluxChart').getContext('2d');
    new Chart(fluxCtx, {
        type: 'line',
        data: {
            labels: ['8am', '10am', '12pm', '2pm', '4pm', '6pm', '8pm'],
            datasets: [{
                label: 'Patient Arrivals',
                data: [12, 45, 32, 28, 54, 40, 15],
                borderColor: '#009688',
                backgroundColor: 'rgba(0, 150, 136, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // Revenue Gauge
    const revCtx = document.getElementById('revenueGauge').getContext('2d');
    new Chart(revCtx, {
        type: 'doughnut',
        data: {
            labels: ['Achieved', 'Remaining'],
            datasets: [{
                data: [108000, 42000],
                backgroundColor: ['#009688', '#eee'],
                borderWidth: 0,
                cutout: '80%'
            }]
        },
        options: {
            plugins: { legend: { display: false } }
        }
    });
</script>

<?php require_once 'footer.php'; ?>

