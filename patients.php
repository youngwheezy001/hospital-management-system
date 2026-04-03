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

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Patient Management</h2>
            <p style="color: var(--text-light);">Search, Register and Manage Patient Records</p>
        </div>
        <div>
            <?php if ($action == 'list'): ?>
                <a href="patients.php?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Register New Patient</a>
            <?php else: ?>
                <a href="patients.php?action=list" class="btn" style="background: #eee;"><i class="fas fa-arrow-left"></i> Back to List</a>
            <?php endif; ?>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($action == 'add'): ?>
        <div class="card">
            <h3 class="card-title">Registration Form (Kenyan National Standard)</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                <div class="form-group">
                    <label>First Name*</label>
                    <input type="text" name="fname" required placeholder="e.g. John">
                </div>
                <div class="form-group">
                    <label>Last Name*</label>
                    <input type="text" name="lname" required placeholder="e.g. Kamau">
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob">
                </div>
                <div class="form-group">
                    <label>ID Number / Passport*</label>
                    <input type="text" name="id_num" required placeholder="National ID or Passport No.">
                </div>
                <div class="form-group">
                    <label>NHIF / SHIF Number</label>
                    <input type="text" name="nhif" placeholder="NHIF/SHIF No. for insurance claims">
                </div>
                <div class="form-group">
                    <label>Phone Number*</label>
                    <input type="text" name="phone" required placeholder="e.g. 07XXXXXXXX">
                </div>
                <div class="form-group">
                    <label>Next of Kin Name*</label>
                    <input type="text" name="nok_name" required placeholder="e.g. Jane Doe">
                </div>
                <div class="form-group">
                    <label>Next of Kin Phone*</label>
                    <input type="text" name="nok_phone" required placeholder="e.g. 07XXXXXXXX">
                </div>
                <div class="form-group">
                    <label>Relationship*</label>
                    <input type="text" name="nok_rel" required placeholder="e.g. Spouse / Parent / Relative">
                </div>
                <div style="grid-column: span 2; text-align: right;">
                    <button type="submit" name="save_patient" class="btn btn-primary">Save & Register Patient</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Filter Records</h3>
            <div style="display: flex; gap: 15px; margin-top: 10px;">
                <input type="text" placeholder="Search by Name, ID, or Patient Number..." style="flex: 1;">
                <button class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">Recent Registrations</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient No.</th>
                        <th>Full Name</th>
                        <th>ID Number</th>
                        <th>Phone</th>
                        <th>Branch</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch real patients from the database
                    $sql = "SELECT * FROM patients ORDER BY created_at DESC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['patient_number'] . "</td>";
                            echo "<td><strong>" . $row['first_name'] . " " . $row['last_name'] . "</strong></td>";
                            echo "<td>" . $row['id_number'] . "</td>";
                            echo "<td>" . $row['phone'] . "</td>";
                            echo "<td>Main Branch</td>";
                            echo "<td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>";
                            echo "<td>";
                            echo "<a href='patient_profile.php?id=" . $row['id'] . "' title='View Profile' style='color: var(--primary); margin-right: 15px;'><i class='fas fa-eye'></i></a>";
                            echo "<a href='triage.php?id=" . $row['id'] . "&action=entry' title='Send to Triage' style='color: var(--secondary); margin-right: 15px;'><i class='fas fa-stethoscope'></i></a>";
                            echo "<a href='#' style='color: var(--text-light);'><i class='fas fa-edit'></i></a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>No patients registered yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
