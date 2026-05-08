<?php
if (empty($_SESSION['google_user_data'])) {
    header('Location: index.php?action=login');
    exit();
}

$googleUser = $_SESSION['google_user_data'];
$errorMessage = getFlash('error');
?>

<!DOCTYPE html>
<html>
<head>
<title>Choose Role - EduResQ</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        height: 100vh;
        background: #ffffff;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .card {
        width: 400px;
        padding: 30px;
        border-radius: 20px;
        background: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        text-align: center;
    }

    .card-header {
        border-bottom: none;
        padding: 0 0 20px 0;
    }

    .card-header h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .card-body {
        padding: 0;
    }

    .user-email {
        color: #666;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .logo {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    .form-select {
        border-radius: 10px;
        border: 1px solid #ddd;
        padding: 10px 15px;
        font-size: 15px;
        margin-bottom: 20px;
    }

    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
        background-color: #667eea;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        padding: 10px 20px;
        width: 100%;
        margin-bottom: 10px;
    }

    .btn-primary:hover {
        background-color: #5568d3;
    }

    .btn-secondary {
        background-color: #e9ecef;
        border: none;
        border-radius: 10px;
        color: #666;
        font-weight: 600;
        padding: 10px 20px;
        width: 100%;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary:hover {
        background-color: #dee2e6;
        color: #333;
    }

    .alert {
        margin-bottom: 20px;
        border-radius: 10px;
    }
</style>
</head>

<body>

<div class="card">
    <!-- LOGO -->
    <img src="assets/img/logo.png" class="logo" alt="EduResQ logo">

    <div class="card-header">
        <h5>Complete Google Sign-in</h5>
        <p class="user-email">
            <?php echo htmlspecialchars($googleUser['email']); ?>
        </p>
    </div>

    <div class="card-body">
        <!-- ERROR MESSAGE -->
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> <?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- ROLE FORM -->
        <form method="POST" action="index.php?action=google_role_submit" onsubmit="return validateRole()">
            <select name="role" id="roleSelect" class="form-select" required>
                <option value="" selected>Select Your Role</option>
                <option>Office of the Students Affairs and Services Head</option>
                <option>School Disaster Risk Reduction Management Coordinator</option>
                <option>First Aid Team</option>
                <option>Security Team</option>
                <option>Search and Rescue Team</option>
                <option>Documentation Team</option>
                <option>Communication Team</option>
            </select>

            <button type="submit" class="btn btn-primary">Continue</button>
        </form>

        <!-- CANCEL BUTTON -->
        <a href="index.php?action=logout" class="btn btn-secondary">Cancel and Logout</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function validateRole() {
    const select = document.getElementById('roleSelect');
    if (!select.value) {
        alert('Please select a role before continuing');
        return false;
    }
    return true;
}
</script>
</body>
</html>