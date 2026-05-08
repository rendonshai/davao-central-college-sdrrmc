<!DOCTYPE html>
<html>
<head>
<title>View Sent Plans - EduResQ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body style="background: #f8f9fa;">

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Submitted Plans</h2>
            <p class="text-muted">Office of the Students Affairs and Services Head</p>
        </div>
        <a href="index.php?action=home" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Your Submitted Plans</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Plan Title</th>
                            <th>Year</th>
                            <th>Submitted To</th>
                            <th>Status</th>
                            <th>Date Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Emergency Preparedness Plan 2026</td>
                            <td>2026</td>
                            <td>SDRRM Coordinator</td>
                            <td><span class="badge bg-warning">Pending Review</span></td>
                            <td>2026-01-15</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View Details</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Disaster Response Plan 2026</td>
                            <td>2026</td>
                            <td>SDRRM Coordinator</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>2025-12-20</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View Details</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>