<!DOCTYPE html>
<html>
<head>
<title>Team Communication - EduResQ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    @media (max-width: 768px) {
        .container-fluid {
            padding: 10px;
        }
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 15px;
        }
        .d-flex.justify-content-between .btn {
            width: 100%;
        }
        .row {
            margin: 0;
        }
        .col-md-8, .col-md-4 {
            padding: 0 10px;
        }
        .message {
            margin-bottom: 10px;
        }
        .list-group-item {
            padding: 10px;
        }
        .list-group-item .d-flex {
            flex-direction: column;
            text-align: center;
        }
        .list-group-item .flex-shrink-0 {
            margin-bottom: 10px;
        }
    }
</style>
</head>

<body style="background: #f8f9fa;">

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Team Communication</h2>
            <p class="text-muted"><?php echo htmlspecialchars($_SESSION['user']['role'] ?? 'Team Member'); ?></p>
        </div>
        <a href="index.php?action=home" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Team Messages</h5>
                </div>
                <div class="card-body" style="height: 400px; overflow-y: auto;">
                    <div class="message mb-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <strong>FC</strong>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between">
                                    <strong>First Aid Team</strong>
                                    <small class="text-muted">2026-01-20 10:30 AM</small>
                                </div>
                                <p class="mb-1">Medical supplies inventory has been updated. All emergency kits are fully stocked.</p>
                            </div>
                        </div>
                    </div>

                    <div class="message mb-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <strong>SC</strong>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between">
                                    <strong>Security Team</strong>
                                    <small class="text-muted">2026-01-19 3:45 PM</small>
                                </div>
                                <p class="mb-1">Security patrol routes have been optimized. New emergency protocols implemented.</p>
                            </div>
                        </div>
                    </div>

                    <div class="message mb-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <strong>DT</strong>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between">
                                    <strong>Documentation Team</strong>
                                    <small class="text-muted">2026-01-18 9:15 AM</small>
                                </div>
                                <p class="mb-1">All incident reports from last month have been compiled and submitted to coordinator.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Send Message</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php?action=team_communication">
                        <div class="mb-3">
                            <label for="recipient_team" class="form-label">Send to Team</label>
                            <select class="form-select" id="recipient_team" name="recipient_team" required>
                                <option value="">Select team...</option>
                                <option value="coordinator">SDRRM Coordinator</option>
                                <option value="admin">Students Affairs Head</option>
                                <option value="first_aid">First Aid Team</option>
                                <option value="security">Security Team</option>
                                <option value="rescue">Search and Rescue Team</option>
                                <option value="documentation">Documentation Team</option>
                                <option value="communication">Communication Team</option>
                                <option value="all">All Teams</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="3" placeholder="Type your message here..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="emergency">Emergency</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Team Directory</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>OS</strong>
                            </div>
                            <div>
                                <strong>Office of Students Affairs</strong>
                                <br><small class="text-muted">Plan Creation & Coordination</small>
                            </div>
                        </div>

                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>SD</strong>
                            </div>
                            <div>
                                <strong>SDRRM Coordinator</strong>
                                <br><small class="text-muted">Plan Review & Approval</small>
                            </div>
                        </div>

                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>FA</strong>
                            </div>
                            <div>
                                <strong>First Aid Team</strong>
                                <br><small class="text-muted">Medical Response</small>
                            </div>
                        </div>

                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>SE</strong>
                            </div>
                            <div>
                                <strong>Security Team</strong>
                                <br><small class="text-muted">Campus Security</small>
                            </div>
                        </div>

                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>SR</strong>
                            </div>
                            <div>
                                <strong>Search & Rescue</strong>
                                <br><small class="text-muted">Emergency Response</small>
                            </div>
                        </div>

                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>DT</strong>
                            </div>
                            <div>
                                <strong>Documentation Team</strong>
                                <br><small class="text-muted">Records & Reports</small>
                            </div>
                        </div>

                        <div class="list-group-item d-flex align-items-center">
                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>CT</strong>
                            </div>
                            <div>
                                <strong>Communication Team</strong>
                                <br><small class="text-muted">Information & Updates</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>