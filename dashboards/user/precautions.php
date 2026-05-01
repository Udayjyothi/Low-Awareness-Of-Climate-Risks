<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireRole('user');

$precautions = getPrecautions($pdo);
?>
<?php include '../../includes/navbar.php'; ?>

<h1>Safety Precautions</h1>
<p>Essential guidelines for extreme weather conditions</p>

<div class="row">
    <?php foreach($precautions as $precaution): ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $precaution['title']; ?></h5>
                    <p class="card-text"><?php echo $precaution['description']; ?></p>
                    <p><strong>Weather Type:</strong> <?php echo $precaution['weather_type']; ?></p>
                    <p><strong>Severity Level:</strong> 
                        <span class="badge bg-<?php 
                            echo $precaution['severity'] == 'Extreme' ? 'danger' : 
                                ($precaution['severity'] == 'High' ? 'warning' : 'info'); 
                        ?>">
                            <?php echo $precaution['severity']; ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../../includes/footer.php'; ?>