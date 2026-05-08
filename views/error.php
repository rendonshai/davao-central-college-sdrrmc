<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Error</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
        padding: 15px;
    }

    .error-container {
        text-align: center;
        padding: 40px 25px;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        max-width: 450px;
        width: 100%;
    }

    .error-code {
        font-size: clamp(48px, 10vw, 80px);
        font-weight: 700;
        color: #dc3545;
    }

    .error-message {
        font-size: clamp(20px, 4vw, 26px);
        font-weight: 600;
        margin: 15px 0;
        color: #343a40;
    }

    .error-description {
        font-size: 15px;
        color: #6c757d;
        margin-bottom: 25px;
    }

    .btn {
        border-radius: 10px;
        padding: 10px 20px;
    }

    .error-icon {
        font-size: 40px;
        margin-bottom: 10px;
    }
</style>
</head>

<body>

<div class="error-container">

    <div class="error-icon">⚠️</div>

    <div class="error-code">
        <?php echo htmlspecialchars($errorCode ?? '404'); ?>
    </div>

    <div class="error-message">
        <?php echo htmlspecialchars($errorMessage ?? 'Page Not Found'); ?>
    </div>

    <div class="error-description">
        <?php echo htmlspecialchars($errorDescription ?? 'The page you are looking for does not exist or may have been moved.'); ?>
    </div>

    <div class="d-grid gap-2">
        <a href="index.php?action=login" class="btn btn-primary">Go to Login</a>
        <a href="index.php?action=home" class="btn btn-outline-secondary">Go to Home</a>
    </div>

</div>

</body>
</html>