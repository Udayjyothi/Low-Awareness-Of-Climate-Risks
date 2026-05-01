<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireRole('department');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $location = $_POST['location'];
    $temperature = $_POST['temperature'];
    $humidity = $_POST['humidity'];
    $weather_condition = $_POST['weather_condition'];
    $warning_level = $_POST['warning_level'];
    $description = $_POST['description'];
    
    $stmt = $pdo->prepare("INSERT INTO weather_updates (location, temperature, humidity, weather_condition, warning_level, description, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$location, $temperature, $humidity, $weather_condition, $warning_level, $description, $_SESSION['user_id']]);
    
    $success = "Weather update posted successfully!";
}

$updates = getWeatherUpdates($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Updates - Department Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }

        /* Navbar Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
        }

        .navbar-scrolled {
            background: white;
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
            padding: 0.7rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2ecc71, #3498db);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 80%;
        }

        .nav-link:hover {
            color: #2ecc71 !important;
            transform: translateY(-2px);
        }

        /* Background Image Section */
        .weather-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .weather-bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1504608524841-42fe6f032b8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .weather-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.85), rgba(52, 152, 219, 0.85));
        }

        /* Main Content */
        .main-wrapper {
            position: relative;
            z-index: 1;
            padding: 100px 0 60px 0;
            min-height: 100vh;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .page-header p {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
        }

        /* Cards Premium */
        .premium-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            margin-bottom: 2rem;
        }

        .premium-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .card-header-premium {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            padding: 1.2rem 1.5rem;
            color: white;
            border: none;
        }

        .card-header-premium h3 {
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0;
        }

        .card-header-premium i {
            margin-right: 8px;
        }

        .card-body-premium {
            padding: 1.8rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.9rem;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #2ecc71;
            font-size: 1rem;
            z-index: 1;
        }

        .form-control, .form-select {
            padding: 10px 15px 10px 42px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        textarea.form-control {
            padding-left: 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.1);
            outline: none;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            color: white;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(46, 204, 113, 0.3);
        }

        .alert-custom {
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: none;
        }

        .alert-success {
            background: #d1fae5;
            color: #059669;
        }

        /* Weather Update Items */
        .weather-item {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            border-left: 4px solid #2ecc71;
        }

        .weather-item:hover {
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateX(5px);
        }

        .weather-location {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .weather-location i {
            color: #2ecc71;
            margin-right: 8px;
        }

        .weather-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 0.8rem;
        }

        .weather-detail {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .weather-detail i {
            color: #3498db;
            width: 20px;
        }

        .warning-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
        }

        .warning-red {
            background: #fee2e2;
            color: #dc2626;
        }

        .warning-orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .warning-yellow {
            background: #fef3c7;
            color: #d97706;
        }

        .weather-description {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-top: 0.5rem;
        }

        .weather-date {
            font-size: 0.8rem;
            color: #95a5a6;
            margin-top: 0.5rem;
        }

        hr {
            margin: 1rem 0;
            border-color: #e0e0e0;
        }

        /* Footer */
        .premium-footer {
            background: rgba(10, 25, 34, 0.95);
            color: white;
            padding: 40px 0 20px 0;
            position: relative;
            z-index: 1;
            margin-top: 60px;
        }

        .footer-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .footer-links h5 {
            margin-bottom: 1rem;
            font-weight: 700;
            font-size: 1rem;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links ul li {
            margin-bottom: 0.5rem;
        }

        .footer-links ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .footer-links ul li a:hover {
            color: #2ecc71;
            padding-left: 5px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 8px;
            color: white;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #2ecc71;
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }
            .card-body-premium {
                padding: 1.2rem;
            }
        }
    </style>
</head>
<body>

