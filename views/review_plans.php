<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Review Incoming Plans - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* 🔥 FORCE FIX FOR BROKEN LAYOUT */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f8f9fa;
}

/* OVERRIDE YOUR style.css PROBLEMS */
.container, .container-fluid {
    max-width: 100% !important;
    width: 100% !important;
}

/* REMOVE ANY FLOATING OR SIDEBAR ISSUES */
.row {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* CARD STYLE */
.card {
    border-radius: 12px;
    width: 100%;
}

/* TABLE FIX */
.table-responsive {
    width: 100%;
}

/* BUTTON SPACING */
.btn-sm {
    margin: 2px;
}

/* HEADER FIX */
.page-header {
    margin-bottom: 20px;
}

/* FIX WEIRD LEFT NARROW COLUMN ISSUE */
.main-content {
    width: 100%;
    padding: 0;
}

/* OPTIONAL: PREVENT ANY LEFT STUCK ELEMENT */
body > * {
    max-width: 100%;
}
</style>

</head>

<body>

<div class="container-fluid py-4 px-3">

    <!-- HEADER -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center page-header">
        <div>
            <h2 class="fw-bold">Review Incoming Plans</h2>
            <p class="text-muted mb-0">School Disaster Risk Reduction Management Coordinator</p>
        </div>
        <a href="index.php?action=home" class="btn btn-secondary mt-2 mt-md-0">
            Back to Dashboard
        </a>
    </div>

    <!-- FULL WIDTH ROW -->
    <div class="row">

        <!-- PLANS TABLE -->
        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Plans Awaiting Review</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Plan Title</th>
                                    <th>Submitted By</th>
                                    <th>Year</th>
                                    <th>Date Received</th>
                                    <th>Status</th>
                                    <th style="min-width:200px;">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>Emergency Preparedness Plan 2026</td>
                                    <td>Office of Students Affairs</td>
                                    <td>2026</td>
                                    <td>2026-01-15</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Review</button>
                                        <button class="btn btn-sm btn-success">Approve</button>
                                        <button class="btn btn-sm btn-danger">Reject</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Disaster Response Plan 2026</td>
                                    <td>Office of Students Affairs</td>
                                    <td>2026</td>
                                    <td>2025-12-20</td>
                                    <td><span class="badge bg-success">Reviewed</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">View</button>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- MEETING MINUTES -->
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Meeting Minutes for Review</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Meeting Title</th>
                                    <th>Submitted By</th>
                                    <th>Meeting Date</th>
                                    <th>Date Submitted</th>
                                    <th>Status</th>
                                    <th style="min-width:220px;">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>SDRRM Planning Meeting</td>
                                    <td>Communication Team</td>
                                    <td>2026-01-15</td>
                                    <td>2026-01-16</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Review</button>
                                        <button class="btn btn-sm btn-success">Approve</button>
                                        <button class="btn btn-sm btn-warning">Changes</button>
                                        <button class="btn btn-sm btn-outline-info">Download</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Emergency Response Coordination</td>
                                    <td>Communication Team</td>
                                    <td>2026-01-10</td>
                                    <td>2026-01-11</td>
                                    <td><span class="badge bg-danger">Revisions</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Review</button>
                                        <button class="btn btn-sm btn-success">Approve</button>
                                        <button class="btn btn-sm btn-outline-info">Download</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Monthly Team Coordination</td>
                                    <td>Communication Team</td>
                                    <td>2026-01-05</td>
                                    <td>2026-01-06</td>
                                    <td><span class="badge bg-success">Approved</span></td>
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

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>