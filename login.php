<?php
session_start();
include 'db.php';
include 'security.php';

if(isset($_POST['login'])){
    // Check rate limit
    if (!checkRateLimit($_SERVER['REMOTE_ADDR'])) {
        $error = "Too many login attempts. Please try again later.";
    } elseif (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Security token invalid";
    } else {
        $username = sanitizeInput($_POST['username']);
        $password = sanitizeInput($_POST['password']);
        
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            // Verify password using bcrypt
            if(verifyPassword($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: view_inventory.php");
                exit();
            } else {
                $error = "Invalid username or password";
            }
        } else {
            $error = "Invalid username or password";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
<div class="card-header">
<h3>Login</h3>
</div>
<div class="card-body">
<?php if(isset($error)): ?>
<div class="alert alert-danger"><?php echo escapeOutput($error); ?></div>
<?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
<input class="form-control mb-3" type="text" name="username" placeholder="Username" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn btn-primary w-100" name="login">Login</button>
</form>
<hr>
<p class="text-center">Don't have an account? <a href="register.php">Register here</a></p>
</div>
</div>
</div>
</div>
</body>
</html>
