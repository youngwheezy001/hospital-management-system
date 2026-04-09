<?php
require_once 'header.php';
require_once 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = "";

if (isset($_POST['save_patient'])) {
    // Extended save logic including Next of Kin
    $stmt = $conn->prepare("INSERT INTO patients (branch_id, patient_number, first_name, last_name, gender, dob, id_number, nhif_number, phone, next_of_kin_name, next_of_kin_phone, next_of_kin_relationship) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $branch_id = 1;
    $p_num = "AS-" . rand(1000, 9999);
    $stmt->bind_param("isssssssssss", $branch_id, $p_num, $_POST['fname'], $_POST['lname'], $_POST['gender'], $_POST['dob'], $_POST['id_num'], $_POST['nhif'], $_POST['phone'], $_POST['nok_name'], $_POST['nok_phone'], $_POST['nok_rel']);
    
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>Patient Registered Successfully! Patient No: $p_num</div>";
        $action = 'list';
    } else {
        $message = "<div class='card' style='background: #ffebee; color: #b71c1c;'>Error: " . $conn->error . "</div>";
    }
}
?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Health Records Management</h2>
            <p style="color: var(--text-light);">Comprehensive Patient Directory & Digital Enrollment</p>
        </div>
        <div>
            <?php if ($action == 'list'): ?>
                <a href="patients.php?action=add" class="btn btn-primary"><i class="fas fa-user-plus"></i> New Digital Enrollment</a>
            <?php else: ?>
                <a href="patients.php?action=list" class="btn" style="background: #f8f9fa;"><i class="fas fa-chevron-left"></i> Return to Registry</a>
            <?php endif; ?>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($action == 'add'): ?>
        <div class="card" style="border-top: 5px solid var(--primary); max-width: 900px; margin: 0 auto;">
            <h3 class="card-title">Electronic Health Record (EHR) Initialization</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 25px;">
                <div class="form-group">
                    <label>First Name*</label>
                    <input type="text" name="fname" required placeholder="e.g. John" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Last Name*</label>
                    <input type="text" name="lname" required placeholder="e.g. Kamau" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Biological Gender</label>
                    <select name="gender" style="padding: 12px; border: 1px solid #ddd;">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>National ID / Passport No.*</label>
                    <input type="text" name="id_num" required placeholder="Official Identity Number" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>NHIF / SHIF Card Number</label>
                    <input type="text" name="nhif" placeholder="For automated billing..." style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Contact Mobile*</label>
                    <input type="text" name="phone" required placeholder="e.g. 07XXXXXXXX" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <hr style="grid-column: span 2; margin: 10px 0; border: none; border-top: 1px solid #eee;">
                <div class="form-group">
                    <label>Emerg. Contact Name*</label>
                    <input type="text" name="nok_name" required placeholder="FullName" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Relationship*</label>
                    <input type="text" name="nok_rel" required placeholder="e.g. Spouse" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div class="form-group">
                    <label>Next of Kin Phone*</label>
                    <input type="text" name="nok_phone" required placeholder="07XXXXXXXX" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div style="grid-column: span 2; text-align: right; padding-top: 20px;">
                    <button type="submit" name="save_patient" class="btn btn-primary" style="padding-left: 40px; padding-right: 40px;">Finalize Enrollment</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Search Clinical Registry</h3>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <input type="text" placeholder="Search by Name, ID, or Accession #..." style="flex: 1; border: 1px solid #eee; border-radius: 8px; padding: 0 15px;">
                <button class="btn btn-primary" style="padding: 10px 25px;"><i class="fas fa-search"></i> Query Registry</button>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">Recent Registry Activity</h3>
            <table>
                <thead>
                    <tr>
                        <th>Acc #</th>
                        <th>Patient Full Identity</th>
                        <th>Identification</th>
                        <th>Contact No.</th>
                        <th>Home Branch</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM patients ORDER BY created_at DESC LIMIT 50";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><span style='font-family: monospace; color: var(--text-light);'>" . $row['patient_number'] . "</span></td>";
                            echo "<td><strong>" . $row['first_name'] . " " . $row['last_name'] . "</strong></td>";
                            echo "<td>" . $row['id_number'] . "</td>";
                            echo "<td>" . $row['phone'] . "</td>";
                            echo "<td><span style='background: #f1f5f9; padding: 3px 8px; border-radius: 4px; font-size: 0.7rem;'>Main Site</span></td>";
                            echo "<td>";
                            echo "<a href='patient_profile.php?id=" . $row['id'] . "' title='Clinical History' style='background: rgba(0, 150, 136, 0.1); color: var(--primary); padding: 5px 8px; border-radius: 6px; margin-right: 10px; font-size: 0.8rem;'><i class='fas fa-eye'></i> Profile</a>";
                            echo "<a href='triage.php?id=" . $row['id'] . "&action=entry' title='Vital Assessment' style='background: rgba(38, 50, 56, 0.1); color: var(--secondary); padding: 5px 8px; border-radius: 6px; font-size: 0.8rem;'><i class='fas fa-heartbeat'></i> Triage</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Registry is empty.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>

