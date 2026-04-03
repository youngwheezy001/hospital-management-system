<?php
require_once 'header.php';
require_once 'db.php';
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Management Reports & Analytics</h2>
            <p style="color: var(--text-light);">Business Intelligence, Revenue Trends & Clinical Statistics</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.location.href='export.php?type=cash_ledger'" class="btn btn-primary"><i class="fas fa-file-export"></i> Export MoH (KHMIS) Reports</button>
            <button onclick="window.print()" class="btn" style="background: #eee;"><i class="fas fa-print"></i> Print Summary</button>
        </div>
    </div>

    <!-- Multi-Branch Performance Grid -->
    <?php
    $rev = $conn->query("SELECT SUM(total_amount) as total FROM billing")->fetch_assoc();
    $pat = $conn->query("SELECT COUNT(id) as count FROM patients")->fetch_assoc();
    $bra = $conn->query("SELECT COUNT(id) as count FROM branches")->fetch_assoc();
    ?>
    <div class="stat-grid" style="margin-bottom: 2rem;">
        <div class="stat-card" style="border-bottom: 4px solid var(--primary);">
            <span class="label">Total Monthly Revenue (KSh)</span>
            <span class="value"><?php echo number_format($rev['total'] ?? 0, 2); ?></span>
            <span style="font-size: 0.8rem; color: var(--success);"><i class="fas fa-chart-line"></i> Real-Time Ledger</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--warning);">
            <span class="label">Total Registered Patients</span>
            <span class="value"><?php echo $pat['count']; ?> Souls</span>
            <span style="font-size: 0.8rem; color: var(--text-light);">Registration to Date</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--accent);">
            <span class="label">Active Branches</span>
            <span class="value"><?php echo $bra['count']; ?> Sites</span>
            <span style="font-size: 0.8rem; color: var(--secondary);">Nairobi, Mombasa, Eldoret</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--success);">
            <span class="label">System Uptime</span>
            <span class="value">99.9%</span>
            <span style="font-size: 0.8rem; color: var(--success);"><i class="fas fa-shield-alt"></i> Tustar Co. Secure</span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Revenue by Branch Chart (Simulated) -->
        <div class="card">
            <h3 class="card-title">Revenue Distribution by Branch</h3>
            <div style="margin-top: 20px;">
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>Main Branch (Nairobi)</span>
                        <span>KSh 2.8M (65%)</span>
                    </div>
                    <div style="background: #eee; height: 10px; border-radius: 5px; overflow: hidden;">
                        <div style="background: var(--primary); width: 65%; height: 100%;"></div>
                    </div>
                </div>
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>Mombasa Branch</span>
                        <span>KSh 950K (22%)</span>
                    </div>
                    <div style="background: #eee; height: 10px; border-radius: 5px; overflow: hidden;">
                        <div style="background: var(--accent); width: 22%; height: 100%;"></div>
                    </div>
                </div>
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 5px;">
                        <span>Eldoret Branch</span>
                        <span>KSh 530K (13%)</span>
                    </div>
                    <div style="background: #eee; height: 10px; border-radius: 5px; overflow: hidden;">
                        <div style="background: var(--secondary); width: 13%; height: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clinical Trends -->
        <div class="card">
            <h3 class="card-title">Top 5 Diagnoses This Month (ICD-10)</h3>
            <table style="font-size: 0.9rem;">
                <thead>
                    <tr>
                        <th>Diagnosis</th>
                        <th>Cases</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Malaria (P. Falciparum)</td>
                        <td>142 Cases</td>
                        <td><i class="fas fa-caret-up" style="color: var(--danger);"></i> Higher</td>
                    </tr>
                    <tr>
                        <td>Upper Resp. Infection</td>
                        <td>89 Cases</td>
                        <td><i class="fas fa-caret-down" style="color: var(--success);"></i> Lower</td>
                    </tr>
                    <tr>
                        <td>Gastroenteritis</td>
                        <td>64 Cases</td>
                        <td><i class="fas fa-minus" style="color: var(--text-light);"></i> Stable</td>
                    </tr>
                    <tr>
                        <td>Hypertension Grade 1</td>
                        <td>42 Cases</td>
                        <td><i class="fas fa-caret-up" style="color: var(--danger);"></i> Higher</td>
                    </tr>
                    <tr>
                        <td>Diabetes Type 2</td>
                        <td>31 Cases</td>
                        <td><i class="fas fa-minus" style="color: var(--text-light);"></i> Stable</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detailed Ledger Export Area -->
    <div class="card" style="margin-top: 2rem;">
        <h3 class="card-title">Download Detailed Data Exports</h3>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-top: 1rem;">
            <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center;">
                <i class="fas fa-file-csv" style="font-size: 2rem; color: #43a047;"></i><br>
                <span style="font-size: 0.8rem;">Daily Cash Ledger</span><br>
                <a href="export.php?type=cash_ledger" style="font-size: 0.7rem; color: var(--primary);">Download CSV</a>
            </div>
            <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center;">
                <i class="fas fa-file-pdf" style="font-size: 2rem; color: #e53935;"></i><br>
                <span style="font-size: 0.8rem;">Pharmacy Expiry Report</span><br>
                <a href="export.php?type=pharmacy_expiry" style="font-size: 0.7rem; color: var(--primary);">View Report</a>
            </div>
            <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center;">
                <i class="fas fa-file-excel" style="font-size: 2rem; color: #1b5e20;"></i><br>
                <span style="font-size: 0.8rem;">NHIF Claims Summary</span><br>
                <a href="export.php?type=nhif_summary" style="font-size: 0.7rem; color: var(--primary);">Download XLSX</a>
            </div>
            <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center;">
                <i class="fas fa-hospital" style="font-size: 2rem; color: var(--secondary);"></i><br>
                <span style="font-size: 0.8rem;">Branch-wise Census</span><br>
                <a href="export.php?type=branch_census" style="font-size: 0.7rem; color: var(--primary);">Download CSV</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
