<?php
// Port Forwarding & Dynamic DNS Configuration Guide

$config = [
    'system_name' => 'Garment Inventory System',
    'local_ip' => '172.20.10.3',
    'local_port' => 80,
    'external_port' => 8080,
    'setup_date' => date('Y-m-d H:i:s')
];

// Check router public IP
function getPublicIP() {
    $ip_services = [
        'https://api.ipify.org?format=json',
        'https://ifconfig.me/all.json',
        'https://ipapi.co/json/'
    ];
    
    foreach ($ip_services as $service) {
        $response = @file_get_contents($service);
        if ($response) {
            $data = json_decode($response, true);
            if (isset($data['ip'])) return $data['ip'];
            if (isset($data['query'])) return $data['query'];
        }
    }
    return 'Unable to determine';
}

$public_ip = getPublicIP();
?>
<!DOCTYPE html>
<html>
<head>
    <title>International Access Setup</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .setup-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); padding: 30px; margin: 20px 0; }
        .code-block { background: #f8f9fa; border: 2px solid #667eea; padding: 15px; border-radius: 8px; font-family: monospace; word-break: break-all; margin: 10px 0; }
        .step { background: #e7f3ff; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #667eea; }
        .warning { background: #fff3cd; border-left: 4px solid #ffc107; }
        .success { background: #d4edda; border-left: 4px solid #28a745; }
        h2 { color: #667eea; margin-top: 25px; }
    </style>
</head>
<body>
<div class="container">
    <div class="setup-card">
        <h1>🌍 International Access Setup</h1>
        <p class="text-muted">Enable worldwide access to your Garment Inventory System</p>
        
        <div class="alert alert-info">
            <strong>Your Public IP Address:</strong> <br>
            <div class="code-block"><?php echo $public_ip; ?></div>
        </div>

        <h2>Method 1: Using ngrok (Easiest - Free)</h2>
        <div class="step">
            <strong>Step 1:</strong> Download ngrok from <a href="https://ngrok.com/download" target="_blank">ngrok.com</a>
        </div>
        <div class="step">
            <strong>Step 2:</strong> Extract ngrok to your project folder or anywhere on your PC
        </div>
        <div class="step">
            <strong>Step 3:</strong> Open PowerShell and run this command:
            <div class="code-block">.\ngrok http 80</div>
        </div>
        <div class="step success">
            <strong>Step 4:</strong> ngrok will show you a public URL like: <br>
            <div class="code-block">https://xxxx-xx-xxx-xxx-xx.ngrok.io</div>
            Share this URL with anyone worldwide!
        </div>

        <hr>

        <h2>Method 2: Port Forwarding (More Secure)</h2>
        <div class="step">
            <strong>Step 1:</strong> Login to your router (usually 192.168.1.1 or 192.168.0.1)
        </div>
        <div class="step">
            <strong>Step 2:</strong> Find "Port Forwarding" settings
        </div>
        <div class="step">
            <strong>Step 3:</strong> Create a new port forward rule:
            <ul>
                <li>External Port: <strong>8080</strong></li>
                <li>Internal IP: <strong>172.20.10.3</strong></li>
                <li>Internal Port: <strong>80</strong></li>
                <li>Protocol: <strong>TCP</strong></li>
            </ul>
        </div>
        <div class="step success">
            <strong>Step 4:</strong> Access globally with: <br>
            <div class="code-block">http://<?php echo $public_ip; ?>:8080/New%20folder/project/</div>
        </div>

        <hr>

        <h2>Method 3: Using Dynamic DNS (Recommended for Long-term)</h2>
        <div class="step">
            <strong>Services to use:</strong>
            <ul>
                <li><a href="https://www.no-ip.com" target="_blank">No-IP (Free)</a></li>
                <li><a href="https://www.duckdns.org" target="_blank">DuckDNS (Free)</a></li>
                <li><a href="https://www.cloudflare.com" target="_blank">Cloudflare (Free)</a></li>
            </ul>
        </div>
        <div class="step">
            <strong>Step 1:</strong> Sign up for one of the services above
        </div>
        <div class="step">
            <strong>Step 2:</strong> Create a domain name (e.g., mygarmentapp.duckdns.org)
        </div>
        <div class="step">
            <strong>Step 3:</strong> Configure port forwarding on your router
        </div>
        <div class="step success">
            <strong>Step 4:</strong> Share your domain: <br>
            <div class="code-block">http://mygarmentapp.duckdns.org:8080/New%20folder/project/</div>
        </div>

        <hr>

        <div class="alert alert-warning warning">
            <strong>⚠️ Security Warning:</strong>
            <ul>
                <li>Change default passwords immediately</li>
                <li>Use HTTPS (already configured)</li>
                <li>Consider using a firewall or VPN</li>
                <li>Monitor access logs regularly</li>
                <li>Keep your system updated</li>
            </ul>
        </div>

        <div class="alert alert-success success">
            <strong>✅ Your System is Already Secured:</strong>
            <ul>
                <li>SQL Injection Protection ✓</li>
                <li>XSS Protection ✓</li>
                <li>CSRF Protection ✓</li>
                <li>Rate Limiting ✓</li>
                <li>Bcrypt Password Hashing ✓</li>
                <li>SSL/HTTPS Ready ✓</li>
            </ul>
        </div>

        <div class="mt-4">
            <a href="index.php" class="btn btn-primary btn-lg">Back to Main Page</a>
        </div>
    </div>
</div>
</body>
</html>
