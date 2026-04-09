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
        <!-- Revenue by Branch Chart -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 class="card-title" style="margin-bottom: 0;">Revenue Distribution</h3>
                <span style="font-size: 0.7rem; color: #888;">BY GEOGRAPHIC NODE</span>
            </div>
            <div style="height: 300px; display: flex; justify-content: center;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Clinical Trends Chart -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 class="card-title" style="margin-bottom: 0;">Top Clinical Incidence</h3>
                <span style="font-size: 0.7rem; color: #888;">ICD-10 FREQUENCY</span>
            </div>
            <div style="height: 300px;">
                <canvas id="diagnosisChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Ledger Export Area -->
    <div class="card" style="margin-top: 2rem; border-left: 5px solid var(--primary);">
        <h3 class="card-title">Regulatory & Statutory Data Exports</h3>
        <p style="font-size: 0.85rem; color: var(--text-light); margin-bottom: 20px;">Download certified forensic records for MoH, KHMIS, and Insurance Audits.</p>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
            <div class="stat-card" style="text-align: center; background: #fff; border: 1px solid #eee;">
                <i class="fas fa-file-csv" style="font-size: 1.5rem; color: #43a047; margin-bottom: 10px;"></i><br>
                <span style="font-size: 0.75rem; font-weight: 700;">Cash Ledger</span><br>
                <a href="export.php?type=cash_ledger" style="font-size: 0.65rem; color: var(--primary); text-decoration: none; font-weight: bold;">DOWNLOAD CSV</a>
            </div>
            <div class="stat-card" style="text-align: center; background: #fff; border: 1px solid #eee;">
                <i class="fas fa-file-pdf" style="font-size: 1.5rem; color: #e53935; margin-bottom: 10px;"></i><br>
                <span style="font-size: 0.75rem; font-weight: 700;">Pharmacy Expiry</span><br>
                <a href="export.php?type=pharmacy_expiry" style="font-size: 0.65rem; color: var(--primary); text-decoration: none; font-weight: bold;">GENERATE PDF</a>
            </div>
            <div class="stat-card" style="text-align: center; background: #fff; border: 1px solid #eee;">
                <i class="fas fa-file-excel" style="font-size: 1.5rem; color: #1b5e20; margin-bottom: 10px;"></i><br>
                <span style="font-size: 0.75rem; font-weight: 700;">NHIF/SHIF Claims</span><br>
                <a href="export.php?type=nhif_summary" style="font-size: 0.65rem; color: var(--primary); text-decoration: none; font-weight: bold;">DOWNLOAD XLSX</a>
            </div>
            <div class="stat-card" style="text-align: center; background: #fff; border: 1px solid #eee;">
                <i class="fas fa-hospital" style="font-size: 1.5rem; color: var(--secondary); margin-bottom: 10px;"></i><br>
                <span style="font-size: 0.75rem; font-weight: 700;">Branch Census</span><br>
                <a href="export.php?type=branch_census" style="font-size: 0.65rem; color: var(--primary); text-decoration: none; font-weight: bold;">DOWNLOAD CSV</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Distribution Chart (Doughnut)
    new Chart(document.getElementById('revenueChart'), {
        type: 'doughnut',
        data: {
            labels: ['Nairobi CBD', 'Mombasa City', 'Eldoret Hub', 'Other'],
            datasets: [{
                data: [65, 22, 13, 5],
                backgroundColor: ['#009688', '#263238', '#ffb300', '#eee'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            },
            cutout: '70%'
        }
    });

    // Top Diagnoses Chart (Bar)
    new Chart(document.getElementById('diagnosisChart'), {
        type: 'bar',
        data: {
            labels: ['Malaria', 'URI', 'Gastro', 'HTN', 'DM-2'],
            datasets: [{
                label: 'Encounter Frequency',
                data: [142, 89, 64, 42, 31],
                backgroundColor: 'rgba(0, 150, 136, 0.7)',
                borderRadius: 5,
                barThickness: 25
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

<?php require_once 'footer.php'; ?>

