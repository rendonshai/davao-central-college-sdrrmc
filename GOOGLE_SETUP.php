<?php
/**
 * Google OAuth Setup Instructions
 */

// Check if curl is available
$curl_enabled = extension_loaded('curl');

?>
<!DOCTYPE html>
<html>
<head>
    <title>Google OAuth Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f8f9fa; }
        .container { max-width: 800px; margin-top: 20px; }
        .card { margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🔐 Google OAuth Setup Guide</h1>
    
    <!-- System Check -->
    <div class="card">
        <div class="card-header bg-<?php echo $curl_enabled ? 'success' : 'danger'; ?> text-white">
            <h5 class="mb-0">System Requirements</h5>
        </div>
        <div class="card-body">
            <p><strong>cURL Extension:</strong> 
                <span class="badge bg-<?php echo $curl_enabled ? 'success' : 'danger'; ?>">
                    <?php echo $curl_enabled ? '✓ Enabled' : '✗ Disabled'; ?>
                </span>
            </p>
            <?php if (!$curl_enabled): ?>
                <div class="alert alert-danger">
                    <strong>Error:</strong> cURL is not enabled. Google OAuth won't work.
                    <br>Enable cURL by editing php.ini and uncommenting <code>extension=curl</code>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Step 1 -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Step 1: Create Google Cloud Project</h5>
        </div>
        <div class="card-body">
            <ol>
                <li>Go to <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a></li>
                <li>Click "Create Project"</li>
                <li>Enter project name: <code>EduResQ</code></li>
                <li>Click "Create"</li>
                <li>Wait for project to be created</li>
            </ol>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Step 2: Enable OAuth 2.0</h5>
        </div>
        <div class="card-body">
            <ol>
                <li>In Cloud Console, search for <code>OAuth consent screen</code></li>
                <li>Click "Create Consent Screen"</li>
                <li>Select <code>External</code> user type</li>
                <li>Fill in:
                    <ul>
                        <li>App name: <code>EduResQ</code></li>
                        <li>User support email: Your email</li>
                        <li>Developer contact: Your email</li>
                    </ul>
                </li>
                <li>Click "Save and Continue" for all sections</li>
            </ol>
        </div>
    </div>

    <!-- Step 3 -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Step 3: Create OAuth 2.0 Credentials</h5>
        </div>
        <div class="card-body">
            <ol>
                <li>Go to <a href="https://console.cloud.google.com/apis/credentials" target="_blank">Credentials</a></li>
                <li>Click "Create Credentials" → "OAuth 2.0 Client ID"</li>
                <li>Choose <code>Web Application</code></li>
                <li>Fill in:
                    <ul>
                        <li>Name: <code>EduResQ Web Client</code></li>
                        <li>Authorized redirect URIs: <code>http://localhost/eduresq/index.php?action=google_callback</code></li>
                    </ul>
                </li>
                <li>Click "Create"</li>
                <li>Download JSON or copy the Client ID and Secret</li>
            </ol>
        </div>
    </div>

    <!-- Step 4 -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Step 4: Configure EduResQ</h5>
        </div>
        <div class="card-body">
            <p>Copy the following to <code>config/google.php</code>:</p>
            <pre><code>&lt;?php
// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', '<strong style="color:red">;
define('GOOGLE_CLIENT_SECRET', '<strong style="color:red"></strong>');
define('GOOGLE_REDIRECT_URI', 'http://localhost/eduresq/index.php?action=google_callback');
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/v2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://www.googleapis.com/oauth2/v1/userinfo');

// Copy the rest from config/google.example.php
// ... (functions below)
?></code></pre>
            <p>
                <strong style="color:red;">Replace:</strong>
                <code>YOUR_CLIENT_ID_HERE</code> and <code>YOUR_CLIENT_SECRET_HERE</code> 
                with your Google OAuth credentials
            </p>
        </div>
    </div>

    <!-- Step 5 -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Step 5: Test Google Login</h5>
        </div>
        <div class="card-body">
            <p>Go to: <a href="/eduresq/index.php?action=login">Login Page</a></p>
            <p>Click "Sign in with Google" button and verify it works</p>
        </div>
    </div>

    <!-- Troubleshooting -->
    <div class="card border-warning">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">⚠️ Troubleshooting</h5>
        </div>
        <div class="card-body">
            <p><strong>Issue:</strong> "The redirect_uri does not match"</p>
            <p><strong>Solution:</strong> Make sure the redirect URI in Google Cloud Console exactly matches:</p>
            <code>http://localhost/eduresq/index.php?action=google_callback</code>
            
            <hr>
            <p><strong>Issue:</strong> cURL not working</p>
            <p><strong>Solution:</strong> 
                Edit <code>C:\xampp\php\php.ini</code> and find the line:
                <code>;extension=curl</code>
                Remove the semicolon to enable it:
                <code>extension=curl</code>
                Then restart Apache.
            </p>

            <hr>
            <p><strong>Issue:</strong> "Failed opening required 'vendor/autoload.php'"</p>
            <p><strong>Solution:</strong> This is fixed! The code now uses direct cURL instead of Composer.</p>
        </div>
    </div>

    <!-- Next Steps -->
    <div class="alert alert-info">
        <h5>✓ Once configured, you can:</h5>
        <ul>
            <li>Register with email/password</li>
            <li>Login with email/password</li>
            <li>Login with Google account</li>
            <li>Choose role after authentication</li>
        </ul>
    </div>

    <a href="/eduresq/" class="btn btn-primary">← Back to EduResQ</a>
</div>

</body>
</html>
