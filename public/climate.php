<?php 
require_once '../includes/session.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$weatherUpdates = getWeatherUpdates($pdo, 10);
?>
<?php include '../includes/navbar.php'; ?>

<h1 class="text-center mb-4">Climate Information</h1>

<div class="row">
    <div class="col-md-8">
        <h3>Recent Weather Updates</h3>
        <?php foreach($weatherUpdates as $update): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5><?php echo $update['location']; ?></h5>
                    <p><strong>Temperature:</strong> <?php echo $update['temperature']; ?>°C</p>
                    <p><strong>Humidity:</strong> <?php echo $update['humidity']; ?>%</p>
                    <p><strong>Condition:</strong> <?php echo $update['weather_condition']; ?></p>
                    <?php if($update['warning_level']): ?>
                        <p class="text-danger"><strong>Warning Level:</strong> <?php echo $update['warning_level']; ?></p>
                    <?php endif; ?>
                    <p><?php echo $update['description']; ?></p>
                    <small class="text-muted">Posted: <?php echo $update['created_at']; ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h4>Climate Facts</h4>
                <ul>
                    <li>2023 was the warmest year on record</li>
                    <li>Sea levels have risen 8-9 inches since 1880</li>
                    <li>Carbon dioxide levels are higher than ever</li>
                    <li>Renewable energy is growing rapidly</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>