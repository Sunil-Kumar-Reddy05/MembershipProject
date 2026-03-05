<?php
// dashboard.php
require_once 'config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Always fetch the freshest subscription type from DB to handle admin upgrades
$stmt = mysqli_prepare($conn, "SELECT subscription FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $current_subscription);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Update session with fresher data
$_SESSION['subscription'] = $current_subscription;

// Function to check if a user has access to a specific tier level
function hasAccess($user_tier, $required_tier) {
    if ($user_tier === 'Pro') return true;
    if ($user_tier === 'Premium' && in_array($required_tier, ['Basic', 'Premium'])) return true;
    if ($user_tier === 'Basic' && $required_tier === 'Basic') return true;
    return false;
}

// Fetch all available content
$content_query = "SELECT * FROM content";
$result = mysqli_query($conn, $content_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Membership Engine</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <h2>Membership Engine</h2>
            <nav>
                <a href="index.php">Home</a> | 
                <?php if($current_subscription === 'Pro' && $user_id === 1): // Simple check for Admin Menu ?>
                    <a href="admin/index.php">Admin Panel</a> | 
                <?php endif; ?>
                <a href="auth/logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        
        <div class="card" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; padding: 20px;">
            <div>
                <h2 style="margin-bottom: 5px;">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h2>
                <p style="margin-bottom: 0;">Explore your content below.</p>
            </div>
            <div style="text-align: right;">
                <p style="margin-bottom: 5px; font-weight: bold;">Current Plan:</p>
                <?php
                if ($current_subscription === 'Basic') {
                    echo '<span class="badge badge-basic" style="font-size: 1.2em;">Basic</span>';
                } elseif ($current_subscription === 'Premium') {
                    echo '<span class="badge badge-premium" style="font-size: 1.2em;">Premium</span>';
                } elseif ($current_subscription === 'Pro') {
                    echo '<span class="badge badge-pro" style="font-size: 1.2em;">Pro Member 🏅</span>';
                }
                ?>
            </div>
        </div>

        <h3 style="margin-bottom: 20px;">Available Content</h3>
        
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                
                <div class="card">
                    <h4><?php echo htmlspecialchars($row['title']); ?> 
                        <span class="badge badge-<?php echo strtolower($row['required_tier']); ?>" style="float: right;">
                            <?php echo $row['required_tier']; ?>
                        </span>
                    </h4>
                    <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">
                    
                    <?php if (hasAccess($current_subscription, $row['required_tier'])): ?>
                        <!-- Content unlocked -->
                        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                        <a href="#" class="btn btn-secondary" style="font-size: 0.9em; padding: 5px 10px;">Read More</a>
                    <?php else: ?>
                        <!-- Content Locked -->
                        <div class="locked-content">
                            <span class="locked-icon">🔒</span>
                            <p><strong>Upgrade Required</strong></p>
                            <p style="font-size: 0.9em; color: #666;">You need a <strong><?php echo $row['required_tier']; ?></strong> subscription to view this content.</p>
                            <a href="#" class="btn btn-danger" style="margin-top: 10px;">Upgrade Now</a>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p>No content available.</p>
        <?php endif; ?>
        
    </div>
</body>
</html>
