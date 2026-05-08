<!DOCTYPE html>
<html lang="en">
<head>
<title>Committees - EduResQ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    :root { --primary-green: #1fa76f; --body-bg: #f8f9fa; --card-bg: #ffffff; }
    body { background-color: var(--body-bg); font-family: 'Segoe UI', sans-serif; }

    .dash-card {
        background: var(--card-bg); border-radius: 12px; padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .status-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 6px; }
    .status-active { background: #28a745; }
    .status-standby { background: #6c757d; }
    .status-responding { background: #0d6efd; }
    .status-offline { background: #343a40; }

    .committee-avatar {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; color: white;
    }
</style>
</head>
<body>

<?php include 'views/layouts/coordinator_navbar.php'; ?>

<div class="container-fluid px-4 pb-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="fas fa-users text-success me-2"></i>Committee Management</h4>
            <p class="text-muted mb-0">Monitor committee statuses and send notifications to teams.</p>
        </div>
    </div>

    <div class="row">
        <!-- Committee Status Monitoring Table -->
        <div class="col-xl-8 mb-4">
            <div class="dash-card h-100">
                <h5 class="fw-bold mb-3"><i class="fas fa-shield-alt text-secondary me-2"></i> Committee Status Monitoring</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Committee Name</th>
                                <th>Status</th>
                                <th>Active Members</th>
                                <th>Last Activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#1976d2;"><i class="fas fa-user-shield"></i></div>Security Team</div></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>12</td>
                                <td>10 mins ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#f57c00;"><i class="fas fa-running"></i></div>Evacuation Team</div></td>
                                <td><span class="badge bg-secondary">On Standby</span></td>
                                <td>25</td>
                                <td>1 hour ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#e53935;"><i class="fas fa-map-signs"></i></div>Floor Leaders</div></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>18</td>
                                <td>30 mins ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#8e24aa;"><i class="fas fa-search"></i></div>Search and Rescue</div></td>
                                <td><span class="badge bg-secondary">On Standby</span></td>
                                <td>14</td>
                                <td>3 hours ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#00897b;"><i class="fas fa-file-alt"></i></div>Documentation Team</div></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>6</td>
                                <td>Just now</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#d32f2f;"><i class="fas fa-first-aid"></i></div>First Aid Team</div></td>
                                <td><span class="badge bg-primary">Responding</span></td>
                                <td>8</td>
                                <td>Just now</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#ff6f00;"><i class="fas fa-fire-extinguisher"></i></div>Fire Fighting Team</div></td>
                                <td><span class="badge bg-dark">Offline</span></td>
                                <td>15</td>
                                <td>2 days ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#4caf50;"><i class="fas fa-hands-helping"></i></div>Patient and Rescue</div></td>
                                <td><span class="badge bg-secondary">On Standby</span></td>
                                <td>10</td>
                                <td>5 hours ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#795548;"><i class="fas fa-box-open"></i></div>Salvage Team</div></td>
                                <td><span class="badge bg-dark">Offline</span></td>
                                <td>9</td>
                                <td>1 day ago</td>
                            </tr>
                            <tr>
                                <td><div class="d-flex align-items-center"><div class="committee-avatar me-2" style="background:#0288d1;"><i class="fas fa-broadcast-tower"></i></div>Communication Team</div></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>7</td>
                                <td>15 mins ago</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Committee Notification Panel -->
        <div class="col-xl-4 mb-4">
            <div class="dash-card h-100">
                <h5 class="fw-bold mb-3"><i class="fas fa-paper-plane text-warning me-2"></i> Send Notification To</h5>
                <form>
                    <div class="mb-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="selectAllCommittees">
                            <label class="form-check-label fw-bold" for="selectAllCommittees">Send to All Committees</label>
                        </div>
                        <div class="border rounded p-2" style="max-height: 220px; overflow-y: auto;">
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="1" id="c1"><label class="form-check-label" for="c1">Security Team</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="2" id="c2"><label class="form-check-label" for="c2">Evacuation Team</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="3" id="c3"><label class="form-check-label" for="c3">Floor Leaders</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="4" id="c4"><label class="form-check-label" for="c4">Search and Rescue</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="5" id="c5"><label class="form-check-label" for="c5">Documentation Team</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="6" id="c6"><label class="form-check-label" for="c6">Patient and Rescue</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="7" id="c7"><label class="form-check-label" for="c7">First Aid Team</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="8" id="c8"><label class="form-check-label" for="c8">Fire Fighting Team</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="9" id="c9"><label class="form-check-label" for="c9">Salvage Team</label></div>
                            <div class="form-check"><input class="form-check-input committee-check" type="checkbox" value="10" id="c10"><label class="form-check-label" for="c10">Communication Team</label></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Notification Type</label>
                        <select class="form-select">
                            <option>Alert / Emergency</option>
                            <option>Drill Preparation</option>
                            <option>Meeting Reminder</option>
                            <option>General Update</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Message</label>
                        <textarea class="form-control" rows="4" placeholder="Enter your message here..."></textarea>
                    </div>
                    <button type="button" class="btn btn-success w-100 fw-bold" style="background: #1fa76f; border: none;">
                        Send Notification <i class="fas fa-paper-plane ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAllCommittees');
    const checks = document.querySelectorAll('.committee-check');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checks.forEach(cb => cb.checked = this.checked);
        });
    }
});
</script>
</body>
</html>
