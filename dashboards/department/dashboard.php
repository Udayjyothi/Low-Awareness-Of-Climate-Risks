<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireRole('department');

$recentUpdates = getWeatherUpdates($pdo, 5);
?>
<?php include '../../includes/navbar.php'; ?>

<h1>Department Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['fullname']; ?> (<?php echo $_SESSION['department_name'] ?: 'Department'; ?>)</p>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4>Quick Actions</h4>
            </div>
            <div class="card-body">
                <a href="weather_updates.php" class="btn btn-info m-1">Post Weather Update</a>
                <a href="add_precautions.php" class="btn btn-warning m-1">Add Precaution</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4>Your Recent Updates</h4>
            </div>
            <div class="card-body">
                <?php foreach($recentUpdates as $update): ?>
                    <div>
                        <h6><?php echo $update['location']; ?> - <?php echo $update['weather_condition']; ?></h6>
                        <small><?php echo $update['created_at']; ?></small>
                    </div>
                    <?php if(!$loop->last): ?><hr><?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>