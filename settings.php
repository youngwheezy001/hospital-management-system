<?php
require_once 'header.php';
require_once 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'branches';
$message = "";

// Save logic for Branches
if (isset($_POST['save_branch'])) {
    $stmt = $conn->prepare("INSERT INTO branches (name, location, contact) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['name'], $_POST['location'], $_POST['contact']);
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>Branch Added Successfully!</div>";
    }
}

// Save logic for Users
if (isset($_POST['save_user'])) {
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, role, branch_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $_POST['username'], $pass, $_POST['full_name'], $_POST['role'], $_POST['branch_id']);
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>User Created Successfully!</div>";
    }
}
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">System Settings</h2>
            <p style="color: var(--text-light);">Manage Branches, User Roles & Application Preferences</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="settings.php?action=branches" class="btn <?php echo ($action == 'branches') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'branches') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-hospital"></i> Branch Management
            </a>
            <a href="settings.php?action=users" class="btn <?php echo ($action == 'users') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'users') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-users-cog"></i> User Roles & Auth
            </a>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($action == 'branches'): ?>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
            <!-- Add Branch Form -->
            <div class="card">
                <h3 class="card-title">Add New Branch</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Branch Name*</label>
                        <input type="text" name="name" required placeholder="e.g. Afya Mombasa">
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" placeholder="e.g. Nyali, Mombasa">
                    </div>
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" name="contact" placeholder="07XXXXXXXX">
                    </div>
                    <button type="submit" name="save_branch" class="btn btn-primary" style="width: 100%;">Create Branch</button>
                </form>
            </div>

            <!-- Branch List -->
            <div class="card">
                <h3 class="card-title">Existing Branches</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Branch Name</th>
                            <th>Location</th>
                            <th>Contact</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM branches");
                        while($b = $res->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $b['id'] . "</td>";
                            echo "<td><strong>" . $b['name'] . "</strong></td>";
                            echo "<td>" . $b['location'] . "</td>";
                            echo "<td>" . $b['contact'] . "</td>";
                            echo "<td><span style='color: var(--success);'>Active</span></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($action == 'users'): ?>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
            <!-- Add User Form -->
            <div class="card">
                <h3 class="card-title">Create System User</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name*</label>
                        <input type="text" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label>Username*</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Password*</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="doctor">Doctor</option>
                            <option value="nurse">Nurse</option>
                            <option value="pharmacist">Pharmacist</option>
                            <option value="lab_tech">Lab Technician</option>
                            <option value="cashier">Cashier</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Assign to Branch</label>
                        <select name="branch_id">
                            <?php
                            $res = $conn->query("SELECT id, name FROM branches");
                            while($b = $res->fetch_assoc()) {
                                echo "<option value='".$b['id']."'>".$b['name']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="save_user" class="btn btn-primary" style="width: 100%;">Create User</button>
                </form>
            </div>

            <!-- User List -->
            <div class="card">
                <h3 class="card-title">System Personnel</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Branch</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT u.*, b.name as b_name FROM users u LEFT JOIN branches b ON u.branch_id = b.id");
                        while($u = $res->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>" . $u['full_name'] . "</strong></td>";
                            echo "<td>" . $u['username'] . "</td>";
                            echo "<td>" . strtoupper($u['role']) . "</td>";
                            echo "<td>" . $u['b_name'] . "</td>";
                            echo "<td><span style='color: var(--success);'>Active</span></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
