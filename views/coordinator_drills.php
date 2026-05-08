<!DOCTYPE html>
<html lang="en">
<head>
<title>Drill Management - EduResQ</title>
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

    /* Kanban Board */
    .kanban-board { display: flex; gap: 20px; overflow-x: auto; padding-bottom: 10px; }
    .kanban-column {
        min-width: 280px; flex: 1;
        background: #f1f4f8; border-radius: 10px; padding: 15px;
        display: flex; flex-direction: column;
    }
    .kanban-header {
        font-weight: 600; margin-bottom: 15px;
        display: flex; justify-content: space-between; align-items: center;
        padding-bottom: 10px; border-bottom: 2px solid #dee2e6;
    }
    .kanban-cards { min-height: 120px; display: flex; flex-direction: column; gap: 10px; }
    .kanban-card {
        background: white; padding: 15px; border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05); cursor: grab;
        border-left: 4px solid var(--primary-green);
        transition: box-shadow 0.2s, transform 0.15s;
    }
    .kanban-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.12); transform: translateY(-2px); }
    .kanban-card:active { cursor: grabbing; }
    .kanban-card.sortable-ghost { opacity: 0.4; }

    .quick-action-btn {
        padding: 15px; border-radius: 10px; font-weight: 600;
        display: flex; flex-direction: column; align-items: center; gap: 10px;
        transition: transform 0.2s;
    }
    .quick-action-btn:hover { transform: translateY(-3px); }

    .chat-box {
        height: 280px; overflow-y: auto; background: #f8f9fa;
        border-radius: 8px; padding: 15px; margin-bottom: 15px;
    }
    .chat-message {
        margin-bottom: 12px; padding: 10px 15px; border-radius: 15px; max-width: 85%;
    }
    .chat-message.received { background: white; border: 1px solid #dee2e6; }
    .chat-message.sent { background: #e8f5e9; margin-left: auto; }
</style>
</head>
<body>

<?php include 'views/layouts/coordinator_navbar.php'; ?>

<div class="container-fluid px-4 pb-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="fas fa-tasks text-success me-2"></i>Drill & Incident Management</h4>
            <p class="text-muted mb-0">Manage drills across stages using the Kanban board. Drag cards between columns.</p>
        </div>
    </div>

    <!-- Emergency Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex gap-3 flex-wrap">
                <button class="btn btn-danger quick-action-btn flex-fill">
                    <i class="fas fa-radiation fa-2x"></i> Declare Emergency
                </button>
                <button class="btn btn-warning quick-action-btn flex-fill text-dark">
                    <i class="fas fa-play-circle fa-2x"></i> Start Drill
                </button>
                <button class="btn btn-info quick-action-btn flex-fill text-white">
                    <i class="fas fa-bullhorn fa-2x"></i> Broadcast Alert
                </button>
                <button class="btn btn-success quick-action-btn flex-fill">
                    <i class="fas fa-file-export fa-2x"></i> Generate Report
                </button>
                <button class="btn btn-secondary quick-action-btn flex-fill">
                    <i class="fas fa-clipboard-check fa-2x"></i> View Attendance
                </button>
                <button class="btn btn-dark quick-action-btn flex-fill">
                    <i class="fas fa-clipboard-list fa-2x"></i> Incident Logs
                </button>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dash-card">
                <div class="kanban-board">
                    <!-- Column 1: Preparation -->
                    <div class="kanban-column">
                        <div class="kanban-header">
                            <span><i class="fas fa-clipboard-list me-2 text-warning"></i>Preparation</span>
                            <span class="badge bg-warning text-dark rounded-pill" id="count-prep">2</span>
                        </div>
                        <div class="kanban-cards" id="stage-prep">
                            <div class="kanban-card" style="border-left-color: #f57c00;">
                                <h6 class="fw-bold mb-1">Earthquake Drill Briefing</h6>
                                <p class="text-muted small mb-2">Ensure all floor leaders are briefed on evacuation routes.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-warning text-dark">Pending</span>
                                    <small class="text-muted"><i class="fas fa-user me-1"></i>Floor Leaders</small>
                                </div>
                            </div>
                            <div class="kanban-card" style="border-left-color: #1976d2;">
                                <h6 class="fw-bold mb-1">Equipment Check</h6>
                                <p class="text-muted small mb-2">First Aid Team to verify kits are complete.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-info">In Progress</span>
                                    <small class="text-muted"><i class="fas fa-user me-1"></i>First Aid</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Active Response -->
                    <div class="kanban-column">
                        <div class="kanban-header">
                            <span><i class="fas fa-bolt me-2 text-danger"></i>Active Response</span>
                            <span class="badge bg-danger rounded-pill" id="count-active">1</span>
                        </div>
                        <div class="kanban-cards" id="stage-active">
                            <div class="kanban-card" style="border-left-color: #dc3545;">
                                <h6 class="fw-bold mb-1">Fire Alarm Test - Bldg A</h6>
                                <p class="text-muted small mb-2">Alarm system testing in progress.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-danger">Urgent</span>
                                    <small class="text-muted"><i class="fas fa-user me-1"></i>Fire Fighting</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 3: Evacuation / Assembly -->
                    <div class="kanban-column">
                        <div class="kanban-header">
                            <span><i class="fas fa-people-arrows me-2 text-primary"></i>Evacuation / Assembly</span>
                            <span class="badge bg-primary rounded-pill" id="count-evac">0</span>
                        </div>
                        <div class="kanban-cards" id="stage-evac">
                        </div>
                    </div>

                    <!-- Column 4: Resolution & Debrief -->
                    <div class="kanban-column">
                        <div class="kanban-header">
                            <span><i class="fas fa-check-double me-2 text-success"></i>Resolution & Debrief</span>
                            <span class="badge bg-success rounded-pill" id="count-resolve">1</span>
                        </div>
                        <div class="kanban-cards" id="stage-resolve">
                            <div class="kanban-card" style="border-left-color: #28a745;">
                                <h6 class="fw-bold mb-1">Fire Drill Q1 Recap</h6>
                                <p class="text-muted small mb-2">Upload minutes and attendance sheet.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-success">Completed</span>
                                    <small class="text-muted"><i class="fas fa-user me-1"></i>Documentation</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Communication Panel -->
    <div class="row">
        <div class="col-xl-12 mb-4">
            <div class="dash-card">
                <h5 class="fw-bold mb-3"><i class="fas fa-comments text-info me-2"></i> Live Communication</h5>
                <div class="row">
                    <div class="col-md-8">
                        <div class="chat-box">
                            <div class="text-center text-muted small mb-3">Today</div>
                            <div class="chat-message received">
                                <strong class="d-block text-primary small">Security Team</strong>
                                All perimeter gates secured for upcoming drill.
                                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">08:45 AM</small>
                            </div>
                            <div class="chat-message received">
                                <strong class="d-block text-danger small">First Aid Team</strong>
                                Medical kits restocked in North Wing.
                                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">09:12 AM</small>
                            </div>
                            <div class="chat-message sent">
                                <strong class="d-block text-success small">You (Coordinator)</strong>
                                Copy that. Prepare for general assembly at 10:00 AM.
                                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">09:15 AM</small>
                            </div>
                            <div class="chat-message received">
                                <strong class="d-block text-warning small">Evacuation Team</strong>
                                Assembly area B is now clear and ready.
                                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">09:30 AM</small>
                            </div>
                        </div>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Type a message...">
                            <button class="btn btn-success" type="button"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-history me-2"></i>Notification History</h6>
                        <div style="max-height: 300px; overflow-y: auto;">
                            <div class="border-start border-3 border-danger ps-3 mb-3">
                                <small class="fw-bold d-block">Emergency Alert Sent</small>
                                <small class="text-muted">Sent to all committees — 2 days ago</small>
                            </div>
                            <div class="border-start border-3 border-warning ps-3 mb-3">
                                <small class="fw-bold d-block">Drill Reminder</small>
                                <small class="text-muted">Sent to Floor Leaders — 3 days ago</small>
                            </div>
                            <div class="border-start border-3 border-info ps-3 mb-3">
                                <small class="fw-bold d-block">Meeting Notice</small>
                                <small class="text-muted">Sent to Security Team — 5 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const columns = {
        'stage-prep': 'count-prep',
        'stage-active': 'count-active',
        'stage-evac': 'count-evac',
        'stage-resolve': 'count-resolve'
    };

    function updateCounts() {
        for (const [colId, countId] of Object.entries(columns)) {
            const el = document.getElementById(colId);
            const badge = document.getElementById(countId);
            if (el && badge) badge.textContent = el.children.length;
        }
    }

    Object.keys(columns).forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            new Sortable(el, {
                group: 'kanban',
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: updateCounts
            });
        }
    });
});
</script>
</body>
</html>
