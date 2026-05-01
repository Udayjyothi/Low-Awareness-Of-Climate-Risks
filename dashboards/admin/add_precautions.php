<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $weather_type = $_POST['weather_type'];
    $severity = $_POST['severity'];
    
    $stmt = $pdo->prepare("INSERT INTO precautions (title, description, weather_type, severity, created_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $weather_type, $severity, $_SESSION['user_id']]);
    
    header('Location: dashboard.php?msg=added');
    exit();
}
?>
<?php include '../../includes/navbar.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Safety Precaution</h3>
            </div>
            <div class="card-body">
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
                            <option value="Wildfire">Wildfire</option>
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
                        <textarea name="description" rows="6" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Add Precaution</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>