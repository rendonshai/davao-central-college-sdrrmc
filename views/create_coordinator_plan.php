<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Coordinator Plan - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #f8f9fa);
    }

    .container-box {
        max-width: 900px;
        margin: auto;
    }

    .card {
        border-radius: 16px;
    }

    .form-control, .form-select {
        border-radius: 10px;
    }

    textarea.form-control {
        resize: vertical;
    }

    .btn {
        border-radius: 10px;
        padding: 10px 20px;
    }

    .section-title {
        font-weight: 600;
        margin-top: 20px;
        margin-bottom: 10px;
        color: #495057;
    }

    /* Sticky buttons (mobile friendly) */
    .action-bar {
        position: sticky;
        bottom: 0;
        background: #fff;
        padding: 10px;
        border-top: 1px solid #ddd;
        z-index: 10;
    }

    @media (min-width: 768px) {
        .action-bar {
            position: static;
            border: none;
            padding-top: 20px;
        }
    }
</style>
</head>

<body>

<div class="container py-4">
    <div class="container-box">
        <div class="card shadow-lg p-3 p-md-4">

            <div class="text-center mb-4">
                <h4 class="fw-semibold">Create Coordinator Yearly Plan</h4>
                <p class="text-muted mb-0">
                    School Disaster Risk Reduction Management Coordinator
                </p>
            </div>

            <form method="POST" action="index.php?action=create_coordinator_plan">

                <!-- Basic Info -->
                <div class="section-title">Basic Information</div>

                <div class="mb-3">
                    <label class="form-label">Plan Title</label>
                    <input type="text" class="form-control" name="plan_title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Plan Year</label>
                    <select class="form-select" name="plan_year" required>
                        <option value="">Select Year</option>
                        <option>2026</option>
                        <option>2027</option>
                        <option>2028</option>
                    </select>
                </div>

                <!-- Coordination Details -->
                <div class="section-title">Coordination Details</div>

                <div class="mb-3">
                    <label class="form-label">Coordination Objectives</label>
                    <textarea class="form-control" name="coordination_objectives" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Integrated Strategies</label>
                    <textarea class="form-control" name="integrated_strategies" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Resource Allocation</label>
                    <textarea class="form-control" name="resource_allocation" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Implementation Timeline</label>
                    <textarea class="form-control" name="implementation_timeline" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Approval Requirements</label>
                    <textarea class="form-control" name="approval_requirements" rows="2" required></textarea>
                </div>

                <!-- Buttons -->
                <div class="action-bar d-flex flex-column flex-md-row gap-2 justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Coordinator Plan</button>
                    <a href="index.php?action=home" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>