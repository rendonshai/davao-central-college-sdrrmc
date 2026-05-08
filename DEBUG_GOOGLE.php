<?php
/**
 * Google OAuth Debug Page
 * Shows current configuration status
 */

require_once 'config/google.php';

$googleConfigured = isGoogleConfigured();
$clientId = GOOGLE_CLIENT_ID;
$clientSecret = GOOGLE_CLIENT_SECRET;
$redirectUri = GOOGLE_REDIRECT_URI;
$curlEnabled = extension_loaded('curl');
$authUrl = $googleConfigured ? getGoogleAuthUrl() : null;

?>
<!DOCTYPE html>
<html>
<head>
    <title>Google OAuth Debug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .container { max-width: 900px; margin-top: 20px; }
        .status-ok { color: #22c55e; }
        .status-error { color: #ef4444; }
        code { background: #f5f5f5; padding: 5px 10px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🔍 Google OAuth Configuration Status</h1>
    
    <!-- Configuration Status -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Configuration Status</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td><strong>Google Configured:</strong></td>
                    <td>
                        <span class="<?php echo $googleConfigured ? 'status-ok' : 'status-error'; ?>">
                            <?php echo $googleConfigured ? '✓ YES' : '✗ NO'; ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>cURL Enabled:</strong></td>
                    <td>
                        <span class="<?php echo $curlEnabled ? 'status-ok' : 'status-error'; ?>">
                            <?php echo $curlEnabled ? '✓ YES' : '✗ NO'; ?>
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Credentials -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Google OAuth Credentials</h5>
        </div>
        <div class="card-body">
            <p><strong>Client ID:</strong></p>
            <code><?php echo htmlspecialchars(substr($clientId, 0, 20)); ?>...</code>
            <p class="mt-3 mb-0"><strong>Status:</strong> 
                <span class="<?php echo strpos($clientId, 'YOUR_') === false ? 'status-ok' : 'status-error'; ?>">
                    <?php echo strpos($clientId, 'YOUR_') === false ? '✓ Set' : '✗ Using placeholder'; ?>
                </span>
            </p>
        </div>
    </div>

    <!-- Redirect URI -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">OAuth Redirect URI</h5>
        </div>
        <div class="card-body">
            <p>Make sure this matches exactly in <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a>:</p>
            <code><?php echo htmlspecialchars($redirectUri); ?></code>
            <p class="mt-3 text-muted"><small>Go to Credentials > OAuth 2.0 Client ID (Web) > Authorized redirect URIs</small></p>
        </div>
    </div>

    <!-- Test URLs -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Test Links</h5>
        </div>
        <div class="card-body">
            <p><a href="index.php?action=login" class="btn btn-primary">← Go to Login</a></p>
            <p class="mt-3"><strong>Generated OAuth URL:</strong></p>
            <?php if ($authUrl): ?>
                <code style="word-break: break-all;">
                    <?php echo htmlspecialchars(substr($authUrl, 0, 100)); ?>..
                </code>
                <p class="mt-2">
                    <a href="<?php echo htmlspecialchars($authUrl); ?>" class="btn btn-danger" target="_blank">
                        Test Google OAuth Flow
                    </a>
                </p>
            <?php else: ?>
                <div class="alert alert-danger">
                    Cannot generate OAuth URL. Check your credentials above.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Troubleshooting -->
    <div class="card border-warning mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">⚠️ Troubleshooting</h5>
        </div>
        <div class="card-body">
            <h6>If Google login is not working:</h6>
            <ol>
                <li><strong>Check Credentials:</strong> Make sure Client ID and Secret are correct in <code>config/google.php</code></li>
                <li><strong>Verify Redirect URI:</strong> The URI above must match <em>exactly</em> in Google Cloud Console</li>
                <li><strong>Enable cURL:</strong> Edit <code>C:\xampp\php\php.ini</code> and uncomment <code>;extension=curl</code></li>
                <li><strong>Restart Apache:</strong> After any changes, restart XAMPP Apache</li>
                <li><strong>Test Flow:</strong> Click the "Test Google OAuth Flow" button above</li>
            </ol>

            <h6 class="mt-4">Common Error Messages:</h6>
            <ul>
                <li><strong>"Google OAuth is not configured"</strong> - Update credentials in config/google.php</li>
                <li><strong>"The redirect_uri does not match"</strong> - Exact URI mismatch in Console</li>
                <li><strong>"cURL extension is not enabled"</strong> - Enable cURL in php.ini</li>
                <li><strong>"Failed to get access token"</strong> - Invalid Client ID/Secret</li>
            </ul>
        </div>
    </div>

    <!-- Setup Guide -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">📖 Setup Guide</h5>
        </div>
        <div class="card-body">
            <p>Need help? Read the complete setup guide:</p>
            <a href="GOOGLE_SETUP.php" class="btn btn-info">View Google OAuth Setup Guide</a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
