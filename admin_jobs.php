<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/helpers.php';
session_start();

Auth::requireAdmin();

$jobs = $db->getAll('jobs');
$success = '';
$error = '';

// Handle job creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $pay_type = $_POST['pay_type'];
    $hourly_rate = floatval($_POST['hourly_rate'] ?? 0);
    $action_rate = floatval($_POST['action_rate'] ?? 0);
    
    if (empty($name) || empty($pay_type)) {
        $error = 'Please fill required fields';
    } else {
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $filename = uniqid() . '_' . time() . '_' . basename($_FILES['image']['name']);
            $target = 'uploads/jobs/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image = $target;
            }
        }
        
        $jobData = [
            'name' => $name,
            'description' => $description,
            'pay_type' => $pay_type,
            'hourly_rate' => $hourly_rate,
            'action_rate' => $action_rate,
            'image' => $image
        ];
        
        $db->insert('jobs', $jobData);
        $success = 'Job created successfully!';
        $jobs = $db->getAll('jobs'); // Refresh
    }
}

// Handle job deletion
if (isset($_GET['delete'])) {
    $db->delete('jobs', $_GET['delete']);
    header('Location: admin_jobs.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <div>
                <h1>&#128188; Job Management</h1>
                <p class="text-muted">Create and manage jobs</p>
            </div>
            <a href="admin.php" class="btn btn-secondary">Back to Admin</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Create Job -->
        <div class="card">
            <h2>Create New Job</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="create">
                
                <div class="form-group">
                    <label>Job Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Taxi Driver">
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe the job..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Pay Type *</label>
                    <select name="pay_type" required onchange="togglePayFields(this.value)">
                        <option value="hourly">Hourly</option>
                        <option value="action">Per Action</option>
                        <option value="hybrid">Hourly + Per Action</option>
                    </select>
                </div>
                
                <div class="form-group" id="hourly_field">
                    <label>Hourly Rate (€)</label>
                    <input type="number" name="hourly_rate" min="0" step="1" value="0" placeholder="50">
                </div>
                
                <div class="form-group" id="action_field" style="display:none;">
                    <label>Per Action Rate (€)</label>
                    <input type="number" name="action_rate" min="0" step="1" value="0" placeholder="15">
                    <small class="text-muted">e.g. per taxi ride, per delivery</small>
                </div>
                
                <div class="form-group">
                    <label>Job Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                
                <button type="submit" class="btn btn-primary">Create Job</button>
            </form>
        </div>
        
        <!-- Existing Jobs -->
        <div class="card">
            <h2>Existing Jobs (<?php echo count($jobs); ?>)</h2>
            <?php if (empty($jobs)): ?>
                <p class="text-muted">No jobs created yet</p>
            <?php else: ?>
                <div class="table-responsive mt-2">
                    <table>
                        <thead>
                            <tr>
                                <th>Job Name</th>
                                <th>Pay Type</th>
                                <th>Hourly Rate</th>
                                <th>Action Rate</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td><strong><?php echo Helpers::sanitize($job['name']); ?></strong></td>
                                    <td><span class="badge"><?php echo ucfirst($job['pay_type']); ?></span></td>
                                    <td><?php echo Helpers::formatMoney($job['hourly_rate'] ?? 0); ?></td>
                                    <td><?php echo Helpers::formatMoney($job['action_rate'] ?? 0); ?></td>
                                    <td>
                                        <a href="?delete=<?php echo $job['id']; ?>" class="link" onclick="return confirm('Delete this job?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    function togglePayFields(type) {
        const hourlyField = document.getElementById('hourly_field');
        const actionField = document.getElementById('action_field');
        
        if (type === 'hourly') {
            hourlyField.style.display = 'block';
            actionField.style.display = 'none';
        } else if (type === 'action') {
            hourlyField.style.display = 'none';
            actionField.style.display = 'block';
        } else { // hybrid
            hourlyField.style.display = 'block';
            actionField.style.display = 'block';
        }
    }
    </script>
</body>
</html>