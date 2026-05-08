<!DOCTYPE html>
<html>
<head>
<title>Submit Report - EduResQ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: #f8f9fa;">

<div class="card p-4 shadow" style="width: 700px; max-width: 90%;">
    <div class="text-center mb-4">
        <h4 class="text-dark">Submit Team Report</h4>
        <p class="text-muted"><?php echo htmlspecialchars($_SESSION['user']['role'] ?? 'Team Member'); ?></p>
    </div>

    <form method="POST" action="index.php?action=submit_report">
        <div class="mb-3">
            <label for="report_type" class="form-label">Report Type</label>
            <select class="form-select" id="report_type" name="report_type" required>
                <option value="">Select report type...</option>
                <option value="incident">Incident Report</option>
                <option value="activity">Activity Report</option>
                <option value="status">Status Update</option>
                <option value="emergency">Emergency Response Report</option>
                <option value="training">Training Report</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="report_title" class="form-label">Report Title</label>
            <input type="text" class="form-control" id="report_title" name="report_title" placeholder="Enter report title" required>
        </div>

        <div class="mb-3">
            <label for="incident_date" class="form-label">Date of Incident/Activity</label>
            <input type="date" class="form-control" id="incident_date" name="incident_date" required>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="location" placeholder="Location of incident/activity" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" placeholder="Detailed description of the incident, activities, or updates" required></textarea>
        </div>

        <div class="mb-3">
            <label for="actions_taken" class="form-label">Actions Taken</label>
            <textarea class="form-control" id="actions_taken" name="actions_taken" rows="4" placeholder="Describe actions taken or response measures" required></textarea>
        </div>

        <div class="mb-3">
            <label for="recommendations" class="form-label">Recommendations</label>
            <textarea class="form-control" id="recommendations" name="recommendations" rows="3" placeholder="Any recommendations or follow-up actions needed"></textarea>
        </div>

        <div class="mb-3">
            <label for="priority" class="form-label">Priority Level</label>
            <select class="form-select" id="priority" name="priority" required>
                <option value="">Select priority...</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <button type="submit" class="btn btn-primary">Submit Report</button>
            <a href="index.php?action=home" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>