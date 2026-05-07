<?php 
require_once 'db.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user stats
$stmt = $pdo->prepare("SELECT COUNT(*) as total_users FROM users");
$stmt->execute();
$total_users = $stmt->fetch()['total_users'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total_messages FROM contact_messages");
$stmt->execute();
$total_messages = $stmt->fetch()['total_messages'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cross-Border Research</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Your collaboration dashboard - Limited access research network</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>📊 Active Researchers</h3>
                <p style="font-size: 2rem;"><?php echo $total_users; ?></p>
            </div>
            
            <div class="stat-card">
                <h3>🎯 Remaining Slots</h3>
                <p style="font-size: 2rem;"><?php echo max(0, 50 - $total_users); ?>/50</p>
            </div>
            
            <div class="stat-card">
                <h3>📝 Your Applications</h3>
                <p style="font-size: 2rem;">0</p>
                <small>Submit your first proposal</small>
            </div>
        </div>
        
        <div class="info-cards" style="margin-top: 2rem;">
            <div class="card">
                <h3>📄 Submit Collaboration Proposal</h3>
                <p>Limited slots available. Submit your research proposal for review.</p>
                <button onclick="alert('Proposal submission form will open soon')" style="margin-top: 1rem;">Submit Proposal</button>
            </div>
            
            <div class="card">
                <h3>🔗 Find Partners</h3>
                <p>Browse limited list of verified researchers seeking collaboration.</p>
                <button onclick="alert('Partner directory coming soon')" style="margin-top: 1rem;">Browse Partners</button>
            </div>
            
            <div class="card">
                <h3>📚 Resources</h3>
                <p>Access grant writing guides, ethics clearance templates, and more.</p>
                <button onclick="alert('Resources page coming soon')" style="margin-top: 1rem;">Access Resources</button>
            </div>
        </div>
        
        <div class="contact-info" style="margin-top: 2rem; text-align: center;">
            <h3>Need Help?</h3>
            <p>Contact our collaboration coordinator: <strong>coordinator@crossborder.org</strong></p>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>
