<?php
// test_capture_protection.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capture Protection Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .debug-info {
            background: #333;
            color: #0f0;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            margin-top: 20px;
            overflow-x: auto;
        }
        .protected-content {
            background: linear-gradient(45deg, #f5f7fa, #c3cfe2);
            padding: 30px;
            margin: 20px 0;
            border: 2px dashed #333;
            text-align: center;
            font-size: 24px;
            position: relative;
        }
        .protection-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" opacity="0.05"><text x="10" y="20" font-family="Arial" font-size="10" fill="red">SECURE</text></svg>');
            pointer-events: none;
            mix-blend-mode: overlay;
        }
        .detection-message {
            color: red;
            font-weight: bold;
            margin: 10px 0;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Screen Capture Protection Test</h1>
        
        <div class="debug-info" id="debugInfo">
            <h3>Debug Information</h3>
            <div id="debugLog"></div>
        </div>
        
        <div class="detection-message" id="detectionMessage">
            WARNING: Capture attempt detected! This incident has been logged.
        </div>
        
        <div class="protected-content">
            <div class="protection-overlay"></div>
            <h2>SENSITIVE CONTENT</h2>
            <p>This content should be protected from screenshots</p>
            <p id="dynamicContent">Dynamic value: <?php echo time(); ?></p>
        </div>
        
        <h2>Test Controls</h2>
        <button onclick="testPrintScreen()">Test Print Screen</button>
        <button onclick="testScreenshotTool()">Test Screenshot Tool</button>
        <button onclick="testDevTools()">Test Developer Tools</button>
        
        <h2>Protection Status</h2>
        <div id="protectionStatus">
            Loading protection status...
        </div>
    </div>

    <script>
        // Debug logging function
        function logDebug(message) {
            const debugLog = document.getElementById('debugLog');
            const timestamp = new Date().toISOString().substr(11, 8);
            debugLog.innerHTML += `[${timestamp}] ${message}<br>`;
            debugLog.scrollTop = debugLog.scrollHeight;
        }
        
        // Initial debug info
        logDebug("Page loaded");
        logDebug(`User Agent: ${navigator.userAgent}`);
        logDebug(`Platform: ${navigator.platform}`);
        
        // Protection status
        let protectionsActive = {
            visibilityChange: true,
            contextMenu: true,
            keyCombinations: true,
            blurDetection: true,
            dynamicNoise: true
        };
        
        // Update protection status display
        function updateProtectionStatus() {
            const statusElement = document.getElementById('protectionStatus');
            let statusHTML = '<ul>';
            
            for (const [protection, active] of Object.entries(protectionsActive)) {
                statusHTML += `<li>${protection}: <span style="color:${active ? 'green' : 'red'}">${active ? 'ACTIVE' : 'INACTIVE'}</span></li>`;
            }
            
            statusHTML += '</ul>';
            statusElement.innerHTML = statusHTML;
        }
        
        // Visibility change detection (for screenshot tools that minimize window)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                logDebug("WARNING: Page visibility changed - possible screenshot attempt");
                showDetectionMessage();
            }
        });
        
        // Right click prevention
        document.addEventListener('contextmenu', function(e) {
            logDebug("Right click prevented");
            e.preventDefault();
            showDetectionMessage();
            return false;
        });
        
        // Keyboard shortcuts prevention
        document.addEventListener('keydown', function(e) {
            // Print Screen
            if (e.key === 'PrintScreen') {
                logDebug("PrintScreen key pressed - prevented");
                e.preventDefault();
                showDetectionMessage();
                return false;
            }
            
            // DevTools shortcuts
            if ((e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) || 
                (e.key === 'F12')) {
                logDebug(`DevTools shortcut detected (${e.key}) - prevented`);
                e.preventDefault();
                showDetectionMessage();
                return false;
            }
            
            // Alt+PrintScreen (common alternative)
            if (e.altKey && e.key === 'PrintScreen') {
                logDebug("Alt+PrintScreen detected - prevented");
                e.preventDefault();
                showDetectionMessage();
                return false;
            }
        });
        
        // Window blur detection (for some screenshot tools)
        window.addEventListener('blur', function() {
            logDebug("Window blur detected - possible screenshot tool activity");
            showDetectionMessage();
        });
        
        // Show detection message
        function showDetectionMessage() {
            const message = document.getElementById('detectionMessage');
            message.style.display = 'block';
            setTimeout(() => message.style.display = 'none', 3000);
        }
        
        // Dynamic content changes to make screenshots less useful
        setInterval(function() {
            document.getElementById('dynamicContent').textContent = `Dynamic value: ${Math.random().toString(36).substr(2, 8)}`;
        }, 1000);
        
        // Test functions
        function testPrintScreen() {
            logDebug("Testing Print Screen behavior...");
            alert("Try pressing PrintScreen now. Check if the debug log shows the attempt.");
        }
        
        function testScreenshotTool() {
            logDebug("Testing screenshot tool behavior...");
            alert("Try using your system's screenshot tool now. Check debug log for detection.");
        }
        
        function testDevTools() {
            logDebug("Testing DevTools opening...");
            alert("Try opening DevTools now (F12 or Ctrl+Shift+I). Check debug log for detection.");
        }
        
        // Initial status update
        updateProtectionStatus();
        logDebug("Protection systems initialized");
        
        // Advanced: Check for browser extensions that might bypass protections
        setTimeout(() => {
            if (window.chrome && chrome.runtime) {
                try {
                    // This will throw if extensions are not allowed to access
                    chrome.runtime.sendMessage('dummy', response => {});
                    logDebug("WARNING: Chrome extensions detected - protections may be bypassed");
                } catch (e) {
                    logDebug("No Chrome extensions detected that can bypass protections");
                }
            }
        }, 1000);
    </script>
</body>
</html>