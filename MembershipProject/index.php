<?php
// index.php
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription-Based Membership Engine</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .hero {
            background-color: #2b7a78;
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 40px;
        }
        .hero h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.2em;
            max-width: 600px;
            margin: 0 auto 30px auto;
        }
        .hero .btn {
            background-color: #17252a;
            font-size: 1.1em;
            padding: 12px 25px;
            margin: 0 10px;
        }
        .hero .btn:hover {
            background-color: #3aafa9;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h2>Membership Engine</h2>
            <nav>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Dashboard</a> | 
                    <a href="auth/logout.php">Logout</a>
                <?php else: ?>
                    <a href="auth/login.php">Login</a> | 
                    <a href="auth/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <h1>Welcome to the Membership Engine</h1>
            <p>A simple, tiered subscription platform built with PHP and MySQL. Unlock premium content and exclusive features by upgrading your tier.</p>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
            <?php else: ?>
                <a href="auth/login.php" class="btn">Login Now</a>
                <a href="auth/register.php" class="btn">Create Account</a>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 20px; justify-content: space-between; flex-wrap: wrap;">
            <div class="card" style="flex: 1; min-width: 250px;">
                <h3 class="text-center">Basic Tier</h3>
                <p>Perfect for beginners. Access to fundamental introductory content and guides.</p>
                <div class="text-center"><span class="badge badge-basic">Free Forever</span></div>
            </div>
            
            <div class="card" style="flex: 1; min-width: 250px;">
                <h3 class="text-center">Premium Tier</h3>
                <p>For intermediate learners. Unlock advanced tutorials and detailed articles.</p>
                <div class="text-center"><span class="badge badge-premium">Upgrade</span></div>
            </div>
            
            <div class="card" style="flex: 1; min-width: 250px;">
                <h3 class="text-center">Pro Tier</h3>
                <p>For the experts. Full access to exclusive materials, architecture patterns, and 1-on-1 sessions.</p>
                <div class="text-center"><span class="badge badge-pro">Exclusive</span></div>
            </div>
        </div>
    </div>
</body>
</html>
