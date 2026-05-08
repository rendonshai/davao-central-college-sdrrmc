<!DOCTYPE html>
<html>
<head>
    <title>EduResQ Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: #ffffff; /* white background */
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
    width: 360px;
    padding: 30px;
    border-radius: 20px;
    background: #2CD18F; /* GREEN BACKGROUND */
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    text-align: center;
        }

        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            display: block;
            margin: 0 auto 10px auto;
        }

        h4 {
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        input {
            border-radius: 10px !important;
        }

        .btn-success {
            border-radius: 10px;
            font-weight: bold;
            background-color: #22c55e;
            border: none;
        }

        .btn-success:hover {
            background-color: #16a34a;
        }

        .btn-danger {
            border-radius: 10px;
            font-weight: bold;
            background-color: #ef4444;
            border: none;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        a {
            text-decoration: none;
            color: #555;
        }

        a:hover {
            color: #000;
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .card {
                width: 90%;
                max-width: 360px;
                padding: 20px;
                margin: 10px;
            }

            .logo {
                width: 60px;
                height: 60px;
            }

            h4 {
                font-size: 1.25rem;
                margin-bottom: 15px;
            }

            input, .btn {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 360px) {
            .card {
                width: 95%;
                padding: 15px;
            }

            h4 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>

<body>

<div class="card">

    <!-- LOGO -->
    <img src="/eduresq/assets/img/EduresResQ.png" class="logo">

    <h4>EduResQ Login</h4>

    <!-- FLASH MESSAGES -->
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

    <!-- EMAIL/PASSWORD FORM -->
    <form method="POST" action="index.php?action=login">
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-success w-100 mb-2">Login</button>
    </form>

    <!-- GOOGLE BUTTON -->
    <a href="index.php?action=google_login" class="btn btn-danger w-100 mb-3">
        Sign in with Google
    </a>

    <!-- REGISTER LINK -->
    <p>
        Don't have an account? <a href="index.php?action=register">Create here</a>
    </p>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>