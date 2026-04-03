<?php
require_once 'header.php';
require_once 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'queue';
$message = "";

if (isset($_POST['save_results'])) {
    // Save lab results logic
    $stmt = $conn->prepare("UPDATE lab_requests SET results = ?, status = 'completed', lab_tech_id = ? WHERE id = ?");
    $tech_id = 1; // Demo
    $stmt->bind_param("sii", $_POST['results'], $tech_id, $_POST['request_id']);
    
    if ($stmt->execute()) {
        $message = "<div class='card' style='background: #e8f5e9; color: #1b5e20;'>Lab Results Published!</div>";
        $action = 'queue';
    }
}
?>

<div class="fade-in">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Laboratory Management</h2>
            <p style="color: var(--text-light);">Test Requests, Sample Processing & Results Reporting</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="lab.php?action=queue" class="btn <?php echo ($action == 'queue') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'queue') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-vial"></i> Pending Requests
            </a>
            <a href="lab.php?action=history" class="btn <?php echo ($action == 'history') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'history') ? 'var(--primary)' : '#eee'; ?>;">
                <i class="fas fa-history"></i> Completed Tests
            </a>
        </div>
    </div>

    <?php echo $message; ?>

    <?php if ($action == 'entry'): ?>
        <?php $request_id = $_GET['id']; ?>
        <div class="card">
            <h3 class="card-title">Enter Lab Results (Test: Malaria Parasite)</h3>
            <p style="margin-bottom: 15px; font-size: 0.9rem; color: var(--text-light);">Patient: John Kamau | Requested by: Dr. Demo Admin</p>
            <form method="POST">
                <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                <div class="form-group">
                    <label>Laboratory Findings / Results</label>
                    <textarea name="results" required placeholder="Enter detailed findings here..." style="height: 150px;"></textarea>
                </div>
                <div class="form-group">
                    <label>Lab Impressions</label>
                    <input type="text" name="impression" placeholder="e.g. Parasitemia ++ (Moderate Load)">
                </div>
                <div style="text-align: right; padding-top: 10px; border-top: 1px solid #eee;">
                    <button type="submit" name="save_results" class="btn btn-primary">Publish & Send results to Doctor</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Worklist / Sampling Queue</h3>
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Patient Name</th>
                        <th>Test Required</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>LAB-981</td>
                        <td><strong>John Kamau</strong></td>
                        <td>Malaria BS/MPS</td>
                        <td><span style="color: var(--danger); font-weight: bold;">Stat</span></td>
                        <td><span style="background: #e1f5fe; color: #0288d1; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Sampling Done</span></td>
                        <td><a href="lab.php?id=981&action=entry" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">Enter Results</a></td>
                    </tr>
                    <tr>
                        <td>LAB-982</td>
                        <td><strong>Mary Waithera</strong></td>
                        <td>Urinalysis</td>
                        <td>Routine</td>
                        <td><span style="background: #eee; color: #777; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">Pending Collection</span></td>
                        <td><button class="btn btn" style="padding: 5px 15px; font-size: 0.8rem; background: #ddd;">Collect Sample</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
