<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

if (isLoggedIn()) {
    header('Location: ../dashboards/' . $_SESSION['role'] . '/dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $department_name = $_POST['department_name'] ?? '';
    
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already exists';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($role === 'department') {
                $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role, department_name) VALUES (?, ?, ?, ?, ?)");
                $result = $stmt->execute([$fullname, $email, $hashed_password, $role, $department_name]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
                $result = $stmt->execute([$fullname, $email, $hashed_password, $role]);
            }
            
            if ($result) {
                $success = 'Account created successfully! You can now login.';
                echo '<meta http-equiv="refresh" content="2;url=login.php">';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - ClimateAware</title>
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
            min-height: 100vh;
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

        /* Background Image Section */
        .signup-hero {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .signup-bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .signup-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.88), rgba(52, 152, 219, 0.88));
        }

        /* Main Content */
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 0;
            position: relative;
            z-index: 1;
        }

        /* Signup Card Premium */
        .signup-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            overflow: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .signup-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.25);
        }

        .signup-header {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .signup-header h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .signup-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .signup-body {
            padding: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            display: block;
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
            font-size: 1.1rem;
            z-index: 1;
        }

        .form-control, .form-select {
            padding: 12px 15px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-select {
            padding: 12px 15px 12px 45px;
            cursor: pointer;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.1);
            outline: none;
        }

        .btn-signup {
            background: linear-gradient(135deg, #2ecc71, #3498db);
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(46, 204, 113, 0.3);
        }

        .alert-custom {
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: none;
        }

        .alert-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .alert-success {
            background: #d1fae5;
            color: #059669;
        }

        .signup-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .signup-footer a {
            color: #2ecc71;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .signup-footer a:hover {
            color: #27ae60;
            text-decoration: underline;
        }

        /* Features Section */
        .features-row {
            margin-top: 3rem;
        }

        .feature-mini {
            text-align: center;
            padding: 1rem;
            background: rgba(255,255,255,0.9);
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .feature-mini:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .feature-mini i {
            font-size: 2rem;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .feature-mini h5 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }

        /* Footer */
        .premium-footer {
            background: rgba(10, 25, 34, 0.95);
            color: white;
            padding: 40px 0 20px 0;
            position: relative;
            z-index: 1;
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

        /* Role specific field */
        #departmentField {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .signup-card {
                margin: 0 20px;
            }
            .signup-header h3 {
                font-size: 1.5rem;
            }
            .signup-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<!-- Background Image Section -->
<div class="signup-hero">
    <div class="signup-bg-image"></div>
    <div class="signup-overlay"></div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="../public/index.php">ClimateAware</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../public/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../public/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../public/climate.php">Climate Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="signup.php">Sign Up</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="signup-card">
                    <div class="signup-header">
                        <h3>Create an Account</h3>
                        <p>Join the climate action movement today</p>
                    </div>
                    <div class="signup-body">
                        <?php if($error): ?>
                            <div class="alert alert-custom alert-danger">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        <?php if($success): ?>
                            <div class="alert alert-custom alert-success">
                                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="signupForm">
                            <div class="form-group">
                                <label>Full Name</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="fullname" class="form-control" placeholder="Enter your full name" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Email Address</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Password</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-check-circle"></i>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Register as</label>
                                <div class="input-group-custom">
                                    <i class="fas fa-users"></i>
                                    <select name="role" id="role" class="form-select" onchange="toggleRoleFields()">
                                        <option value="user">General User</option>
                                        <option value="department">Department User</option>
                                        <option value="admin">Administrator</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Department Name Field -->
                            <div id="departmentField" style="display: none;">
                                <div class="form-group">
                                    <label>Department Name</label>
                                    <div class="input-group-custom">
                                        <i class="fas fa-building"></i>
                                        <input type="text" name="department_name" class="form-control" placeholder="e.g., Meteorological Department">
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-signup">
                                <i class="fas fa-user-plus"></i> Sign Up
                            </button>
                        </form>
                        
                        <div class="signup-footer">
                            <p>Already have an account? <a href="login.php">Login here</a></p>
                        </div>
                    </div>
                </div>
                
                <!-- Mini Features -->
                <div class="row features-row g-3">
                    <div class="col-4">
                        <div class="feature-mini">
                            <i class="fas fa-globe-americas"></i>
                            <h5>Global Impact</h5>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-mini">
                            <i class="fas fa-leaf"></i>
                            <h5>Sustainable</h5>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="feature-mini">
                            <i class="fas fa-hand-holding-heart"></i>
                            <h5>Community</h5>
                        </div>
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
                    <li><a href="../public/index.php">Home</a></li>
                    <li><a href="../public/about.php">About Us</a></li>
                    <li><a href="../public/climate.php">Climate Info</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-3 footer-links">
                <h5>Account</h5>
                <ul>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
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

    function toggleRoleFields() {
        const role = document.getElementById('role').value;
        const departmentField = document.getElementById('departmentField');
        
        if (role === 'department') {
            departmentField.style.display = 'block';
        } else {
            departmentField.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleRoleFields();
        
        const passwordInput = document.querySelector('input[name="password"]');
        const confirmInput = document.querySelector('input[name="confirm_password"]');
        
        function validatePassword() {
            if (passwordInput.value !== confirmInput.value) {
                confirmInput.setCustomValidity('Passwords do not match');
            } else {
                confirmInput.setCustomValidity('');
            }
        }
        
        passwordInput.addEventListener('change', validatePassword);
        confirmInput.addEventListener('keyup', validatePassword);
    });
</script>
</body>
</html>