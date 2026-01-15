<?php
// Auto-Start Setup Instructions
?>
<!DOCTYPE html>
<html>
<head>
    <title>XAMPP Auto-Start Setup</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .setup-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); padding: 30px; margin: 20px 0; }
        .step { background: #e7f3ff; padding: 15px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #667eea; }
        .code-block { background: #f8f9fa; border: 2px solid #667eea; padding: 15px; border-radius: 8px; font-family: monospace; word-break: break-all; margin: 10px 0; cursor: pointer; }
        .success { background: #d4edda; border-left: 4px solid #28a745; }
    </style>
</head>
<body>
<div class="container">
    <div class="setup-card">
        <h1>⚙️ XAMPP Auto-Start on Boot</h1>
        <p class="text-muted">Make your system start automatically when PC boots</p>

        <h2>Method 1: Using Startup Folder (Easiest)</h2>
        <div class="step">
            <strong>Step 1:</strong> Press <kbd>Win + R</kbd> to open Run dialog
        </div>
        <div class="step">
            <strong>Step 2:</strong> Type this command and press Enter:
            <div class="code-block">shell:startup</div>
        </div>
        <div class="step">
            <strong>Step 3:</strong> A folder will open. Copy this batch file there:
            <div class="code-block">c:\xampp\htdocs\New folder\project\start-xampp.bat</div>
        </div>
        <div class="step success">
            <strong>Done!</strong> Next time you boot, XAMPP will start automatically
        </div>

        <hr>

        <h2>Method 2: Using Task Scheduler (More Control)</h2>
        <div class="step">
            <strong>Step 1:</strong> Press <kbd>Win + R</kbd> and type:
            <div class="code-block">taskschd.msc</div>
        </div>
        <div class="step">
            <strong>Step 2:</strong> Click "Create Task" (right panel)
        </div>
        <div class="step">
            <strong>Step 3:</strong> Set these details:
            <ul>
                <li><strong>Name:</strong> XAMPP Auto-Start</li>
                <li><strong>Description:</strong> Automatically start Apache and MySQL on boot</li>
                <li><strong>Check:</strong> "Run whether user is logged in or not"</li>
            </ul>
        </div>
        <div class="step">
            <strong>Step 4:</strong> Go to "Triggers" tab → Click "New"
            <ul>
                <li><strong>Begin the task:</strong> At startup</li>
                <li>Click OK
            </ul>
        </div>
        <div class="step">
            <strong>Step 5:</strong> Go to "Actions" tab → Click "New"
            <ul>
                <li><strong>Action:</strong> Start a program</li>
                <li><strong>Program:</strong> <code>c:\xampp\htdocs\New folder\project\start-xampp.bat</code></li>
                <li>Click OK
            </ul>
        </div>
        <div class="step success">
            <strong>Done!</strong> Task scheduled successfully
        </div>

        <hr>

        <h2>Method 3: Using PowerShell (Advanced)</h2>
        <div class="step">
            <strong>Step 1:</strong> Right-click PowerShell → "Run as Administrator"
        </div>
        <div class="step">
            <strong>Step 2:</strong> Copy and paste this command:
            <div class="code-block">
$taskName = "XAMPPAutoStart"
$action = New-ScheduledTaskAction -Execute 'C:\xampp\htdocs\New folder\project\start-xampp.bat'
$trigger = New-ScheduledTaskTrigger -AtStartup
Register-ScheduledTask -TaskName $taskName -Action $action -Trigger $trigger -RunLevel Highest -Force
Write-Host "XAMPP Auto-Start task created successfully!"
            </div>
        </div>
        <div class="step success">
            <strong>Done!</strong> Run this once and XAMPP will auto-start on every boot
        </div>

        <hr>

        <h2>✅ Verify Auto-Start</h2>
        <div class="alert alert-info">
            <strong>To test:</strong>
            <ol>
                <li>Restart your PC</li>
                <li>Wait a few seconds for services to start</li>
                <li>Open browser and go to: <code>http://172.20.10.3/New%20folder/project/</code></li>
                <li>Your system should load automatically!</li>
            </ol>
        </div>

        <div class="alert alert-warning">
            <strong>⚠️ Note:</strong>
            <ul>
                <li>XAMPP must be installed in C:\xampp (default location)</li>
                <li>You may need Administrator privileges</li>
                <li>First boot might take 10-15 seconds for services to start</li>
            </ul>
        </div>

        <div class="mt-4">
            <a href="index.php" class="btn btn-primary btn-lg">Back to Main</a>
        </div>
    </div>
</div>
</body>
</html>
