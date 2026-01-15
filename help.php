<?php
// System Documentation & Help
?>
<!DOCTYPE html>
<html>
<head>
    <title>Garment Inventory System - Complete Guide</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f5f7fa; }
        .navbar-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .section-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 10px; margin: 30px 0; }
        .feature-box { background: white; padding: 20px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #667eea; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .code-block { background: #f8f9fa; border: 1px solid #ddd; padding: 15px; border-radius: 5px; font-family: monospace; overflow-x: auto; margin: 10px 0; }
        .step-number { background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .step { display: flex; gap: 20px; margin: 20px 0; }
        .step-content { flex: 1; }
        .table-of-contents { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .toc-link { color: #667eea; text-decoration: none; display: block; padding: 8px 0; }
        .toc-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <span class="navbar-brand">📚 Garment Inventory System - Complete Guide</span>
    </div>
</nav>

<div class="container mt-5 mb-5">
    
    <!-- Table of Contents -->
    <div class="table-of-contents">
        <h3>📋 Table of Contents</h3>
        <a href="#overview" class="toc-link">1. System Overview</a>
        <a href="#getting-started" class="toc-link">2. Getting Started</a>
        <a href="#registration" class="toc-link">3. Registration & Login</a>
        <a href="#features" class="toc-link">4. System Features</a>
        <a href="#local-access" class="toc-link">5. Local Network Access</a>
        <a href="#international" class="toc-link">6. International Access</a>
        <a href="#autostart" class="toc-link">7. Auto-Start Setup</a>
        <a href="#security" class="toc-link">8. Security Features</a>
        <a href="#troubleshooting" class="toc-link">9. Troubleshooting</a>
        <a href="#faq" class="toc-link">10. FAQ</a>
    </div>

    <!-- 1. Overview -->
    <div id="overview">
        <div class="section-header">
            <h2>1️⃣ System Overview</h2>
        </div>
        <div class="feature-box">
            <h4>What is this system?</h4>
            <p>Your Garment Inventory Management System is a web-based application that allows you to:</p>
            <ul>
                <li>✓ Register user accounts with secure passwords</li>
                <li>✓ Login securely to the system</li>
                <li>✓ Add garment items with details (code, name, category, size, color, quantity, price)</li>
                <li>✓ View all garments in your inventory</li>
                <li>✓ Manage from PC or mobile phone</li>
                <li>✓ Access locally or internationally</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>🛠️ Technology Stack</h4>
            <ul>
                <li><strong>Server:</strong> Apache Web Server</li>
                <li><strong>Language:</strong> PHP</li>
                <li><strong>Database:</strong> MySQL</li>
                <li><strong>Frontend:</strong> Bootstrap 5</li>
                <li><strong>Security:</strong> SSL/HTTPS, Bcrypt, CSRF Protection</li>
            </ul>
        </div>
    </div>

    <!-- 2. Getting Started -->
    <div id="getting-started">
        <div class="section-header">
            <h2>2️⃣ Getting Started</h2>
        </div>
        
        <div class="feature-box">
            <h4>Your PC IP Address: <strong>172.20.10.3</strong></h4>
        </div>

        <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
                <h5>Access Main Page</h5>
                <p>Open your browser and go to:</p>
                <div class="code-block">http://172.20.10.3/New%20folder/project/</div>
            </div>
        </div>

        <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
                <h5>Create an Account</h5>
                <p>Click "Register" and fill in your details:</p>
                <ul>
                    <li>Username (3-20 characters)</li>
                    <li>Email address</li>
                    <li>Password (minimum 8 characters)</li>
                    <li>Confirm password</li>
                </ul>
            </div>
        </div>

        <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
                <h5>Login to System</h5>
                <p>Use your username and password to login. You'll see the inventory dashboard.</p>
            </div>
        </div>

        <div class="step">
            <div class="step-number">4</div>
            <div class="step-content">
                <h5>Start Managing Inventory</h5>
                <p>Add garments, view inventory, and manage your system.</p>
            </div>
        </div>
    </div>

    <!-- 3. Registration & Login -->
    <div id="registration">
        <div class="section-header">
            <h2>3️⃣ Registration & Login</h2>
        </div>

        <div class="feature-box">
            <h4>📝 Registration Requirements</h4>
            <ul>
                <li><strong>Username:</strong> 3-20 characters (letters, numbers, underscore only)</li>
                <li><strong>Email:</strong> Valid email format (user@example.com)</li>
                <li><strong>Password:</strong> Minimum 8 characters</li>
                <li><strong>Confirm:</strong> Password must match exactly</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>🔐 Login Tips</h4>
            <ul>
                <li>Use your registered username (not email)</li>
                <li>Password is case-sensitive</li>
                <li>After 5 failed attempts, you'll need to wait 15 minutes</li>
                <li>Your session expires after 1 hour of inactivity</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>🔄 Forgot Password?</h4>
            <p>Contact your system administrator. (You can add this feature later if needed)</p>
        </div>
    </div>

    <!-- 4. Features -->
    <div id="features">
        <div class="section-header">
            <h2>4️⃣ System Features</h2>
        </div>

        <div class="feature-box">
            <h4>📊 View Inventory</h4>
            <p>After login, you can see all garments with:</p>
            <ul>
                <li>Item Code - Unique identifier</li>
                <li>Item Name - Garment description</li>
                <li>Category - Type of garment</li>
                <li>Size - S, M, L, XL, etc.</li>
                <li>Color - Garment color</li>
                <li>Quantity - Current stock</li>
                <li>Unit Price - Price per item</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>➕ Add Garment</h4>
            <p>Click "Add New Item" button and fill in the garment details:</p>
            <ul>
                <li>Item Code (e.g., SHIRT-001)</li>
                <li>Item Name (e.g., Men's Blue Shirt)</li>
                <li>Category (e.g., Shirts, Pants, Dresses)</li>
                <li>Size (e.g., M, L, XL)</li>
                <li>Color (e.g., Blue, Red, Black)</li>
                <li>Quantity (number of items)</li>
                <li>Unit Price (price per item)</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>👤 User Profile</h4>
            <p>Navbar shows:</p>
            <ul>
                <li>Your username</li>
                <li>Logout button to safely exit</li>
            </ul>
        </div>
    </div>

    <!-- 5. Local Access -->
    <div id="local-access">
        <div class="section-header">
            <h2>5️⃣ Local Network Access</h2>
        </div>

        <div class="feature-box">
            <h4>🖥️ Access from PC</h4>
            <div class="code-block">http://localhost/New%20folder/project/</div>
        </div>

        <div class="feature-box">
            <h4>📱 Access from Phone (Same Wi-Fi)</h4>
            <div class="code-block">http://172.20.10.3/New%20folder/project/</div>
            <p><strong>Requirements:</strong></p>
            <ul>
                <li>Phone must be on same Wi-Fi network as PC</li>
                <li>Open in any mobile browser</li>
                <li>System is fully responsive and mobile-friendly</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>🔗 Sharing with Team</h4>
            <p>Send this link to your team members:</p>
            <div class="code-block">http://172.20.10.3/New%20folder/project/</div>
            <p>They can scan the QR code or click the link to register and access the system.</p>
        </div>
    </div>

    <!-- 6. International Access -->
    <div id="international">
        <div class="section-header">
            <h2>6️⃣ International Access (Worldwide)</h2>
        </div>

        <div class="feature-box">
            <h4>🌍 Three Methods Available</h4>
        </div>

        <div class="feature-box">
            <h5>Method 1: ngrok (Easiest - Recommended)</h5>
            <ol>
                <li>Download from: https://ngrok.com/download</li>
                <li>Extract to your PC</li>
                <li>Run: <code>ngrok http 80</code></li>
                <li>Copy the public URL and share</li>
            </ol>
            <p><strong>Pros:</strong> Free, instant, no configuration</p>
            <p><strong>Cons:</strong> URL changes when you restart</p>
        </div>

        <div class="feature-box">
            <h5>Method 2: Port Forwarding</h5>
            <ol>
                <li>Login to router settings</li>
                <li>Find port forwarding option</li>
                <li>Forward port 8080 → 172.20.10.3:80</li>
                <li>Access via: <code>http://[YOUR-PUBLIC-IP]:8080/New%20folder/project/</code></li>
            </ol>
            <p><strong>Pros:</strong> Permanent, stable</p>
            <p><strong>Cons:</strong> Requires router access, security considerations</p>
        </div>

        <div class="feature-box">
            <h5>Method 3: Dynamic DNS (Best Long-term)</h5>
            <ol>
                <li>Sign up at: DuckDNS.org or No-IP.com</li>
                <li>Create a domain (e.g., myapp.duckdns.org)</li>
                <li>Configure port forwarding</li>
                <li>Access via permanent domain</li>
            </ol>
            <p><strong>Pros:</strong> Permanent domain, professional</p>
            <p><strong>Cons:</strong> Slight additional setup</p>
        </div>

        <div class="alert alert-warning">
            <strong>⚠️ Security Warning:</strong> When exposing to internet:
            <ul>
                <li>Use strong passwords</li>
                <li>Monitor access logs</li>
                <li>Keep system updated</li>
                <li>Consider VPN access instead</li>
            </ul>
        </div>
    </div>

    <!-- 7. Auto-Start -->
    <div id="autostart">
        <div class="section-header">
            <h2>7️⃣ Auto-Start Setup</h2>
        </div>

        <div class="feature-box">
            <h4>⚙️ Make XAMPP Start Automatically</h4>
            <p>So you don't need to manually start it every time you boot your PC:</p>
        </div>

        <div class="feature-box">
            <h5>Method 1: Startup Folder (Simplest)</h5>
            <ol>
                <li>Press <kbd>Win + R</kbd></li>
                <li>Type: <code>shell:startup</code></li>
                <li>Copy file: <code>c:\xampp\htdocs\New folder\project\start-xampp.bat</code></li>
                <li>Restart PC - services start automatically!</li>
            </ol>
        </div>

        <div class="feature-box">
            <h5>Method 2: Task Scheduler</h5>
            <ol>
                <li>Open Task Scheduler (Win + R → taskschd.msc)</li>
                <li>Create New Task</li>
                <li>Set trigger to "At startup"</li>
                <li>Set action to run: start-xampp.bat</li>
                <li>Apply and restart</li>
            </ol>
        </div>

        <div class="alert alert-success">
            <strong>✅ After auto-start setup:</strong>
            <ul>
                <li>System starts automatically on PC boot</li>
                <li>No manual action needed</li>
                <li>Always ready to access</li>
                <li>Perfect for 24/7 operation</li>
            </ul>
        </div>
    </div>

    <!-- 8. Security -->
    <div id="security">
        <div class="section-header">
            <h2>8️⃣ Security Features</h2>
        </div>

        <div class="feature-box">
            <h4>🔒 Built-in Protection</h4>
            <ul>
                <li><strong>SQL Injection Prevention:</strong> Prepared statements on all database queries</li>
                <li><strong>XSS Protection:</strong> Output escaping and input sanitization</li>
                <li><strong>CSRF Protection:</strong> Security tokens on all forms</li>
                <li><strong>Password Security:</strong> Bcrypt hashing with salt</li>
                <li><strong>Rate Limiting:</strong> Prevents brute force attacks (5 attempts per 15 min)</li>
                <li><strong>Session Security:</strong> HttpOnly, Secure, SameSite cookies</li>
                <li><strong>HTTPS Support:</strong> SSL certificate included</li>
                <li><strong>Security Headers:</strong> X-Frame-Options, CSP, etc.</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>🔑 Password Best Practices</h4>
            <ul>
                <li>Use at least 8 characters</li>
                <li>Mix uppercase, lowercase, numbers, symbols</li>
                <li>Don't share your password</li>
                <li>Don't use the same password on other sites</li>
                <li>Change password regularly</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>👮 Admin Responsibilities</h4>
            <ul>
                <li>Monitor system access</li>
                <li>Update passwords regularly</li>
                <li>Backup database periodically</li>
                <li>Review user accounts</li>
                <li>Keep system software updated</li>
            </ul>
        </div>
    </div>

    <!-- 9. Troubleshooting -->
    <div id="troubleshooting">
        <div class="section-header">
            <h2>9️⃣ Troubleshooting</h2>
        </div>

        <div class="feature-box">
            <h4>❌ Cannot Access System</h4>
            <p><strong>Solution:</strong></p>
            <ul>
                <li>Check if XAMPP is running (Apache and MySQL)</li>
                <li>Try: http://localhost in your browser</li>
                <li>If local access works, check phone is on same Wi-Fi</li>
                <li>Check firewall settings</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>❌ Cannot Login</h4>
            <p><strong>Solution:</strong></p>
            <ul>
                <li>Check your username and password are correct</li>
                <li>Password is case-sensitive</li>
                <li>If too many failed attempts, wait 15 minutes</li>
                <li>Make sure you registered first</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>❌ Database Error</h4>
            <p><strong>Solution:</strong></p>
            <ul>
                <li>Check MySQL is running in XAMPP</li>
                <li>Restart XAMPP</li>
                <li>Check db.php has correct credentials</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>❌ Cannot Add Garments</h4>
            <p><strong>Solution:</strong></p>
            <ul>
                <li>Verify you're logged in</li>
                <li>Fill all required fields</li>
                <li>Check MySQL is running</li>
                <li>Refresh the page and try again</li>
            </ul>
        </div>

        <div class="feature-box">
            <h4>❌ Phone Cannot Access</h4>
            <p><strong>Solution:</strong></p>
            <ul>
                <li>Make sure phone is on same Wi-Fi as PC</li>
                <li>Check PC IP: 172.20.10.3</li>
                <li>Try URL: http://172.20.10.3/New%20folder/project/</li>
                <li>If still not working, try: http://localhost on PC browser</li>
                <li>Check Windows Firewall isn't blocking port 80</li>
            </ul>
        </div>
    </div>

    <!-- 10. FAQ -->
    <div id="faq">
        <div class="section-header">
            <h2>🔟 Frequently Asked Questions</h2>
        </div>

        <div class="feature-box">
            <h5>Q: How many users can use the system?</h5>
            <p>A: Unlimited users can register and login simultaneously. Each user has their own account.</p>
        </div>

        <div class="feature-box">
            <h5>Q: Can I access from outside my Wi-Fi network?</h5>
            <p>A: Yes, use ngrok, port forwarding, or Dynamic DNS. See International Access section above.</p>
        </div>

        <div class="feature-box">
            <h5>Q: Is my data safe?</h5>
            <p>A: Yes! All passwords are encrypted with bcrypt, and the system has multiple security protections.</p>
        </div>

        <div class="feature-box">
            <h5>Q: Can I export inventory data?</h5>
            <p>A: Currently you can view data in the table. We can add export to Excel feature later if needed.</p>
        </div>

        <div class="feature-box">
            <h5>Q: What if I forget my password?</h5>
            <p>A: Contact your system administrator who has access to the database.</p>
        </div>

        <div class="feature-box">
            <h5>Q: How often should I backup the database?</h5>
            <p>A: Recommended weekly backups. Daily if it's mission-critical.</p>
        </div>

        <div class="feature-box">
            <h5>Q: Can I access from tablet?</h5>
            <p>A: Yes! The system is fully responsive and works on any device.</p>
        </div>

        <div class="feature-box">
            <h5>Q: What if I lose internet connection?</h5>
            <p>A: On local network, you can still access as long as Wi-Fi is working. Internet isn't needed.</p>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-5 mb-5">
        <a href="index.php" class="btn btn-primary btn-lg">← Back to Main Page</a>
    </div>

</div>

</body>
</html>
