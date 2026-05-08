<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Meeting Minutes - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #f8f9fa);
    }

    .minutes-container {
        max-width: 950px;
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

    .form-section-title {
        font-weight: 600;
        margin-top: 20px;
        margin-bottom: 10px;
        color: #495057;
    }

    /* Sticky action buttons for mobile */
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
    <div class="minutes-container">
        <div class="card shadow-lg p-3 p-md-4">

            <div class="text-center mb-4">
                <h4 class="fw-semibold">Create Meeting Minutes</h4>
                <p class="text-muted mb-0">Communication Team</p>
            </div>

            <form method="POST" action="index.php?action=create_meeting_minutes">

                <!-- Basic Info -->
                <div class="form-section-title">Basic Information</div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meeting Title</label>
                        <input type="text" class="form-control" name="meeting_title" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meeting Type</label>
                        <select class="form-select" name="meeting_type" required>
                            <option value="">Select type...</option>
                            <option value="planning">Planning</option>
                            <option value="coordination">Coordination</option>
                            <option value="emergency">Emergency</option>
                            <option value="review">Review</option>
                            <option value="training">Training</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="meeting_date" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Start Time</label>
                        <input type="time" class="form-control" name="start_time" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">End Time</label>
                        <input type="time" class="form-control" name="end_time" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Venue</label>
                    <input type="text" class="form-control" name="venue" required>
                </div>

                <!-- Content -->
                <div class="form-section-title">Meeting Details</div>

                <div class="mb-3">
                    <label class="form-label">Attendees</label>
                    <textarea class="form-control" name="attendees" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Agenda</label>
                    <textarea class="form-control" name="agenda" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Discussion Points</label>
                    <textarea class="form-control" name="discussion_points" rows="5" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Decisions Made</label>
                    <textarea class="form-control" name="decisions" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Action Items</label>
                    <textarea class="form-control" name="action_items" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Next Meeting</label>
                    <input type="text" class="form-control" name="next_meeting">
                </div>

                <div class="mb-3">
                    <label class="form-label">Prepared By</label>
                    <input type="text" class="form-control"
                        value="<?php echo htmlspecialchars($_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname']); ?>"
                        readonly>
                </div>

                <!-- Sticky Action Buttons -->
                <div class="action-bar d-flex flex-column flex-md-row gap-2 justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Draft</button>
                    <button type="button" class="btn btn-secondary" onclick="window.print()">Print Preview</button>
                    <a href="index.php?action=home" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>