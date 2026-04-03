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

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Triage Station</h2>
            <p style="color: var(--text-light);">Vital Signs Collection & Initial Assessment</p>
        </div>
        <div>
            <?php if ($action == 'entry'): ?>
                <a href="triage.php" class="btn" style="background: #eee;"><i class="fas fa-arrow-left"></i> Back to Queue</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($message)) echo $message; ?>

    <?php if ($action == 'entry'): ?>
        <div class="card">
            <h3 class="card-title">Enter Vitals (Patient ID: <?php echo $patient_id; ?>)</h3>
            <form method="POST" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
                <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                <div class="form-group">
                    <label>Temperature (°C)</label>
                    <input type="number" step="0.1" name="temp" placeholder="e.g. 36.5" required>
                </div>
                <div class="form-group">
                    <label>B.P - Systolic (mmHg)</label>
                    <input type="number" name="bp_sys" placeholder="e.g. 120" required>
                </div>
                <div class="form-group">
                    <label>B.P - Diastolic (mmHg)</label>
                    <input type="number" name="bp_dia" placeholder="e.g. 80" required>
                </div>
                <div class="form-group">
                    <label>Pulse (bpm)</label>
                    <input type="number" name="pulse" placeholder="e.g. 72" required>
                </div>
                <div class="form-group">
                    <label>Oxygen Saturation (%)</label>
                    <input type="number" name="spO2" placeholder="e.g. 98" required>
                </div>
                <div class="form-group">
                    <label>Weight (kg)</label>
                    <input type="number" step="0.1" name="weight" placeholder="e.g. 70.0" required>
                </div>
                <div class="form-group">
                    <label>Height (cm)</label>
                    <input type="number" step="0.1" name="height" placeholder="e.g. 175.0" required>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Triage Nurse Notes</label>
                    <textarea name="notes" placeholder="e.g. Patient complaining of severe headache and fever..." style="height: 100px;"></textarea>
                </div>
                
                <div style="grid-column: span 3; text-align: right; padding-top: 20px; border-top: 1px solid #eee;">
                    <button type="submit" name="save_triage" class="btn btn-primary">Save & Queue for Consultation</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Pending Vitals Queue</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient No.</th>
                        <th>Name</th>
                        <th>Waiting Since</th>
                        <th>Branch</th>
                        <th>Priority</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch real patients from the database
                    $sql = "SELECT id, patient_number, first_name, last_name, created_at FROM patients ORDER BY created_at DESC LIMIT 10";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['patient_number'] . "</td>";
                            echo "<td><strong>" . $row['first_name'] . " " . $row['last_name'] . "</strong></td>";
                            echo "<td>" . date('H:i A', strtotime($row['created_at'])) . "</td>";
                            echo "<td>Main Branch</td>";
                            echo "<td><span style='color: var(--success);'>Stable</span></td>";
                            echo "<td><a href='triage.php?id=" . $row['id'] . "&action=entry' class='btn btn-primary' style='padding: 5px 15px; font-size: 0.8rem;'>Take Vitals</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>No patients in queue. Please <a href='patients.php?action=add'>register a patient</a> first.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
