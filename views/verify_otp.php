<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            width: 360px;
            padding: 30px;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            text-align: center;
        }
        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            display: block;
            margin: 0 auto 10px auto;
        }
        .btn {
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #2563eb;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-link {
            color: #2563eb;
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="card">
    <img src="/eduresq/assets/img/EduresResQ.png" class="logo">
    <h4>OTP Verification</h4>
    <?php if ($success = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($error = getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <p class="mb-4">Enter the 6-digit code sent to <strong><?php echo htmlspecialchars($_SESSION['otp_data']['email'] ?? 'your email'); ?></strong>.</p>
    <form method="POST" action="index.php?action=verify_otp">
        <input type="text" name="otp" class="form-control mb-3" placeholder="Enter OTP" maxlength="6" required>
        <button class="btn btn-primary w-100 mb-2">Verify OTP</button>
    </form>
    <p class="small mb-0">Didn’t receive it? <a href="index.php?action=resend_otp" class="btn-link">Resend code</a></p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
