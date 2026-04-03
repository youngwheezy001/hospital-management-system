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

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Doctor's Consultation</h2>
            <p style="color: var(--text-light);">Diagnosis, Treatment & Electronic Prescription</p>
        </div>
        <div>
            <?php if ($action == 'consult'): ?>
                <a href="consultation.php" class="btn" style="background: #eee;"><i class="fas fa-arrow-left"></i> Back to Queue</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($message)) echo $message; ?>

    <?php if ($action == 'consult'): ?>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
            <!-- Patient File Summary -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="card" style="border-left: 5px solid var(--primary);">
                    <h3 class="card-title">Patient Profile</h3>
                    <div style="font-size: 0.9rem; line-height: 1.6;">
                        <p><strong>Name:</strong> John Kamau</p>
                        <p><strong>Gender:</strong> Male (34Y)</p>
                        <p><strong>Patient No:</strong> AS-5672</p>
                    </div>
                </div>
                
                <div class="card" style="background: #fff8e1;">
                    <h3 class="card-title" style="color: #f57c00; border-bottom-color: #f57c00;">Nursing Triage Data</h3>
                    <div style="font-size: 0.9rem; display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <span>Temp: <strong>38.6 °C</strong></span>
                        <span>BP: <strong>135/85</strong></span>
                        <span>Pulse: <strong>92 bpm</strong></span>
                        <span>Weight: <strong>72 kg</strong></span>
                        <span>BMI: <strong>23.5</strong></span>
                    </div>
                    <p style="font-size: 0.85rem; margin-top: 10px; color: #555;"><i>Notes: Patient complains of severe headache for 3 days.</i></p>
                </div>
            </div>

            <!-- Doctor Entry Form -->
            <div class="card">
                <form method="POST">
                    <h3 class="card-title">Clinical Notes</h3>
                    <div class="form-group">
                        <label>Chief Complaints</label>
                        <textarea name="complaints" placeholder="What is the patient complaining about?" style="height: 60px;"></textarea>
                    </div>
                    <div class="form-group">
                        <label>History & Examination</label>
                        <textarea name="history" placeholder="Previous medical history and physical exam findings..." style="height: 100px;"></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Diagnosis (Full Description)</label>
                            <input type="text" name="diagnosis" placeholder="Malaria (P. Falciparum)">
                        </div>
                        <div class="form-group">
                            <label>ICD-10 Code (Optional)</label>
                            <input type="text" name="icd10" placeholder="B50.9">
                        </div>
                    </div>
                    
                    <h3 class="card-title" style="margin-top: 20px;">Treatment & Prescription</h3>
                    <div class="form-group">
                        <label>Prescription / Plan</label>
                        <textarea name="plan" placeholder="e.g. Tabet Co-Artem 20/120mg BID for 3 days..." style="height: 100px;"></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="submit" name="save_consultation" class="btn btn-primary" style="flex: 2;">Finish & Send to Pharmacy</button>
                        <button type="button" class="btn" style="flex: 1; border: 1px solid #ccc;"><i class="fas fa-microscope"></i> Order Lab Tests</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Consultation Queue (Doctor: Demo Admin)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient No.</th>
                        <th>Name</th>
                        <th>Triage Status</th>
                        <th>Vitals Summary</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>AS-5672</td>
                        <td><strong>John Kamau</strong></td>
                        <td><span style="color: var(--success);"><i class="fas fa-check-circle"></i> Vitals Ready</span></td>
                        <td><span style="font-size: 0.8rem; color: var(--danger);">Temp: 38.6°C</span></td>
                        <td><a href="consultation.php?id=1&action=consult" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">Start Consultation</a></td>
                    </tr>
                    <tr>
                        <td>AS-8812</td>
                        <td><strong>Mary Waithera</strong></td>
                        <td><span style="color: var(--success);"><i class="fas fa-check-circle"></i> Vitals Ready</span></td>
                        <td><span style="font-size: 0.8rem;">Temp: 36.8°C</span></td>
                        <td><a href="consultation.php?id=2&action=consult" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">Start Consultation</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
