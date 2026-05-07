<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cross-Border Research Collaboration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="hero">
            <h1>Limited Cross-Border Research Collaboration</h1>
            <p>Connecting researchers across boundaries with controlled, secure, and impactful partnerships</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="cta-button">Join Research Network</a>
            <?php else: ?>
                <a href="dashboard.php" class="cta-button">Go to Dashboard</a>
            <?php endif; ?>
        </div>
        
        <div class="info-cards">
            <div class="card">
                <h3>🔬 Limited Slots Available</h3>
                <p>Due to funding constraints, only 50 research partnerships are available this year.</p>
                <div id="countdown" class="countdown"></div>
            </div>
            
            <div class="card">
                <h3>🌍 Eligibility Criteria</h3>
                <p>Open to researchers from developing nations with proven track record in their field.</p>
                <p><strong>Priority:</strong> Climate change, Public health, AI ethics</p>
            </div>
            
            <div class="card">
                <h3>📋 Application Process</h3>
                <p>1. Register on platform<br>
                2. Complete researcher profile<br>
                3. Submit collaboration proposal<br>
                4. Await review (2-3 weeks)</p>
            </div>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>
