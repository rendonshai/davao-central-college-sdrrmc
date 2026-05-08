<!DOCTYPE html>
<html>
<head>
<title>View Team Reports - EduResQ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body style="background: #f8f9fa;">

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Team Reports</h2>
            <p class="text-muted"><?php echo htmlspecialchars($_SESSION['user']['role'] ?? 'Team Member'); ?></p>
        </div>
        <div>
            <a href="index.php?action=submit_report" class="btn btn-primary me-2">Submit New Report</a>
            <a href="index.php?action=home" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Submitted Reports</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Report Title</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Emergency Drill Conducted</td>
                            <td>Activity Report</td>
                            <td>2026-01-20</td>
                            <td><span class="badge bg-success">Medium</span></td>
                            <td><span class="badge bg-success">Submitted</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View Details</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Medical Supplies Inventory</td>
                            <td>Status Update</td>
                            <td>2026-01-18</td>
                            <td><span class="badge bg-info">Low</span></td>
                            <td><span class="badge bg-success">Submitted</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View Details</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Fire Safety Training</td>
                            <td>Training Report</td>
                            <td>2026-01-15</td>
                            <td><span class="badge bg-warning">High</span></td>
                            <td><span class="badge bg-warning">Under Review</span></td>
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