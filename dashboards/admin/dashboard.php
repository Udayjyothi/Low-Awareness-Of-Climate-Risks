<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
requireRole('admin');

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM awareness_tips");
$totalTips = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM precautions");
$totalPrecautions = $stmt->fetch()['total'];
?>
<?php include '../../includes/navbar.php'; ?>

<h1>Admin Dashboard</h1>
<p>Welcome, Administrator <?php echo $_SESSION['fullname']; ?>!</p>

<div class="row mt-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2><?php echo $totalUsers; ?></h2>
                <a href="manage_users.php" class="text-white">Manage Users →</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Awareness Tips</h5>
                <h2><?php echo $totalTips; ?></h2>
                <a href="add_awareness.php" class="text-white">Add New →</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Precautions</h5>
                <h2><?php echo $totalPrecautions; ?></h2>
                <a href="add_precautions.php" class="text-white">Add New →</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Departments</h5>
                <h2><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role='department'");
                    echo $stmt->fetch()['total']; 
                ?></h2>
                <a href="manage_departments.php" class="text-white">Manage →</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Quick Actions</h4>
            </div>
            <div class="card-body">
                <a href="add_awareness.php" class="btn btn-success m-1">Add Awareness Tip</a>
                <a href="add_precautions.php" class="btn btn-warning m-1">Add Precaution</a>
                <a href="manage_users.php" class="btn btn-primary m-1">Manage Users</a>
                <a href="manage_departments.php" class="btn btn-info m-1">Manage Departments</a>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>