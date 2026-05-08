<!DOCTYPE html>
<html>
<head>
<title>Upload Minutes Draft - EduResQ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    .upload-form {
        max-width: 700px;
        margin: 0 auto;
    }
    @media (max-width: 768px) {
        .upload-form {
            padding: 15px;
        }
        .d-flex.gap-2 {
            flex-direction: column;
        }
        .d-flex.gap-2 .btn {
            margin-bottom: 5px;
        }
    }
</style>
</head>

<body class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: #f8f9fa;">

<div class="container-fluid p-2 p-md-4">
    <div class="upload-form">
        <div class="card p-3 p-md-4 shadow">
            <div class="text-center mb-4">
                <h4 class="text-dark">Upload Minutes Draft to SDRRM Coordinator</h4>
                <p class="text-muted">Communication Team</p>
            </div>

            <form method="POST" action="index.php?action=upload_minutes_draft" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="minutes_id" class="form-label">Select Minutes Draft</label>
                    <select class="form-select" id="minutes_id" name="minutes_id" required>
                        <option value="">Choose draft to upload...</option>
                        <!-- This would be populated with actual draft minutes -->
                        <option value="1">SDRRM Planning Meeting - January 15, 2026</option>
                        <option value="2">Emergency Response Meeting - January 10, 2026</option>
                        <option value="3">Coordination Meeting - January 5, 2026</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="coordinator_email" class="form-label">SDRRM Coordinator Email</label>
                    <input type="email" class="form-control" id="coordinator_email" name="coordinator_email" placeholder="coordinator@school.edu" required>
                </div>

                <div class="mb-3">
                    <label for="file_upload" class="form-label">Upload Minutes File (Optional)</label>
                    <input type="file" class="form-control" id="file_upload" name="file_upload" accept=".pdf,.doc,.docx,.txt">
                    <div class="form-text">Upload a PDF, Word document, or text file of the minutes. If not uploaded, the system will generate from the draft.</div>
                </div>

                <div class="mb-3">
                    <label for="submission_message" class="form-label">Submission Message</label>
                    <textarea class="form-control" id="submission_message" name="submission_message" rows="4" placeholder="Message to accompany the minutes submission">Dear SDRRM Coordinator,

Please review the attached draft minutes of our recent meeting. Your feedback and approval are requested to finalize the documentation.

Best regards,
Communication Team</textarea>
                </div>

                <div class="mb-3">
                    <label for="priority" class="form-label">Priority Level</label>
                    <select class="form-select" id="priority" name="priority">
                        <option value="normal">Normal</option>
                        <option value="urgent">Urgent</option>
                        <option value="confidential">Confidential</option>
                    </select>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="request_feedback" name="request_feedback" checked>
                        <label class="form-check-label" for="request_feedback">
                            Request feedback from coordinator within 3 business days
                        </label>
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>Note:</strong> Once uploaded, the SDRRM Coordinator will receive notification and can review, approve, or request changes to the minutes.
                </div>

                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button type="submit" class="btn btn-success">Upload to Coordinator</button>
                    <a href="index.php?action=create_meeting_minutes" class="btn btn-primary">Create New Minutes</a>
                    <a href="index.php?action=home" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>