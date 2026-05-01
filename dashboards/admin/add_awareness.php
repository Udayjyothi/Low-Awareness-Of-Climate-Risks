<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    
    $stmt = $pdo->prepare("INSERT INTO awareness_tips (title, description, category, created_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $category, $_SESSION['user_id']]);
    
    header('Location: dashboard.php?msg=added');
    exit();
}
?>
<?php include '../../includes/navbar.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Awareness Tip</h3>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <option value="Environment">Environment</option>
                            <option value="Energy">Energy</option>
                            <option value="Transportation">Transportation</option>
                            <option value="Waste Management">Waste Management</option>
                            <option value="Water Conservation">Water Conservation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" rows="6" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Add Tip</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>