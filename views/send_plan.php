<!DOCTYPE html>
<html>
<head>
<title>Send Plan to Coordinator - EduResQ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: #f8f9fa;">

<div class="card p-4 shadow" style="width: 600px; max-width: 90%;">
    <div class="text-center mb-4">
        <h4 class="text-dark">Send Plan to SDRRM Coordinator</h4>
        <p class="text-muted">Office of the Students Affairs and Services Head</p>
    </div>

    <form method="POST" action="index.php?action=send_plan">
        <div class="mb-3">
            <label for="plan_id" class="form-label">Select Plan to Send</label>
            <select class="form-select" id="plan_id" name="plan_id" required>
                <option value="">Choose a plan...</option>
                <!-- This would be populated with actual plans from database -->
                <option value="1">Emergency Preparedness Plan 2026</option>
                <option value="2">Disaster Response Plan 2026</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="coordinator_email" class="form-label">Coordinator Email</label>
            <input type="email" class="form-control" id="coordinator_email" name="coordinator_email" placeholder="coordinator@school.edu" required>
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="4" placeholder="Additional message to the coordinator">Please review the attached 1-year emergency preparedness plan and provide your coordination recommendations.</textarea>
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <button type="submit" class="btn btn-success">Send Plan</button>
            <a href="index.php?action=home" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>