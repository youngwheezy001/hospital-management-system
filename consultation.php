<?php
require_once 'header.php';
require_once 'db.php';

$patient_id = isset($_GET['id']) ? $_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : ($patient_id ? 'consult' : 'list');

if (isset($_POST['save_consultation'])) {
    // Save consultation data
    $stmt = $conn->prepare("INSERT INTO consultations (patient_id, doctor_id, branch_id, complaints, history, diagnosis, diagnosis_code, treatment_plan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $doctor_id = 1; // Demo
    $branch_id = 1;
    $stmt->bind_param("iiisssss", $patient_id, $doctor_id, $branch_id, $_POST['complaints'], $_POST['history'], $_POST['diagnosis'], $_POST['icd10'], $_POST['plan']);
    
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>Consultation Completed! Prescription sent to Pharmacy.</div>";
        $action = 'list';
    } else {
        $message = "<div class='card' style='background: #ffebee; color: #b71c1c;'>Error: " . $conn->error . "</div>";
    }
}
?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Clinical Consultation Room</h2>
            <p style="color: var(--text-light);">Diagnosis, Treatment Protocol & Electronic Prescription</p>
        </div>
        <div>
            <?php if ($action == 'consult'): ?>
                <a href="consultation.php" class="btn" style="background: #f8f9fa;"><i class="fas fa-chevron-left"></i> Back to Queue</a>
            <?php else: ?>
                <div style="background: white; padding: 5px 15px; border-radius: 30px; border: 1px solid #eee; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 10px; height: 10px; background: var(--secondary); border-radius: 50%; opacity: 0.8;"></div>
                    <span style="font-size: 0.8rem; font-weight: 600; color: var(--secondary);">Physician Active: Admin</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($message)) echo $message; ?>

    <?php if ($action == 'consult'): ?>
        <?php
        // Fetch patient and latest triage
        $p_stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
        $p_stmt->bind_param("i", $patient_id);
        $p_stmt->execute();
        $p = $p_stmt->get_result()->fetch_assoc();

        $t_stmt = $conn->prepare("SELECT * FROM triage WHERE patient_id = ? ORDER BY created_at DESC LIMIT 1");
        $t_stmt->bind_param("i", $patient_id);
        $t_stmt->execute();
        $t = $t_stmt->get_result()->fetch_assoc();

        $is_fever = ($t && $t['temp'] >= 38);
        $is_high_bp = ($t && ($t['bp_sys'] >= 140 || $t['bp_dia'] >= 90));
        ?>
        <div style="display: grid; grid-template-columns: 1.2fr 2.8fr; gap: 2rem;">
            <!-- Patient File & Triage Dashboard -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="card" style="border-top: 5px solid var(--secondary);">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div class="user-avatar" style="width: 50px; height: 50px; font-size: 1.2rem; background: var(--secondary);">
                            <?php echo substr($p['first_name'], 0, 1); ?>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 2px;"><?php echo $p['first_name'] . ' ' . $p['last_name']; ?></h4>
                            <span style="font-size: 0.75rem; color: var(--text-light);"><?php echo $p['patient_number']; ?> | <?php echo $p['gender']; ?></span>
                        </div>
                    </div>
                    <hr style="border: none; border-top: 1px solid #eee; margin: 10px 0;">
                    <div style="font-size: 0.85rem; color: #555;">
                        <p style="margin-bottom: 8px;"><i class="fas fa-calendar-alt" style="width: 20px;"></i> Age: <?php echo date('Y') - date('Y', strtotime($p['dob'])); ?> Years</p>
                        <p><i class="fas fa-id-card" style="width: 20px;"></i> NHIF: <?php echo $p['nhif_number'] ?: 'None'; ?></p>
                    </div>
                </div>
                
                <div class="card" style="background: <?php echo $is_fever || $is_high_bp ? '#fff5f5' : '#f0fdfa'; ?>; border: 1px solid <?php echo $is_fever || $is_high_bp ? 'rgba(229, 57, 53, 0.2)' : 'rgba(0, 150, 136, 0.1)'; ?>;">
                    <h4 class="card-title" style="font-size: 0.85rem; border-bottom-color: rgba(0,0,0,0.05);"><i class="fas fa-stethoscope"></i> Latest Vitals Assessment</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 10px;">
                        <div style="padding: 10px; background: white; border-radius: 8px; border-left: 3px solid <?php echo $is_fever ? '#e53935' : 'var(--primary)'; ?>;">
                            <span style="font-size: 0.65rem; text-transform: uppercase; color: #777;">Temp</span><br>
                            <span style="font-weight: 700; color: <?php echo $is_fever ? '#e53935' : 'var(--secondary)'; ?>;"><?php echo $t['temp']; ?> °C</span>
                        </div>
                        <div style="padding: 10px; background: white; border-radius: 8px; border-left: 3px solid <?php echo $is_high_bp ? '#e53935' : 'var(--primary)'; ?>;">
                            <span style="font-size: 0.65rem; text-transform: uppercase; color: #777;">B.P</span><br>
                            <span style="font-weight: 700; color: <?php echo $is_high_bp ? '#e53935' : 'var(--secondary)'; ?>;"><?php echo $t['bp_sys'] . '/' . $t['bp_dia']; ?></span>
                        </div>
                        <div style="padding: 10px; background: white; border-radius: 8px; border-left: 3px solid var(--primary);">
                            <span style="font-size: 0.65rem; text-transform: uppercase; color: #777;">Pulse</span><br>
                            <span style="font-weight: 700; color: var(--secondary);"><?php echo $t['pulse']; ?> BPM</span>
                        </div>
                        <div style="padding: 10px; background: white; border-radius: 8px; border-left: 3px solid var(--primary);">
                            <span style="font-size: 0.65rem; text-transform: uppercase; color: #777;">BMI</span><br>
                            <span style="font-weight: 700; color: var(--secondary);"><?php echo round($t['bmi'], 1); ?></span>
                        </div>
                    </div>
                    <?php if ($is_fever || $is_high_bp): ?>
                        <div style="margin-top: 15px; padding: 10px; background: rgba(229, 57, 53, 0.1); border-radius: 6px; font-size: 0.75rem; color: #e53935; font-weight: 600; text-align: center; animation: pulse 2s infinite;">
                            <i class="fas fa-exclamation-triangle"></i> CLINICAL ALERT DETECTED
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Doctor Entry Command Center -->
            <div class="card" style="border-top: 5px solid var(--primary);">
                <form method="POST">
                    <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">
                    <h3 class="card-title" style="margin-bottom: 20px;"><i class="fas fa-file-medical-alt"></i> Consultation & Clinical Findings</h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Chief Complaints / Symptoms*</label>
                            <textarea name="complaints" required placeholder="Patient is reporting..." style="height: 80px; padding: 12px; border: 1px solid #ddd;"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Clinical History & Examination</label>
                            <textarea name="history" placeholder="Previous history, physical exam..." style="height: 80px; padding: 12px; border: 1px solid #ddd;"></textarea>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 15px;">
                        <div class="form-group">
                            <label>Primary Diagnosis Description*</label>
                            <input type="text" name="diagnosis" required placeholder="e.g. Malaria Tropica (Falciparum)" list="common_diagnoses" style="padding: 12px; border: 1px solid #ddd;">
                            <datalist id="common_diagnoses">
                                <option value="Malaria (P. Falciparum)">
                                <option value="Upper Respiratory Infection">
                                <option value="Gastroenteritis (Acute)">
                                <option value="Hypertension (Grade 1)">
                                <option value="Diabetes Mellitus Type 2">
                                <option value="UTI (Uncomplicated)">
                            </datalist>
                        </div>
                        <div class="form-group">
                            <label>ICD-10 Code</label>
                            <input type="text" name="icd10" placeholder="e.g. B50.9" style="padding: 12px; border: 1px solid #ddd;">
                        </div>
                    </div>
                    
                    <div style="margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h4 style="font-family: 'Outfit'; color: var(--secondary);"><i class="fas fa-prescription"></i> Medication & Treatment Plan</h4>
                            <button type="button" class="btn" style="padding: 4px 10px; font-size: 0.7rem; background: #f1f5f9; color: var(--primary);"><i class="fas fa-plus"></i> Add Item</button>
                        </div>
                        <textarea name="plan" required placeholder="e.g. Tab. Co-Artem 20/120mg (1x4) for 3 days STAT" style="height: 100px; padding: 12px; border: 1px solid #ddd;"></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-top: 25px;">
                        <button type="submit" name="save_consultation" class="btn btn-primary" style="grid-column: span 2; padding: 12px;">
                            <i class="fas fa-check-double"></i> Complete Encounter & Send Orders
                        </button>
                        <button type="button" onclick="window.location.href='lab.php?id=<?php echo $patient_id; ?>&action=order'" class="btn" style="background: rgba(38, 50, 56, 0.05); color: var(--secondary);">
                            <i class="fas fa-vial"></i> Order Lab
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Live Clinical Queue: Dr. Admin</h3>
            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <input type="text" placeholder="Search pending patients..." style="flex: 1; border: 1px solid #eee; border-radius: 8px; padding: 0 15px;">
                <button class="btn btn-primary" style="padding: 10px 25px;"><i class="fas fa-filter"></i></button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Acc No.</th>
                        <th>Patient Identity</th>
                        <th>Vitals Pulse</th>
                        <th>Branch Site</th>
                        <th>Workflow</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, t.temp, t.created_at as t_time 
                            FROM patients p 
                            JOIN triage t ON p.id = t.patient_id 
                            WHERE t.id = (SELECT MAX(id) FROM triage WHERE patient_id = p.id)
                            ORDER BY t.created_at DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $v_color = ($row['temp'] >= 38) ? "var(--danger)" : "var(--success)";
                            echo "<tr>";
                            echo "<td><span style='font-family: monospace;'>" . $row['patient_number'] . "</span></td>";
                            echo "<td><strong>" . $row['first_name'] . " " . $row['last_name'] . "</strong></td>";
                            echo "<td><span style='color: " . $v_color . "; font-weight: 600;'><i class='fas fa-thermometer-half'></i> " . $row['temp'] . " °C</span></td>";
                            echo "<td><span style='background: #f1f5f9; padding: 3px 8px; border-radius: 4px; font-size: 0.7rem;'>Main OPD</span></td>";
                            echo "<td><a href='consultation.php?id=" . $row['id'] . "&action=consult' class='btn btn-primary' style='padding: 6px 16px; font-size: 0.8rem;'>Start Encounter</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No patients currently queued for consultation.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>


<?php require_once 'footer.php'; ?>
