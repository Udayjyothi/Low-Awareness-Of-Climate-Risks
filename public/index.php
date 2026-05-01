<?php
require_once '../includes/session.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClimateAware - Premium Climate Awareness Platform</title>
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
            background: #ffffff;
            overflow-x: hidden;
        }

        /* Premium Navbar */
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

        /* Premium Hero Section - Full Screen, No Box */
        .hero-section {
            position: relative;
            height: 100vh;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .hero-video-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.3), rgba(52, 152, 219, 0.3));
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
            padding: 0 2rem;
        }

        .hero-content h1 {
            font-size: 5.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease;
            text-shadow: 2px 2px 20px rgba(0,0,0,0.3);
            letter-spacing: -1px;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease 0.2s backwards;
            opacity: 0.95;
            line-height: 1.6;
        }

        .hero-buttons {
            animation: fadeInUp 0.8s ease 0.4s backwards;
        }

        .btn-premium {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 14px 42px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            margin: 0 0.5rem;
            font-size: 1rem;
            box-shadow: 0 5px 20px rgba(46, 204, 113, 0.3);
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(46, 204, 113, 0.4);
            color: white;
        }

        .btn-outline-premium {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 12px 38px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }

        .btn-outline-premium:hover {
            background: white;
            color: #2ecc71;
            transform: translateY(-3px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Premium Section Styles */
        .section-padding {
            padding: 100px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title .subtitle {
            color: #2ecc71;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .section-title h2 {
            font-size: 3rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .section-title p {
            color: #7f8c8d;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Premium Cards */
        .premium-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            height: 100%;
            position: relative;
        }

        .premium-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(46, 204, 113, 0.15);
        }

        .card-image {
            height: 250px;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .premium-card:hover .card-image img {
            transform: scale(1.1);
        }

        .card-content {
            padding: 2rem;
        }

        .card-content h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .card-content p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        /* Stats Section Premium */
        .stats-premium {
            background: linear-gradient(135deg, #2ecc71 0%, #3498db 100%);
            position: relative;
            overflow: hidden;
        }

        .stats-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.1;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
        }

        /* Feature Section with Icons */
        .feature-icon-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .feature-icon-box i {
            font-size: 2.5rem;
            color: white;
        }

        /* Image Content Sections */
        .content-section {
            padding: 100px 0;
            background: #f8f9fa;
        }

        .content-image {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .content-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .content-image:hover img {
            transform: scale(1.05);
        }

        .content-text h3 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .content-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #7f8c8d;
            margin-bottom: 1.5rem;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .feature-list li i {
            color: #2ecc71;
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%);
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(46,204,113,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-content h2 {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2rem;
        }

        /* Premium Footer */
        .premium-footer {
            background: #0a1922;
            color: white;
            padding: 60px 0 20px 0;
        }

        .footer-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .footer-links h5 {
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links ul li {
            margin-bottom: 0.8rem;
        }

        .footer-links ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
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
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 10px;
            color: white;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #2ecc71;
            transform: translateY(-3px);
        }
/* Premium Hero Section - Full Screen, No Box with Background Image */
.hero-section {
    position: relative;
    height: 100vh;
    width: 100%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}

.hero-bg-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('https://www.openaccessgovernment.org/wp-content/uploads/2023/08/iStock-1435661969-scaled.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    z-index: 0;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(46, 204, 113, 0.4), rgba(52, 152, 219, 0.4));
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 900px;
    padding: 0 2rem;
}

.hero-content h1 {
    font-size: 5.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    animation: fadeInUp 0.8s ease;
    text-shadow: 2px 2px 20px rgba(0,0,0,0.3);
    letter-spacing: -1px;
}

.hero-content p {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    animation: fadeInUp 0.8s ease 0.2s backwards;
    opacity: 0.95;
    line-height: 1.6;
}

.hero-buttons {
    animation: fadeInUp 0.8s ease 0.4s backwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
        /* Scroll animations */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .section-title h2 {
                font-size: 2rem;
            }
            .content-text h3 {
                font-size: 1.8rem;
            }
            .section-padding {
                padding: 50px 0;
            }
        }
    </style>
</head>
<body>

<!-- Premium Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">ClimateAware</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="climate.php">Climate Info</a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../dashboards/<?php echo $_SESSION['role']; ?>/dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../auth/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../auth/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../auth/signup.php">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Premium Hero Section - Full Screen, No Box with Background Image -->
<section class="hero-section">
    <div class="hero-bg-image"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Together for a<br>Sustainable Future</h1>
        <p>Join the global movement to combat climate change and protect our planet for future generations. Every action counts, no matter how small.</p>
        <div class="hero-buttons">
            <?php if (!isLoggedIn()): ?>
                <a href="../auth/signup.php" class="btn btn-premium">Join the Movement</a>
                <a href="#features" class="btn btn-outline-premium">Learn More</a>
            <?php else: ?>
                <a href="../dashboards/<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn btn-premium">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Section 1: Features -->
<div id="features" class="section-padding">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">What We Do</span>
            <h2>Our Climate Initiatives</h2>
            <p>Making a difference through collective action and awareness</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 fade-up">
                <div class="premium-card">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Real-time Updates">
                    </div>
                    <div class="card-content">
                        <div class="feature-icon-box">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Real-time Updates</h4>
                        <p>Stay informed with live weather tracking and climate change indicators in your region.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="premium-card">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Awareness Tips">
                    </div>
                    <div class="card-content">
                        <div class="feature-icon-box">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Awareness Tips</h4>
                        <p>Learn practical ways to reduce your carbon footprint and live sustainably.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="premium-card">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Safety Precautions">
                    </div>
                    <div class="card-content">
                        <div class="feature-icon-box">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Safety Precautions</h4>
                        <p>Essential guidelines to protect yourself during extreme weather events.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 2: Statistics -->
<section class="stats-premium">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Countries Reached</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Active Members</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Awareness Sessions</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Partner Organizations</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Latest Awareness Tips -->
<div class="section-padding">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Knowledge Hub</span>
            <h2>Latest Awareness Tips</h2>
            <p>Knowledge is the first step towards positive change</p>
        </div>
        <div class="row g-4">
            <?php 
            $tips = getAwarenessTips($pdo, 3);
            foreach($tips as $index => $tip): ?>
                <div class="col-md-4 fade-up" style="transition-delay: <?php echo $index * 0.1; ?>s">
                    <div class="premium-card">
                        <div class="card-content">
                            <div class="feature-icon-box" style="width: 60px; height: 60px;">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <h4><?php echo $tip['title']; ?></h4>
                            <p><?php echo substr($tip['description'], 0, 120) . '...'; ?></p>
                            <small style="color: #2ecc71;">Category: <?php echo $tip['category']; ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Section 4: Safety Precautions -->
<div class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Stay Protected</span>
            <h2>Safety Precautions</h2>
            <p>Be prepared, stay safe during extreme weather</p>
        </div>
        <div class="row g-4">
            <?php 
            $precautions = getPrecautions($pdo, 3);
            foreach($precautions as $index => $precaution): ?>
                <div class="col-md-4 fade-up" style="transition-delay: <?php echo $index * 0.1; ?>s">
                    <div class="premium-card">
                        <div class="card-content">
                            <div class="feature-icon-box" style="width: 60px; height: 60px;">
                                <i class="fas fa-umbrella"></i>
                            </div>
                            <h4><?php echo $precaution['title']; ?></h4>
                            <p><?php echo substr($precaution['description'], 0, 120) . '...'; ?></p>
                            <small style="color: #3498db;">Weather: <?php echo $precaution['weather_type']; ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Section 5: Renewable Energy -->
<div class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <div class="content-image">
                    <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Renewable Energy">
                </div>
            </div>
            <div class="col-lg-6 fade-up">
                <div class="content-text">
                    <h3>Renewable Energy Solutions</h3>
                    <p>Transitioning to renewable energy is crucial for reducing greenhouse gas emissions. Solar, wind, and hydroelectric power offer sustainable alternatives to fossil fuels.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Solar power installations reduced by 40%</li>
                        <li><i class="fas fa-check-circle"></i> Wind energy capacity growing annually</li>
                        <li><i class="fas fa-check-circle"></i> Affordable clean energy for communities</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 6: Reforestation -->
<div class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 fade-up">
                <div class="content-image">
                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Reforestation">
                </div>
            </div>
            <div class="col-lg-6 order-lg-1 fade-up">
                <div class="content-text">
                    <h3>Global Reforestation</h3>
                    <p>Trees are essential for absorbing CO2 and providing oxygen. Join our tree-planting initiatives and help restore forest ecosystems worldwide.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> 10 million trees planted globally</li>
                        <li><i class="fas fa-check-circle"></i> Biodiversity restoration projects</li>
                        <li><i class="fas fa-check-circle"></i> Community-led forest conservation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 7: Waste Management -->
<div class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <div class="content-image">
                    <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Waste Management">
                </div>
            </div>
            <div class="col-lg-6 fade-up">
                <div class="content-text">
                    <h3>Sustainable Waste Management</h3>
                    <p>Reduce, Reuse, Recycle - The three pillars of sustainable waste management. Learn how to minimize waste and embrace circular economy principles.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Zero waste communities</li>
                        <li><i class="fas fa-check-circle"></i> Plastic reduction initiatives</li>
                        <li><i class="fas fa-check-circle"></i> Composting programs</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 8: Water Conservation -->
<div class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 fade-up">
                <div class="content-image">
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Water Conservation">
                </div>
            </div>
            <div class="col-lg-6 order-lg-1 fade-up">
                <div class="content-text">
                    <h3>Water Conservation</h3>
                    <p>Freshwater resources are becoming scarce. Learn effective water conservation techniques to preserve this vital resource for future generations.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Rainwater harvesting systems</li>
                        <li><i class="fas fa-check-circle"></i> Water-efficient technologies</li>
                        <li><i class="fas fa-check-circle"></i> Community awareness programs</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 9: More Initiatives -->
<div class="content-section">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Get Involved</span>
            <h2>More Ways to Make an Impact</h2>
            <p>Every action creates a ripple effect of positive change</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 fade-up">
                <div class="premium-card">
                    <div class="card-content text-center">
                        <div class="feature-icon-box" style="margin: 0 auto 1.5rem auto;">
                            <i class="fas fa-bus"></i>
                        </div>
                        <h4>Green Transportation</h4>
                        <p>Promoting electric vehicles, cycling, and public transit to reduce emissions.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 fade-up">
                <div class="premium-card">
                    <div class="card-content text-center">
                        <div class="feature-icon-box" style="margin: 0 auto 1.5rem auto;">
                            <i class="fas fa-tractor"></i>
                        </div>
                        <h4>Sustainable Agriculture</h4>
                        <p>Supporting organic farming and eco-friendly food production methods.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 fade-up">
                <div class="premium-card">
                    <div class="card-content text-center">
                        <div class="feature-icon-box" style="margin: 0 auto 1.5rem auto;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Climate Education</h4>
                        <p>Empowering youth and communities through climate literacy programs.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 fade-up">
                <div class="premium-card">
                    <div class="card-content text-center">
                        <div class="feature-icon-box" style="margin: 0 auto 1.5rem auto;">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Policy Advocacy</h4>
                        <p>Working with governments for stronger environmental protection laws.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Make a Difference?</h2>
            <p>Join thousands of climate champions taking action today!</p>
            <?php if (!isLoggedIn()): ?>
                <a href="../auth/signup.php" class="btn btn-premium">Get Started Now</a>
            <?php else: ?>
                <a href="../dashboards/<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn btn-premium">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Premium Footer -->
<footer class="premium-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="footer-brand">ClimateAware</div>
                <p style="color: rgba(255,255,255,0.7); margin-top: 1rem;">Empowering communities for climate action and environmental sustainability.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 footer-links">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="climate.php">Climate Info</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4 footer-links">
                <h5>Account</h5>
                <ul>
                    <li><a href="../auth/login.php">Login</a></li>
                    <li><a href="../auth/signup.php">Sign Up</a></li>
                    <li><a href="../dashboards/user/dashboard.php">Dashboard</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-4 footer-links">
                <h5>Contact Us</h5>
                <ul>
                    <li><i class="fas fa-envelope"></i> info@climateaware.com</li>
                    <li><i class="fas fa-phone"></i> +1 234 567 8900</li>
                    <li><i class="fas fa-map-marker-alt"></i> Global Climate Center</li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-4 pt-3 border-top border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
            <p style="color: rgba(255,255,255,0.6);">&copy; 2024 ClimateAware. All rights reserved.</p>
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

    // Scroll animations
    const fadeElements = document.querySelectorAll('.fade-up');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    fadeElements.forEach(element => {
        observer.observe(element);
    });
</script>
</body>
</html>