<!-- Background Image Section -->
<div class="weather-bg">
    <div class="weather-bg-image"></div>
    <div class="weather-overlay"></div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="../../public/index.php">ClimateAware</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="weather_updates.php">Weather Updates</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="add_precautions.php">Add Precautions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../auth/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-wrapper">
    <div class="container">
        <div class="page-header">
            <h1>Weather Updates</h1>
            <p>Post real-time weather information and warnings for your region</p>
        </div>

        <div class="row">
            <div class="col-lg-5">
                <div class="premium-card">
                    <div class="card-header-premium">
                        <h3><i class="fas fa-cloud-sun"></i> Post Weather Update</h3>
                    </div>
                    <div class="card-body-premium">
                        <?php if(isset($success)): ?>
                            <div class="alert alert-custom alert-success">
                                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="form-group">
                                <label>Location</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" name="location" class="form-control" placeholder="Enter city/region name" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Temperature (C)</label>
                                        <div class="input-group-custom">
                                            <i class="fas fa-thermometer-half"></i>
                                            <input type="number" step="0.1" name="temperature" class="form-control" placeholder="e.g., 25.5" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Humidity (%)</label>
                                        <div class="input-group-custom">
                                            <i class="fas fa-tint"></i>
                                            <input type="number" step="0.1" name="humidity" class="form-control" placeholder="e.g., 65" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Weather Condition</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-cloud"></i>
                                    <select name="weather_condition" class="form-select" required>
                                        <option value="Sunny">Sunny</option>
                                        <option value="Cloudy">Cloudy</option>
                                        <option value="Rainy">Rainy</option>
                                        <option value="Stormy">Stormy</option>
                                        <option value="Foggy">Foggy</option>
                                        <option value="Snowy">Snowy</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Warning Level</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <select name="warning_level" class="form-select">
                                        <option value="">None</option>
                                        <option value="Yellow">Yellow - Be Aware</option>
                                        <option value="Orange">Orange - Be Prepared</option>
                                        <option value="Red">Red - Take Action</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" rows="4" class="form-control" placeholder="Provide detailed weather information and safety guidance..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-paper-plane"></i> Post Update
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="premium-card">
                    <div class="card-header-premium">
                        <h3><i class="fas fa-history"></i> Recent Weather Updates</h3>
                    </div>
                    <div class="card-body-premium">
                        <?php if(count($updates) > 0): ?>
                            <?php foreach($updates as $update): ?>
                                <div class="weather-item">
                                    <div class="weather-location">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo $update['location']; ?>
                                        <span class="weather-date" style="float: right;">
                                            <i class="fas fa-calendar-alt"></i> <?php echo date('M d, Y H:i', strtotime($update['created_at'])); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="weather-details">
                                        <span class="weather-detail">
                                            <i class="fas fa-thermometer-half"></i> <?php echo $update['temperature']; ?>C
                                        </span>
                                        <span class="weather-detail">
                                            <i class="fas fa-tint"></i> <?php echo $update['humidity']; ?>%
                                        </span>
                                        <span class="weather-detail">
                                            <i class="fas fa-cloud"></i> <?php echo $update['weather_condition']; ?>
                                        </span>
                                    </div>
                                    
                                    <?php if($update['warning_level']): ?>
                                        <div class="warning-badge warning-<?php echo strtolower($update['warning_level']); ?>">
                                            <i class="fas fa-exclamation-triangle"></i> 
                                            <?php echo $update['warning_level']; ?> Warning
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="weather-description">
                                        <?php echo $update['description']; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5" style="color: #95a5a6;">
                                <i class="fas fa-cloud-sun" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <p>No weather updates posted yet.</p>
                                <p class="small">Use the form on the left to post your first weather update.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="premium-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-3">
                <div class="footer-brand">ClimateAware</div>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-top: 0.5rem;">Empowering communities for climate action and environmental sustainability.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-3 footer-links">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="../../public/index.php">Home</a></li>
                    <li><a href="../../public/about.php">About Us</a></li>
                    <li><a href="../../public/climate.php">Climate Info</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-3 footer-links">
                <h5>Dashboard</h5>
                <ul>
                    <li><a href="dashboard.php">Overview</a></li>
                    <li><a href="weather_updates.php">Weather Updates</a></li>
                    <li><a href="add_precautions.php">Add Precautions</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-3 footer-links">
                <h5>Contact</h5>
                <ul>
                    <li><i class="fas fa-envelope"></i> info@climateaware.com</li>
                    <li><i class="fas fa-phone"></i> +1 234 567 8900</li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem;">&copy; 2024 ClimateAware. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
</script>
</body>
</html>