<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prepare Meeting Letter - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #f8f9fa);
    }

    .container-box {
        max-width: 850px;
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
        padding: 10px 18px;
    }

    .section-title {
        font-weight: 600;
        margin-top: 20px;
        margin-bottom: 10px;
        color: #495057;
    }

    /* Sticky buttons */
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
                <h4 class="fw-semibold">Prepare Meeting / Conduct Letter</h4>
                <p class="text-muted mb-0">
                    School Disaster Risk Reduction Management Coordinator
                </p>
            </div>

            <form method="POST" action="index.php?action=prepare_meeting_letter">

                <!-- Letter Info -->
                <div class="section-title">Letter Information</div>

                <div class="mb-3">
                    <label class="form-label">Letter Type</label>
                    <select class="form-select" name="letter_type" required>
                        <option value="">Select letter type...</option>
                        <option value="meeting">Meeting Request Letter</option>
                        <option value="conduct">Letter of Conduct</option>
                        <option value="approval">Approval Notification Letter</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Recipient</label>
                    <input type="text" class="form-control" name="recipient" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" class="form-control" name="subject" required>
                </div>

                <!-- Meeting Details -->
                <div class="section-title">Meeting Details (Optional)</div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="meeting_date">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Time</label>
                        <input type="time" class="form-control" name="meeting_time">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Venue</label>
                        <input type="text" class="form-control" name="venue">
                    </div>
                </div>

                <!-- Content -->
                <div class="section-title">Letter Content</div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea class="form-control" name="letter_content" rows="6" required></textarea>
                </div>

                <!-- Attachments -->
                <div class="section-title">Attachments</div>

                <div class="mb-3">
                    <label class="form-label">Related Documents</label>
                    <select class="form-select" name="attachments[]" multiple>
                        <option value="plan_2026">Coordinated Plan 2026</option>
                        <option value="vp_approval">VP Approval Letter</option>
                        <option value="president_approval">President Approval Letter</option>
                    </select>
                    <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</small>
                </div>

                <!-- Buttons -->
                <div class="action-bar d-flex flex-column flex-md-row gap-2 justify-content-center">
                    <button type="submit" class="btn btn-primary">Generate Letter</button>
                    <a href="index.php?action=home" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>