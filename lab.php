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

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.8rem; color: var(--secondary);">Laboratory Information System (LIS)</h2>
            <p style="color: var(--text-light);">Diagnostic Requests, Sample Processing & High-Fidelity Results</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="lab.php?action=queue" class="btn <?php echo ($action == 'queue' || $action == 'entry') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'queue' || $action == 'entry') ? 'var(--primary)' : '#f8f9fa'; ?>; color: <?php echo ($action == 'queue' || $action == 'entry') ? 'white' : 'inherit'; ?>;">
                <i class="fas fa-vials"></i> Worklist Queue
            </a>
            <a href="lab.php?action=history" class="btn <?php echo ($action == 'history') ? 'btn-primary' : ''; ?>" style="background: <?php echo ($action == 'history') ? 'var(--primary)' : '#f8f9fa'; ?>; color: <?php echo ($action == 'history') ? 'white' : 'inherit'; ?>;">
                <i class="fas fa-file-medical"></i> Results History
            </a>
        </div>
    </div>

    <?php echo $message; ?>

    <!-- Lab Statistics -->
    <?php if ($action == 'queue'): ?>
    <div class="stat-grid" style="margin-bottom: 2rem;">
        <div class="stat-card" style="border-bottom: 4px solid var(--accent);">
            <span class="label">Pending Tests</span>
            <span class="value">12 Requests</span>
            <span style="font-size: 0.8rem; color: var(--text-light);">Awaiting Processing</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--danger);">
            <span class="label">STAT Emergency</span>
            <span class="value">3 Urgent</span>
            <span style="font-size: 0.8rem; color: var(--danger);"><i class="fas fa-bolt"></i> Immediate Action</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--success);">
            <span class="label">Completed Today</span>
            <span class="value">42 Results</span>
            <span style="font-size: 0.8rem; color: var(--success);"><i class="fas fa-check-double"></i> Published to Doctors</span>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($action == 'entry'): ?>
        <?php $request_id = $_GET['id']; ?>
        <div class="card" style="max-width: 900px; margin: 0 auto; border-top: 5px solid var(--primary);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <div>
                    <h3 class="card-title">Laboratory Findings Entry</h3>
                    <p style="font-size: 0.9rem; color: var(--text-light);">Ref: <strong>LAB-<?php echo $request_id; ?></strong> | Patient: <strong>John Kamau</strong></p>
                </div>
                <span style="background: rgba(229, 57, 53, 0.1); color: #e53935; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">STAT PRIORITY</span>
            </div>
            
            <form method="POST">
                <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="font-weight: 600; color: var(--secondary);">Clinical Observations / Microscopy Findings</label>
                    <textarea name="results" required placeholder="Describe appearance, count, or specific findings..." style="height: 200px; font-family: inherit; font-size: 1rem; border: 1px solid #ddd;"></textarea>
                </div>
                <div class="form-group">
                    <label style="font-weight: 600; color: var(--secondary);">Final Lab Impression / Diagnosis</label>
                    <input type="text" name="impression" placeholder="e.g. Parasitemia ++ (Moderate Load)" style="padding: 12px; border: 1px solid #ddd;">
                </div>
                <div style="text-align: right; padding-top: 20px; border-top: 1px solid #eee; margin-top: 20px; display: flex; justify-content: flex-end; gap: 15px;">
                    <a href="lab.php" class="btn" style="background: transparent;">Cancel</a>
                    <button type="submit" name="save_results" class="btn btn-primary" style="padding-left: 30px; padding-right: 30px;">
                        <i class="fas fa-paper-plane"></i> Publish Results
                    </button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h3 class="card-title">Diagnostic Pipeline</h3>
            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <input type="text" placeholder="Search by Patient Name or Lab ID..." style="flex: 1; border: 1px solid #eee; border-radius: 8px; padding: 0 15px;">
                <button class="btn btn-primary" style="padding: 10px 25px;"><i class="fas fa-filter"></i> Apply Filter</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Specimen ID</th>
                        <th>Patient Identity</th>
                        <th>Investigation Required</th>
                        <th>Urgency</th>
                        <th>Pipeline Status</th>
                        <th>Interaction</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>LAB-981</td>
                        <td><strong>John Kamau</strong><br><small style="color: grey;">AS-5672</small></td>
                        <td>Malaria BS/MPS (Microscopy)</td>
                        <td><span style="color: var(--danger); background: rgba(229, 57, 53, 0.1); padding: 3px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold;">STAT</span></td>
                        <td><span style="background: rgba(2, 136, 209, 0.1); color: #0288d1; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">SAMPLE DRAWN</span></td>
                        <td><a href="lab.php?id=981&action=entry" class="btn btn-primary" style="padding: 6px 16px; font-size: 0.8rem;">Enter Findings</a></td>
                    </tr>
                    <tr>
                        <td>LAB-982</td>
                        <td><strong>Mary Waithera</strong><br><small style="color: grey;">AS-1102</small></td>
                        <td>Urinalysis (Full Panel)</td>
                        <td>Routine</td>
                        <td><span style="background: rgba(0,0,0,0.05); color: #777; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">PENDING COLLECTION</span></td>
                        <td><button class="btn" style="padding: 6px 16px; font-size: 0.8rem; background: #eee;">Collect Sample</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>

