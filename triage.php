<?php
require_once 'header.php';
require_once 'db.php';

$patient_id = isset($_GET['id']) ? $_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : ($patient_id ? 'entry' : 'list');

if (isset($_POST['save_triage'])) {
    $patient_id = $_POST['patient_id']; // Use the ID from the form
    // Save triage data
    $bmi = $_POST['weight'] / (($_POST['height']/100) * ($_POST['height']/100));
    $stmt = $conn->prepare("INSERT INTO triage (patient_id, nurse_id, branch_id, temp, bp_sys, bp_dia, pulse, spO2, weight, height, bmi, triage_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $nurse_id = 1; // Demo
    $branch_id = 1;
    $stmt->bind_param("iiidiiiiidds", $patient_id, $nurse_id, $branch_id, $_POST['temp'], $_POST['bp_sys'], $_POST['bp_dia'], $_POST['pulse'], $_POST['spO2'], $_POST['weight'], $_POST['height'], $bmi, $_POST['notes']);
    
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>Vitals Recorded! Patient queued for Doctor. BMI: ".round($bmi, 2)."</div>";
        $action = 'list';
    } else {
        $message = "<div class='card' style='background: #ffebee; color: #b71c1c;'>Error: " . $conn->error . "</div>";
    }
}
?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Triage & Vital Signs</h2>
            <p style="color: var(--text-light);">Primary Assessment, BMI Calculation & Clinical Risk Stratification</p>
        </div>
        <div>
            <?php if ($action == 'entry'): ?>
                <a href="triage.php" class="btn" style="background: #f8f9fa;"><i class="fas fa-chevron-left"></i> Back to Queue</a>
            <?php else: ?>
                <div style="background: white; padding: 5px 15px; border-radius: 30px; border: 1px solid #eee; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 10px; height: 10px; background: var(--success); border-radius: 50%; animation: pulse 2s infinite;"></div>
                    <span style="font-size: 0.8rem; font-weight: 600; color: var(--secondary);">Live Queue Tracking</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($message)) echo $message; ?>

    <?php if ($action == 'entry'): ?>
        <div class="card" style="border-top: 5px solid var(--primary);">
            <h3 class="card-title"><i class="fas fa-heartbeat"></i> Vital Signs Entry (Patient ID: <?php echo $patient_id; ?>)</h3>
            <form method="POST" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 25px;">
                <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                <div class="form-group">
                    <label>Body Temperature (°C)*</label>
                    <input type="number" step="0.1" name="temp" placeholder="e.g. 36.5" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Blood Pressure - Systolic (mmHg)*</label>
                    <input type="number" name="bp_sys" placeholder="e.g. 120" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Blood Pressure - Diastolic (mmHg)*</label>
                    <input type="number" name="bp_dia" placeholder="e.g. 80" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Heart Rate / Pulse (bpm)*</label>
                    <input type="number" name="pulse" placeholder="e.g. 72" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Oxygen Saturation (SpO2 %)*</label>
                    <input type="number" name="spO2" placeholder="e.g. 98" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Body Weight (kg)*</label>
                    <input type="number" step="0.1" name="weight" placeholder="e.g. 70.0" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Height (cm)*</label>
                    <input type="number" step="0.1" name="height" placeholder="e.g. 175.0" required style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Primary Complaints / Nurse Observations</label>
                    <textarea name="notes" placeholder="Briefly describe the patient's state..." style="height: 100px; padding: 12px; border: 1px solid #ddd;"></textarea>
                </div>
                
                <div style="grid-column: span 3; text-align: right; padding-top: 25px; border-top: 1px solid #eee; margin-top: 10px;">
                    <button type="submit" name="save_triage" class="btn btn-primary" style="padding-left: 40px; padding-right: 40px;">
                        Commit Vitals & Queue for Doctor <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                    </button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Pending Vitals Hub</h3>
            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <input type="text" placeholder="Filter by name or patient number..." style="flex: 1; border: 1px solid #eee; border-radius: 8px; padding: 0 15px;">
                <button class="btn btn-primary" style="padding: 10px 25px;"><i class="fas fa-search"></i></button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Accession No.</th>
                        <th>Patient Identity</th>
                        <th>Wait Duration</th>
                        <th>Clinical Site</th>
                        <th>Priority</th>
                        <th>Interaction</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT id, patient_number, first_name, last_name, created_at FROM patients ORDER BY created_at DESC LIMIT 10";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $wait_min = round((time() - strtotime($row['created_at'])) / 60);
                            $priority_color = ($wait_min > 30) ? "var(--warning)" : "var(--success)";
                            echo "<tr>";
                            echo "<td>" . $row['patient_number'] . "</td>";
                            echo "<td><strong>" . $row['first_name'] . " " . $row['last_name'] . "</strong></td>";
                            echo "<td>" . $wait_min . " mins</td>";
                            echo "<td>Main OPD Station</td>";
                            echo "<td><span style='background: " . $priority_color . "1a; color: " . $priority_color . "; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;'>ROUTINE</span></td>";
                            echo "<td><a href='triage.php?id=" . $row['id'] . "&action=entry' class='btn btn-primary' style='padding: 6px 16px; font-size: 0.8rem;'>Record Vitals</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Clinical queue is empty.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>


<?php require_once 'footer.php'; ?>
