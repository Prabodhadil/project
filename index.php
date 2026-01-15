<?php
$ip = $_SERVER['SERVER_ADDR'];
if ($ip === '127.0.0.1' || $ip === 'localhost') {
    $ip = gethostbyname(gethostname());
}

// Get local IP
$output = shell_exec('ipconfig | findstr "IPv4"');
preg_match('/IPv4 Address.*?(\d+\.\d+\.\d+\.\d+)/', $output, $matches);
$local_ip = isset($matches[1]) ? $matches[1] : '172.20.10.3';

$base_url = "http://" . $local_ip . "/New%20folder/project";
$login_link = $base_url . "/login.php";
$register_link = $base_url . "/register.php";

// Generate QR code using external API
$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($login_link);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Garment Inventory - Share</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .share-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); padding: 30px; text-align: center; }
        .qr-section { margin: 20px 0; }
        .link-section { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; }
        .link-box { background: white; border: 2px solid #667eea; padding: 15px; border-radius: 8px; word-break: break-all; font-family: monospace; font-size: 14px; }
        .copy-btn { margin-top: 10px; }
        .ip-info { background: #e7f3ff; padding: 15px; border-radius: 8px; margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="share-card">
                <h1>📱 Garment Inventory System</h1>
                <p class="text-muted">Share this with your team</p>
                
                <div class="qr-section">
                    <h5>Scan QR Code</h5>
                    <img src="<?php echo $qr_code_url; ?>" alt="QR Code" class="img-fluid" style="max-width: 300px;">
                </div>
                
                <hr>
                
                <div class="ip-info">
                    <strong>🖥️ Your PC IP Address:</strong> <br>
                    <code><?php echo $local_ip; ?></code>
                </div>
                
                <div class="link-section">
                    <h5>📋 Login Link</h5>
                    <div class="link-box">
                        <?php echo $login_link; ?>
                    </div>
                    <button class="btn btn-primary copy-btn" onclick="copyToClipboard('<?php echo $login_link; ?>')">
                        📋 Copy Login Link
                    </button>
                </div>
                
                <div class="link-section">
                    <h5>📝 Register Link</h5>
                    <div class="link-box">
                        <?php echo $register_link; ?>
                    </div>
                    <button class="btn btn-success copy-btn" onclick="copyToClipboard('<?php echo $register_link; ?>')">
                        📋 Copy Register Link
                    </button>
                </div>
                
                <div class="alert alert-info mt-4">
                    <strong>💡 Share Instructions:</strong><br>
                    1. Share the QR code or links with your team<br>
                    2. They can scan QR or click the link from their phone<br>
                    3. Make sure they're on the same Wi-Fi network<br>
                    4. Register and login to start managing inventory
                </div>
                
                <a href="login.php" class="btn btn-primary btn-lg mt-3">
                    Go to Login
                </a>
                <a href="international.php" class="btn btn-secondary btn-lg mt-3 ms-2">
                    🌍 International Access
                </a>
                <a href="autostart.php" class="btn btn-info btn-lg mt-3 ms-2">
                    ⚙️ Auto-Start Setup
                </a>
                <a href="help.php" class="btn btn-warning btn-lg mt-3 ms-2">
                    📚 Help & Guide
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Link copied to clipboard!');
    }).catch(() => {
        alert('Failed to copy');
    });
}
</script>
</body>
</html>
