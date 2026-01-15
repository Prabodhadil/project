<?php
include 'db.php';
include 'security.php';

if(isset($_POST['register'])){
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security token invalid";
    } else {
        $username = sanitizeInput($_POST['username']);
        $email = sanitizeInput($_POST['email']);
        $password = sanitizeInput($_POST['password']);
        $confirm_password = sanitizeInput($_POST['confirm_password']);
        
        // Validate inputs
        if (!validateUsername($username)) {
            $error = "Username must be 3-20 characters (letters, numbers, underscore only)";
        } elseif (!validateEmail($email)) {
            $error = "Invalid email format";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match";
        } else {
            // Hash password using bcrypt
            $hashed_password = hashPassword($password);
            
            // Use prepared statement
            $stmt = $conn->prepare("INSERT INTO users(username, email, password) VALUES(?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if($stmt->execute()){
                $success = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                if ($conn->errno === 1062) {
                    $error = "Username already exists";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
<div class="card-header">
<h3>Register</h3>
</div>
<div class="card-body">
<?php if(isset($success)): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if(isset($error)): ?>
<div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
<?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
<input class="form-control mb-3" type="text" name="username" placeholder="Username (3-20 chars)" required>
<input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password (min 8 chars)" required>
<input class="form-control mb-3" type="password" name="confirm_password" placeholder="Confirm Password" required>
<button class="btn btn-primary w-100" name="register">Register</button>
</form>
<hr>
<p class="text-center">Already have an account? <a href="login.php">Login here</a></p>
</div>
</div>
</div>
</div>
</body>
</html>
