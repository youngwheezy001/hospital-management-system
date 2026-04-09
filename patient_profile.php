<?php
require_once 'header.php';
require_once 'db.php';

$patient_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($patient_id === 0) {
    echo "<div class='card'>Patient not found. <a href='patients.php'>Back to list</a></div>";
    require_once 'footer.php';
    exit;
}

// Fetch Patient Details
$p_stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$p_stmt->bind_param("i", $patient_id);
$p_stmt->execute();
$patient = $p_stmt->get_result()->fetch_assoc();

if (!$patient) {
    echo "<div class='card'>Patient not found. <a href='patients.php'>Back to list</a></div>";
    require_once 'footer.php';
    exit;
}
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Patient Medical Record</h2>
            <p style="color: var(--text-light);">Comprehensive Clinical History for <strong><?php echo $patient['first_name'] . ' ' . $patient['last_name']; ?></strong></p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="triage.php?id=<?php echo $patient_id; ?>&action=entry" class="btn btn-primary"><i class="fas fa-stethoscope"></i> New Triage</a>
            <a href="consultation.php?id=<?php echo $patient_id; ?>&action=consult" class="btn" style="background: var(--secondary); color: white;"><i class="fas fa-user-md"></i> Start Consultation</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 2rem;">
        <!-- Left: Static Profile Info -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="text-align: center; border-top: 5px solid var(--primary);">
                <div class="user-avatar" style="width: 80px; height: 80px; font-size: 2rem; margin: 0 auto 15px;">
                    <?php echo substr($patient['first_name'], 0, 1); ?>
                </div>
                <h3 style="margin-bottom: 5px;"><?php echo $patient['first_name'] . ' ' . $patient['last_name']; ?></h3>
                <span style="font-size: 0.8rem; color: var(--text-light);">No: <?php echo $patient['patient_number']; ?></span>
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #eee;">
                <div style="text-align: left; font-size: 0.9rem;">
                    <p><strong>ID:</strong> <?php echo $patient['id_number']; ?></p>
                    <p><strong>NHIF:</strong> <?php echo $patient['nhif_number'] ?: 'N/A'; ?></p>
                    <p><strong>Phone:</strong> <?php echo $patient['phone']; ?></p>
                    <p><strong>DOB:</strong> <?php echo $patient['dob']; ?></p>
                </div>
            </div>

            <div class="card">
                <h4 class="card-title" style="font-size: 0.9rem;">Emergency Contact</h4>
                <p style="font-size: 0.85rem;"><strong><?php echo $patient['next_of_kin_name']; ?></strong><br>
                <?php echo isset($patient['next_of_kin_relationship']) ? $patient['next_of_kin_relationship'] : ''; ?><br>
                <?php echo $patient['next_of_kin_phone']; ?></p>
            </div>
        </div>

        <!-- Right: Clinical Timeline & Charts -->
        <div>
            <!-- Vitals Trend Chart (New Polish) -->
            <?php
            // Fetch Last 10 Triage Records for Charting
            $v_stmt = $conn->prepare("SELECT created_at, weight, bp_sys, bp_dia, pulse FROM triage WHERE patient_id = ? ORDER BY created_at ASC LIMIT 10");
            $v_stmt->bind_param("i", $patient_id);
            $v_stmt->execute();
            $v_res = $v_stmt->get_result();
            
            $dates = []; $weights = []; $bp_sys = []; $bp_dia = []; $pulses = [];
            while($v = $v_res->fetch_assoc()) {
                $dates[] = date('M d', strtotime($v['created_at']));
                $weights[] = $v['weight'];
                $bp_sys[] = $v['bp_sys'];
                $bp_dia[] = $v['bp_dia'];
                $pulses[] = $v['pulse'];
            }
            ?>
            
            <div class="card" style="margin-bottom: 2rem;">
                <h3 class="card-title"><i class="fas fa-chart-area"></i> Clinical Vitals Trends (Last 10 Visits)</h3>
                <div style="height: 250px;">
                    <canvas id="vitalsChart"></canvas>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title"><i class="fas fa-history"></i> Clinical Timeline</h3>
                
                <div class="timeline" style="position: relative; padding-left: 30px; margin-top: 20px;">
                    <div style="position: absolute; left: 10px; top: 0; bottom: 0; width: 2px; background: #eee;"></div>
                    
                    <?php
                    // Fetch combined history: Consultations + Triage
                    $sql = "SELECT 'consult' as type, created_at, diagnosis as title, treatment_plan as subtitle, doctor_id as provider 
                            FROM consultations WHERE patient_id = ? 
                            UNION 
                            SELECT 'triage' as type, created_at, 'Vitals Taken' as title, CONCAT('Weight: ', weight, 'kg, BP: ', bp_sys, '/', bp_dia) as subtitle, nurse_id as provider 
                            FROM triage WHERE patient_id = ? 
                            ORDER BY created_at DESC";
                    
                    $t_stmt = $conn->prepare($sql);
                    $t_stmt->bind_param("ii", $patient_id, $patient_id);
                    $t_stmt->execute();
                    $timeline = $t_stmt->get_result();

                    if ($timeline->num_rows > 0) {
                        while($entry = $timeline->fetch_assoc()) {
                            $icon = ($entry['type'] == 'consult') ? 'fa-user-md' : 'fa-heartbeat';
                            $color = ($entry['type'] == 'consult') ? 'var(--secondary)' : 'var(--primary)';
                            ?>
                            <div style="position: relative; margin-bottom: 30px;">
                                <div style="position: absolute; left: -29px; top: 0; width: 16px; height: 16px; border-radius: 50%; background: <?php echo $color; ?>; border: 4px solid white; box-shadow: 0 0 0 2px #eee;"></div>
                                <div style="font-size: 0.8rem; color: var(--text-light); margin-bottom: 5px;"><?php echo date('D, M d, Y - H:i', strtotime($entry['created_at'])); ?></div>
                                <div class="card" style="margin: 0; padding: 18px; background: #fafafa; border: 1px solid rgba(0,0,0,0.02);">
                                    <h4 style="margin-bottom: 5px; color: <?php echo $color; ?>; font-family: 'Outfit', sans-serif;"><i class="fas <?php echo $icon; ?>"></i> <?php echo $entry['title']; ?></h4>
                                    <p style="font-size: 0.9rem; color: #555;"><?php echo $entry['subtitle']; ?></p>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<p style='color: var(--text-light);'>No clinical history found for this patient.</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('vitalsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [
                {
                    label: 'Weight (kg)',
                    data: <?php echo json_encode($weights); ?>,
                    borderColor: '#263238',
                    backgroundColor: 'transparent',
                    borderWidth: 3,
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'Systolic BP',
                    data: <?php echo json_encode($bp_sys); ?>,
                    borderColor: '#009688',
                    backgroundColor: 'rgba(0, 150, 136, 0.05)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.4,
                    yAxisID: 'y1'
                },
                {
                    label: 'Diastolic BP',
                    data: <?php echo json_encode($bp_dia); ?>,
                    borderColor: '#4db6ac',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, font: { family: 'Inter' } } }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'Weight (kg)' },
                    grid: { display: false }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'BP (mmHg)' },
                    grid: { color: 'rgba(0,0,0,0.02)' }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

<?php require_once 'footer.php'; ?>

