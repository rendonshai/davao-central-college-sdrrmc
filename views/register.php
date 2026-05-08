<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    body {
        background: #2CD18F;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .card {
        width: 100%;
        max-width: 420px;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        padding: 30px;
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
        font-weight: 600;
    }
    .btn-primary {
        background-color: #22c55e;
        border: none;
    }
    .btn-primary:hover {
        background-color: #16a34a;
    }
    .btn-danger {
        border-radius: 10px;
        font-weight: 600;
    }
    .btn-danger:hover {
        background-color: #dc2626;
    }
    .form-control, .form-select {
        border-radius: 12px;
        padding: 14px 16px;
    }
    .text-muted {
        font-size: 0.9rem;
    }
    .card h4 {
        margin-bottom: 20px;
        color: #111827;
    }
    @media (max-width: 480px) {
        .card {
            max-width: 95%;
            padding: 20px;
        }
        .logo {
            width: 60px;
            height: 60px;
        }
    }
</style>
</head>
<body>
<div class="card">
    <img src="/eduresq/assets/img/EduresResQ.png" class="logo">
    <h4 class="text-center">EduResQ Register</h4>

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

    <form method="POST" action="index.php?action=register">
        <input type="text" name="firstname" class="form-control mb-2" placeholder="First Name" required>
        <input type="text" name="lastname" class="form-control mb-2" placeholder="Last Name" required>
        <input type="text" name="school_name" class="form-control mb-2" placeholder="School Name" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required title="<?php echo htmlspecialchars(getPasswordPolicyDescription()); ?>">
        <small class="text-muted d-block mb-3">
            <strong>Password requirements:</strong> <?php echo htmlspecialchars(getPasswordPolicyDescription()); ?>
        </small>
        <select name="role" class="form-select mb-3" required>
            <option value="" disabled selected>Select Role</option>
            <option>Office of the Students Affairs and Services Head</option>
            <option>School Disaster Risk Reduction Management Coordinator</option>
            <option>First Aid Team</option>
            <option>Security Team</option>
            <option>Search and Rescue Team</option>
            <option>Documentation Team</option>
            <option>Communication Team</option>
        </select>
        <button class="btn btn-primary w-100 mb-3">Register</button>
    </form>

    <a href="index.php?action=google_login" class="btn btn-danger w-100 mb-3">
        Sign up with Google
    </a>

    <p class="text-center mb-0">
        Already have an account? <a href="index.php?action=login">Login here</a>
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>