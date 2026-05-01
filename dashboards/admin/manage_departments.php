<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
requireRole('admin');

// Handle department creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_department'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dept_name = $_POST['department_name'];
    
    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role, department_name) VALUES (?, ?, ?, 'department', ?)");
    $stmt->execute([$fullname, $email, $password, $dept_name]);
    header('Location: manage_departments.php');
    exit();
}

// Handle deletion
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'department'");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_departments.php');
    exit();
}

$stmt = $pdo->query("SELECT * FROM users WHERE role = 'department' ORDER BY created_at DESC");
$departments = $stmt->fetchAll();
?>
<?php include '../../includes/navbar.php'; ?>

<h1>Manage Departments</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Add Department</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Department Name</label>
                        <input type="text" name="department_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Head Full Name</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="add_department" class="btn btn-success w-100">Add Department</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Head</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($departments as $dept): ?>
                                <tr>
                                    <td><?php echo $dept['department_name']; ?></td>
                                    <td><?php echo $dept['fullname']; ?></td>
                                    <td><?php echo $dept['email']; ?></td>
                                    <td>
                                        <a href="?delete=<?php echo $dept['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure?')">Remove</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>