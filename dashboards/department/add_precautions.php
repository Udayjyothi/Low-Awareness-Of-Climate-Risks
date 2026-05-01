<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
requireRole('department');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $weather_type = $_POST['weather_type'];
    $severity = $_POST['severity'];
    
    $stmt = $pdo->prepare("INSERT INTO precautions (title, description, weather_type, severity, created_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $weather_type, $severity, $_SESSION['user_id']]);
    
    $success = "Precaution added successfully!";
}

$precautions = getPrecautions($pdo);
?>
<?php include '../../includes/navbar.php'; ?>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3>Add Safety Precaution</h3>
            </div>
            <div class="card-body">
                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Weather Type</label>
                        <select name="weather_type" class="form-control" required>
                            <option value="Heatwave">Heatwave</option>
                            <option value="Flood">Flood</option>
                            <option value="Storm">Storm</option>
                            <option value="Cyclone">Cyclone</option>
                            <option value="Drought">Drought</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Severity Level</label>
                        <select name="severity" class="form-control" required>
                            <option value="Low">Low</option>
                            <option value="Moderate">Moderate</option>
                            <option value="High">High</option>
                            <option value="Extreme">Extreme</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" rows="5" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Add Precaution</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3>Existing Precautions</h3>
            </div>
            <div class="card-body">
                <?php foreach($precautions as $precaution): ?>
                    <div class="mb-3">
                        <h5><?php echo $precaution['title']; ?></h5>
                        <p><?php echo substr($precaution['description'], 0, 100) . '...'; ?></p>
                        <small class="text-muted">Severity: <?php echo $precaution['severity']; ?> | Weather: <?php echo $precaution['weather_type']; ?></small>
                    </div>
                    <?php if(!$loop->last): ?><hr><?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>