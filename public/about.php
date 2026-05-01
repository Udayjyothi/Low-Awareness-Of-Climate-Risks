<?php require_once '../includes/session.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - ClimateAware</title>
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

        /* Hero Section for About Page */
        .about-hero {
            position: relative;
            height: 50vh;
            min-height: 400px;
            background-image: url('https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 76px;
        }

        .about-hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.85), rgba(52, 152, 219, 0.85));
        }

        .about-hero-content {
            position: relative;
            z-index: 2;
        }

        .about-hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1rem;
            animation: fadeInDown 0.8s ease;
        }

        .about-hero-content p {
            font-size: 1.3rem;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* Section Styles */
        .section-padding {
            padding: 80px 0;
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
            font-size: 2.8rem;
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

        /* Mission Card */
        .mission-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            height: 100%;
            transition: all 0.3s ease;
        }

        .mission-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(46, 204, 113, 0.15);
        }

        .mission-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .mission-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .mission-card h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .mission-card p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        /* Features Section */
        .features-section {
            background: #f8f9fa;
        }

        .feature-item {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(46, 204, 113, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
        }

        .feature-icon i {
            font-size: 2rem;
            color: white;
        }

        .feature-item h4 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .feature-item p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        /* Team Section */
        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(46, 204, 113, 0.15);
        }

        .team-image {
            height: 300px;
            overflow: hidden;
        }

        .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .team-card:hover .team-image img {
            transform: scale(1.1);
        }

        .team-info {
            padding: 1.5rem;
            text-align: center;
        }

        .team-info h4 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .team-info p {
            color: #2ecc71;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .team-info .bio {
            color: #7f8c8d;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #2ecc71 0%, #3498db 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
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

        /* Image Gallery */
        .gallery-img {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .gallery-img:hover {
            transform: scale(1.03);
            box-shadow: 0 20px 40px rgba(46, 204, 113, 0.2);
        }

        .gallery-img img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-img:hover img {
            transform: scale(1.05);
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
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2rem;
        }

        .btn-premium {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 14px 42px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            display: inline-block;
            text-decoration: none;
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(46, 204, 113, 0.4);
            color: white;
        }

        /* Footer */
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

        /* Fade Up Animation */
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
            .about-hero-content h1 {
                font-size: 2.5rem;
            }
            .section-title h2 {
                font-size: 1.8rem;
            }
            .section-padding {
                padding: 50px 0;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">ClimateAware</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="about.php">About</a>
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

<!-- Hero Section -->
<section class="about-hero">
    <div class="about-hero-overlay"></div>
    <div class="about-hero-content">
        <h1>About ClimateAware</h1>
        <p>Empowering communities for a sustainable future</p>
    </div>
</section>

<!-- Mission Section -->
<div class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 fade-up">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>ClimateAware is dedicated to educating and empowering communities to take action against climate change. We provide real-time information, awareness tips, and safety precautions to help individuals and organizations make informed decisions for a healthier planet.</p>
                </div>
            </div>
            <div class="col-md-6 fade-up">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To create a world where communities are resilient, informed, and actively participating in climate action for a sustainable future. A world where every individual understands their role in protecting our planet.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- What We Offer Section -->
<section class="features-section">
    <div class="section-padding">
        <div class="container">
            <div class="section-title">
                <span class="subtitle">Our Services</span>
                <h2>What We Offer</h2>
                <p>Comprehensive solutions for climate awareness and action</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 fade-up">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-cloud-sun"></i>
                        </div>
                        <h4>Real-time Updates</h4>
                        <p>Live weather tracking and climate change indicators in your region with instant notifications.</p>
                    </div>
                </div>
                <div class="col-md-3 fade-up">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Awareness Content</h4>
                        <p>Educational resources and tips to help you understand and combat climate change effectively.</p>
                    </div>
                </div>
                <div class="col-md-3 fade-up">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-virus"></i>
                        </div>
                        <h4>Safety Precautions</h4>
                        <p>Essential guidelines and emergency protocols for extreme weather events and natural disasters.</p>
                    </div>
                </div>
                <div class="col-md-3 fade-up">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Community Action</h4>
                        <p>Engage with local communities and participate in climate action initiatives near you.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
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

<!-- Image Gallery Section -->
<div class="section-padding">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Our Impact</span>
            <h2>Climate Action in Action</h2>
            <p>See how we're making a difference around the world</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 fade-up">
                <div class="gallery-img">
                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tree Planting">
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="gallery-img">
                    <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Solar Energy">
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="gallery-img">
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Clean Water">
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="gallery-img">
                    <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Renewable Energy">
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="gallery-img">
                    <img src="https://images.unsplash.com/photo-1466611653911-95081537e5b7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Sustainable Farming">
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="gallery-img">
                    <img src="https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Wind Energy">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Team Section -->
<div class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Leadership</span>
            <h2>Meet Our Team</h2>
            <p>Dedicated experts working towards a sustainable future</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 fade-up">
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4>Dr. Sarah Johnson</h4>
                        <p>Climate Scientist</p>
                        <p class="bio">Leading climate research and data analysis for actionable insights.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 fade-up">
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4>Michael Chen</h4>
                        <p>Environmental Policy Expert</p>
                        <p class="bio">Advocating for sustainable policies and government action.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 fade-up">
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4>Emma Williams</h4>
                        <p>Community Outreach Director</p>
                        <p class="bio">Building partnerships and engaging communities worldwide.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 fade-up">
                <div class="team-card">
                    <div class="team-image">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team Member">
                    </div>
                    <div class="team-info">
                        <h4>Dr. James Wilson</h4>
                        <p>Sustainability Advisor</p>
                        <p class="bio">Expert in renewable energy and sustainable development.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Join Us in Making a Difference</h2>
            <p>Be part of the solution. Together, we can create a sustainable future for generations to come.</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="../auth/signup.php" class="btn-premium">Get Started Today</a>
            <?php else: ?>
                <a href="../dashboards/<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn-premium">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Footer -->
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