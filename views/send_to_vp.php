<!DOCTYPE html>
<html>
<head>
<title>Send to Vice President - EduResQ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: #f8f9fa;">

<div class="card p-4 shadow" style="width: 600px; max-width: 90%;">
    <div class="text-center mb-4">
        <h4 class="text-dark">Send Plan to Vice President</h4>
        <p class="text-muted">School Disaster Risk Reduction Management Coordinator</p>
    </div>

    <form method="POST" action="index.php?action=send_to_vp">
        <div class="mb-3">
            <label for="plan_id" class="form-label">Select Coordinator Plan to Send</label>
            <select class="form-select" id="plan_id" name="plan_id" required>
                <option value="">Choose a plan...</option>
                <!-- This would be populated with actual coordinator plans -->
                <option value="1">Coordinated SDRRM Plan 2026</option>
                <option value="2">Integrated Emergency Response Plan 2026</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="vp_email" class="form-label">Vice President Email</label>
            <input type="email" class="form-control" id="vp_email" name="vp_email" placeholder="vice.president@school.edu" required>
        </div>

        <div class="mb-3">
            <label for="president_email" class="form-label">President Email (for final approval)</label>
            <input type="email" class="form-control" id="president_email" name="president_email" placeholder="president@school.edu" required>
        </div>

        <div class="mb-3">
            <label for="submission_message" class="form-label">Submission Message</label>
            <textarea class="form-control" id="submission_message" name="submission_message" rows="4" placeholder="Message to accompany the plan submission">Dear Vice President,

Please review the attached coordinated disaster risk reduction management plan for the year. This plan integrates inputs from all relevant teams and requires your approval before proceeding to the President.

Best regards,
SDRRM Coordinator</textarea>
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <button type="submit" class="btn btn-success">Send to Vice President</button>
            <a href="index.php?action=home" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>