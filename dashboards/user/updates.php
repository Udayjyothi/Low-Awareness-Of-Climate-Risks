<?php
require_once '../../includes/session.php';
require_once '../../includes/db.php';
require_once '../../includes/functions.php';
requireRole('user');

$weatherUpdates = getWeatherUpdates($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Updates - User Dashboard</title>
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

        /* Dropdown Styles */
        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            color: white;
        }

        /* Background Image Section */
        .updates-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .updates-bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1534088568595-a066f410bcda?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .updates-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.88), rgba(52, 152, 219, 0.88));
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
            margin-bottom: 2.5rem;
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

        /* Weather Card Premium */
        .weather-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            margin-bottom: 1.5rem;
        }

        .weather-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .weather-header {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            padding: 1rem 1.5rem;
            color: white;
        }

        .weather-header h4 {
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0;
        }

        .weather-header i {
            margin-right: 8px;
        }

        .weather-body {
            padding: 1.5rem;
        }

        /* Weather Stats Grid */
        .weather-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.2rem;
        }

        .stat-card {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }

        .stat-icon {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .stat-icon i {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.3rem;
        }

        .stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
        }

        /* Warning Badge */
        .warning-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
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

        /* Weather Description */
        .weather-description {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        /* Weather Footer */
        .weather-footer {
            border-top: 1px solid #e0e0e0;
            padding-top: 1rem;
            margin-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .weather-date {
            font-size: 0.8rem;
            color: #95a5a6;
        }

        .weather-date i {
            margin-right: 5px;
            color: #2ecc71;
        }

        .weather-source {
            font-size: 0.8rem;
            color: #95a5a6;
        }

        .weather-source i {
            margin-right: 5px;
            color: #3498db;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
        }

        .empty-state i {
            font-size: 4rem;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #7f8c8d;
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
            .weather-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .weather-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<!-- Background Image Section -->
<div class="updates-bg">
    <div class="updates-bg-image"></div>
    <div class="updates-overlay"></div>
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
                    <a class="nav-link active" href="updates.php">Weather Updates</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Resources</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="awareness.php">Awareness Tips</a></li>
                        <li><a class="dropdown-item" href="precautions.php">Safety Precautions</a></li>
                    </ul>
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
            <p>Real-time weather information and safety warnings for your region</p>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?php if(count($weatherUpdates) > 0): ?>
                    <?php foreach($weatherUpdates as $update): ?>
                        <div class="weather-card">
                            <div class="weather-header">
                                <h4>
                                    <i class="fas fa-map-marker-alt"></i> 
                                    <?php echo $update['location']; ?>
                                </h4>
                            </div>
                            <div class="weather-body">
                                <!-- Weather Statistics Grid -->
                                <div class="weather-stats">
                                    <div class="stat-card">
                                        <div class="stat-icon">
                                            <i class="fas fa-thermometer-half"></i>
                                        </div>
                                        <div class="stat-label">Temperature</div>
                                        <div class="stat-value"><?php echo $update['temperature']; ?>C</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-icon">
                                            <i class="fas fa-tint"></i>
                                        </div>
                                        <div class="stat-label">Humidity</div>
                                        <div class="stat-value"><?php echo $update['humidity']; ?>%</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-icon">
                                            <i class="fas fa-cloud-sun"></i>
                                        </div>
                                        <div class="stat-label">Condition</div>
                                        <div class="stat-value"><?php echo $update['weather_condition']; ?></div>
                                    </div>
                                </div>

                                <!-- Warning Level -->
                                <?php if($update['warning_level']): ?>
                                    <div class="warning-badge warning-<?php echo strtolower($update['warning_level']); ?>">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <?php echo $update['warning_level']; ?> Warning Level
                                    </div>
                                <?php endif; ?>

                                <!-- Description -->
                                <div class="weather-description">
                                    <?php echo $update['description']; ?>
                                </div>

                                <!-- Footer -->
                                <div class="weather-footer">
                                    <span class="weather-date">
                                        <i class="fas fa-calendar-alt"></i> 
                                        Updated: <?php echo date('F j, Y, g:i a', strtotime($update['created_at'])); ?>
                                    </span>
                                    <span class="weather-source">
                                        <i class="fas fa-check-circle"></i> 
                                        Official Weather Bulletin
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-cloud-sun"></i>
                        <h3>No Weather Updates Available</h3>
                        <p>Check back later for real-time weather information and warnings.</p>
                        <p class="small" style="margin-top: 1rem;">Weather updates are posted by authorized department users.</p>
                    </div>
                <?php endif; ?>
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
                    <li><a href="updates.php">Weather Updates</a></li>
                    <li><a href="awareness.php">Awareness</a></li>
                    <li><a href="precautions.php">Precautions</a></li>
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