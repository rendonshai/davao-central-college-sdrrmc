<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Minutes History - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

<style>
/* Page spacing */
body {
    background: #f8f9fa;
}

/* Cards (dashboard style, NOT login style) */
.card {
    border-radius: 12px;
}

/* Table improvements */
.table th {
    white-space: nowrap;
}

/* Buttons spacing */
.btn-sm {
    margin: 2px;
}

/* Mobile Fix */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.85rem;
    }

    .btn-sm {
        font-size: 0.75rem;
    }

    .header-actions {
        flex-direction: column;
        width: 100%;
    }

    .header-actions .btn {
        width: 100%;
    }
}
</style>
</head>

<body>

<div class="container-fluid py-3 px-3 px-md-4">

    <!-- HEADER -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold">Meeting Minutes History</h2>
            <p class="text-muted mb-0">Communication Team</p>
        </div>

        <div class="d-flex gap-2 flex-wrap header-actions mt-3 mt-md-0">
            <a href="index.php?action=create_meeting_minutes" class="btn btn-primary">Create New</a>
            <a href="index.php?action=upload_minutes_draft" class="btn btn-success">Upload Draft</a>
            <a href="index.php?action=home" class="btn btn-secondary">Dashboard</a>
        </div>
    </div>

    <!-- STATUS CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="text-primary">12</h5>
                    <p class="mb-0">Total Minutes</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="text-success">8</h5>
                    <p class="mb-0">Approved</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="text-warning">3</h5>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="text-danger">1</h5>
                    <p class="mb-0">Revisions</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Filters</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <select class="form-select">
                        <option>All Types</option>
                        <option>Planning</option>
                        <option>Coordination</option>
                        <option>Emergency</option>
                        <option>Review</option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <select class="form-select">
                        <option>All Status</option>
                        <option>Draft</option>
                        <option>Submitted</option>
                        <option>Under Review</option>
                        <option>Approved</option>
                        <option>Revisions Needed</option>
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <input type="date" class="form-control">
                </div>

                <div class="col-6 col-md-3">
                    <input type="date" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Meeting Minutes</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Meeting Title</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <th style="min-width:200px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>SDRRM Planning Meeting</td>
                            <td>Planning</td>
                            <td>2026-01-15</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>Well documented</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-success">Download</button>
                            </td>
                        </tr>

                        <tr>
                            <td>Emergency Response Coordination</td>
                            <td>Emergency</td>
                            <td>2026-01-10</td>
                            <td><span class="badge bg-warning">Revisions</span></td>
                            <td>Add more details</td>
                            <td>
                                <button class="btn btn-sm btn-primary">Edit</button>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                            </td>
                        </tr>

                        <tr>
                            <td>Monthly Team Coordination</td>
                            <td>Coordination</td>
                            <td>2026-01-05</td>
                            <td><span class="badge bg-info">Review</span></td>
                            <td>Submitted</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-secondary">Resubmit</button>
                            </td>
                        </tr>

                        <tr>
                            <td>Training Session Review</td>
                            <td>Review</td>
                            <td>2025-12-20</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>Complete</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-success">Download</button>
                            </td>
                        </tr>

                        <tr>
                            <td>Disaster Preparedness Workshop</td>
                            <td>Training</td>
                            <td>2025-12-15</td>
                            <td><span class="badge bg-success">Approved</span></td>
                            <td>Excellent</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-success">Download</button>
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