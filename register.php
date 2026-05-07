<?php 
require_once 'db.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $institution = trim($_POST['institution']);
    $country = trim($_POST['country']);
    $research_field = trim($_POST['research_field']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($fullname) || empty($email) || empty($institution) || empty($country) || empty($research_field) || empty($password)) {
        $error = 'All fields are required';
    } elseif($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif(strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->fetch()) {
            $error = 'Email already registered';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, institution, country, research_field, password) VALUES (?, ?, ?, ?, ?, ?)");
            if($stmt->execute([$fullname, $email, $institution, $country, $research_field, $hashed_password])) {
                $success = 'Registration successful! <a href="login.php">Login here</a>';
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
    <title>Register - Cross-Border Research</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="form-container">
        <h1>Researcher Registration</h1>
        <p style="text-align: center; margin-bottom: 1rem;">Limited slots available - Register now</p>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="fullname" required>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Institution *</label>
                <input type="text" name="institution" required>
            </div>
            
            <div class="form-group">
                <label>Country *</label>
                <select name="country" required>
                    <option value="">Select Country</option>
                    <option>India</option>
                    <option>Brazil</option>
                    <option>South Africa</option>
                    <option>Kenya</option>
                    <option>Nigeria</option>
                    <option>Indonesia</option>
                    <option>Vietnam</option>
                    <option>Egypt</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Research Field *</label>
                <input type="text" name="research_field" placeholder="e.g., Climate Science, Public Health, AI" required>
            </div>
            
            <div class="form-group">
                <label>Password (min 6 characters) *</label>
                <input type="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <button type="submit">Register</button>
        </form>
        
        <p style="text-align: center; margin-top: 1rem;">Already registered? <a href="login.php">Login here</a></p>
    </div>
    
    <script src="script.js"></script>
</body>
</html>
