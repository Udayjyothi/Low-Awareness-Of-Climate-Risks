<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireRole('user');

$awarenessTips = getAwarenessTips($pdo, 5);
$precautions = getPrecautions($pdo, 5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - ClimateAware</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="../../public/index.php">🌍 ClimateAware</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../../public/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../public/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../public/climate.php">Climate Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="updates.php">Weather Updates</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="awareness.php">Awareness</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="precautions.php">Precautions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../auth/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-4">
    <h1>Welcome, <?php echo $_SESSION['fullname']; ?>!</h1>
    <p class="lead">Your climate awareness dashboard</p>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4>Latest Awareness Tips</h4>
                </div>
                <div class="card-body">
                    <?php foreach($awarenessTips as $tip): ?>
                        <div class="mb-3">
                            <h5><?php echo $tip['title']; ?></h5>
                            <p><?php echo $tip['description']; ?></p>
                            <small class="text-muted">Category: <?php echo $tip['category']; ?></small>
                        </div>
                        <?php if($tip !== end($awarenessTips)): ?><hr><?php endif; ?>
                    <?php endforeach; ?>
                    <a href="awareness.php" class="btn btn-outline-success">View All Tips</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4>Safety Precautions</h4>
                </div>
                <div class="card-body">
                    <?php foreach($precautions as $precaution): ?>
                        <div class="mb-3">
                            <h5><?php echo $precaution['title']; ?></h5>
                            <p><?php echo $precaution['description']; ?></p>
                            <small class="text-muted">Weather: <?php echo $precaution['weather_type']; ?> | Severity: <?php echo $precaution['severity']; ?></small>
                        </div>
                        <?php if($precaution !== end($precautions)): ?><hr><?php endif; ?>
                    <?php endforeach; ?>
                    <a href="precautions.php" class="btn btn-outline-warning">View All Precautions</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
        <p>&copy; 2024 ClimateAware - Empowering Communities for Climate Action</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/script.js"></script>
</body>
</html>