<!DOCTYPE html>
<html lang="en">
<head>
<title>SDRRMC Dashboard - EduResQ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    :root {
        --primary-green: #1fa76f;
        --secondary-green: #2CD18F;
        --body-bg: #f8f9fa;
        --card-bg: #ffffff;
    }
    body { background-color: var(--body-bg); font-family: 'Segoe UI', sans-serif; }

    .dash-card {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .overview-card { display: flex; align-items: center; gap: 15px; }
    .overview-icon {
        width: 50px; height: 50px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }
    .bg-light-green { background: #e8f5e9; color: var(--primary-green); }
    .bg-light-blue { background: #e3f2fd; color: #1976d2; }
    .bg-light-warning { background: #fff8e1; color: #f57c00; }
    .bg-light-danger { background: #fbe9e7; color: #d32f2f; }

    .fc-button {
        border-radius: 8px !important;
        border: none !important;
        background: var(--primary-green) !important;
    }
    .fc-button:hover { background: #188f5e !important; }
    .fc-button-active { background: #16714d !important; }

    .event-type-badge { font-size: 0.75rem; padding: 3px 8px; border-radius: 4px; }
    .event-type-meeting { background: #e3f2fd; color: #1976d2; }
    .event-type-drill { background: #fff3e0; color: #f57c00; }
    .event-type-inspection { background: #fce4ec; color: #c2185b; }
    .event-type-training { background: #f3e5f5; color: #7b1fa2; }
    .event-type-coordination { background: #e8f5e8; color: #388e3c; }

    .upcoming-event-item {
        padding: 10px 12px;
        border-radius: 8px;
        border-left: 4px solid var(--primary-green);
        background: #f8f9fa;
        margin-bottom: 10px;
        transition: transform 0.15s;
    }
    .upcoming-event-item:hover { transform: translateX(3px); }
</style>
</head>
<body>

<?php include 'views/layouts/coordinator_navbar.php'; ?>

<div class="container-fluid px-4 pb-4">

    <!-- Overview Cards Row -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="dash-card overview-card">
                <div class="overview-icon bg-light-blue"><i class="fas fa-users-cog"></i></div>
                <div><h3 class="mb-0 fw-bold">10</h3><small class="text-muted">Active Committees</small></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="dash-card overview-card">
                <div class="overview-icon bg-light-warning"><i class="fas fa-stopwatch"></i></div>
                <div><h3 class="mb-0 fw-bold">2</h3><small class="text-muted">Upcoming Drills</small></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="dash-card overview-card">
                <div class="overview-icon bg-light-danger"><i class="fas fa-exclamation-triangle"></i></div>
                <div><h3 class="mb-0 fw-bold text-success">Normal</h3><small class="text-muted">Emergency Status</small></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="dash-card overview-card">
                <div class="overview-icon bg-light-green"><i class="fas fa-check-circle"></i></div>
                <div><h3 class="mb-0 fw-bold">95%</h3><small class="text-muted">Equipment Readiness</small></div>
            </div>
        </div>
    </div>

    <!-- Calendar Section (Main Focus) -->
    <div class="row">
        <div class="col-xl-9 mb-4">
            <div class="dash-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-calendar-alt text-success me-2"></i> Coordination Calendar</h5>
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addEventModal"><i class="fas fa-plus me-1"></i> Add Event</button>
                </div>
                <div id="coordinator-calendar" style="min-height: 500px;"></div>
            </div>
        </div>
        <div class="col-xl-3 mb-4">
            <div class="dash-card h-100">
                <h6 class="fw-bold mb-3"><i class="fas fa-clock text-warning me-2"></i>Upcoming Events</h6>
                <div id="upcomingEventsList">
                    <div class="upcoming-event-item">
                        <div class="fw-bold small">Earthquake Drill</div>
                        <small class="text-muted">Today &bull; 10:00 AM</small>
                        <span class="event-type-badge event-type-drill d-block mt-1">Drill</span>
                    </div>
                    <div class="upcoming-event-item" style="border-left-color: #c2185b;">
                        <div class="fw-bold small">Equipment Inspection</div>
                        <small class="text-muted">In 2 days &bull; 2:00 PM</small>
                        <span class="event-type-badge event-type-inspection d-block mt-1">Inspection</span>
                    </div>
                    <div class="upcoming-event-item" style="border-left-color: #1976d2;">
                        <div class="fw-bold small">Committee Meeting</div>
                        <small class="text-muted">In 5 days &bull; 9:00 AM</small>
                        <span class="event-type-badge event-type-meeting d-block mt-1">Meeting</span>
                    </div>
                </div>

                <hr>
                <h6 class="fw-bold mb-3"><i class="fas fa-palette text-info me-2"></i>Event Types</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="event-type-badge event-type-meeting">Meeting</span>
                    <span class="event-type-badge event-type-drill">Drill</span>
                    <span class="event-type-badge event-type-inspection">Inspection</span>
                    <span class="event-type-badge event-type-training">Training</span>
                    <span class="event-type-badge event-type-coordination">Coordination</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Event Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: #1fa76f; color: white;">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Event</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Event Title</label>
                    <input type="text" class="form-control" id="newEventTitle" placeholder="e.g. Fire Drill">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Date</label>
                        <input type="date" class="form-control" id="newEventDate">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Type</label>
                        <select class="form-select" id="newEventType">
                            <option value="meeting">Meeting</option>
                            <option value="drill">Drill</option>
                            <option value="inspection">Inspection</option>
                            <option value="training">Training</option>
                            <option value="coordination">Coordination</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="saveNewEvent">Save Event</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeColors = {
        meeting: '#1976d2', drill: '#f57c00', inspection: '#c2185b',
        training: '#7b1fa2', coordination: '#388e3c'
    };

    const calendarEl = document.getElementById('coordinator-calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
        height: '100%',
        events: [
            { title: 'Earthquake Drill', start: new Date().toISOString().split('T')[0], color: typeColors.drill },
            { title: 'Equipment Inspection', start: new Date(Date.now() + 2*86400000).toISOString().split('T')[0], color: typeColors.inspection },
            { title: 'Committee Meeting', start: new Date(Date.now() + 5*86400000).toISOString().split('T')[0], color: typeColors.meeting }
        ]
    });
    calendar.render();

    // Add event from modal
    document.getElementById('saveNewEvent').addEventListener('click', function() {
        const title = document.getElementById('newEventTitle').value;
        const date = document.getElementById('newEventDate').value;
        const type = document.getElementById('newEventType').value;
        if (title && date) {
            calendar.addEvent({ title: title, start: date, color: typeColors[type] || '#6c757d' });
            bootstrap.Modal.getInstance(document.getElementById('addEventModal')).hide();
            document.getElementById('newEventTitle').value = '';
            document.getElementById('newEventDate').value = '';
        }
    });
});
</script>
</body>
</html>
