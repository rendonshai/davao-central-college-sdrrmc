<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calendar - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #f8f9fa);
    }

    .calendar-container {
        max-width: 1200px;
        margin: auto;
    }

    .card {
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .fc-header-toolbar {
        margin-bottom: 1em !important;
    }

    .fc-button {
        border-radius: 8px !important;
        border: none !important;
        background: #0d6efd !important;
    }

    .fc-button:hover {
        background: #0b5ed7 !important;
    }

    .event-card {
        transition: transform 0.2s;
    }

    .event-card:hover {
        transform: translateY(-2px);
    }

    .priority-high {
        border-left: 4px solid #dc3545;
    }

    .priority-medium {
        border-left: 4px solid #ffc107;
    }

    .priority-low {
        border-left: 4px solid #28a745;
    }

    .priority-critical {
        border-left: 4px solid #6f42c1;
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    }

    .modal-lg {
        max-width: 800px;
    }

    .calendar-sidebar {
        background: white;
        border-radius: 12px;
        padding: 20px;
        height: fit-content;
    }

    .upcoming-events {
        max-height: 400px;
        overflow-y: auto;
    }

    .event-type-badge {
        font-size: 0.75rem;
        padding: 2px 6px;
        border-radius: 4px;
    }

    .event-type-meeting { background: #e3f2fd; color: #1976d2; }
    .event-type-training { background: #f3e5f5; color: #7b1fa2; }
    .event-type-drill { background: #fff3e0; color: #f57c00; }
    .event-type-inspection { background: #fce4ec; color: #c2185b; }
    .event-type-coordination { background: #e8f5e8; color: #388e3c; }
    .event-type-other { background: #f5f5f5; color: #616161; }
</style>
</head>

<body>

<div class="container-fluid py-4">
    <div class="calendar-container">
        <div class="row">
            <!-- Calendar Main View -->
            <div class="col-lg-9 mb-4">
                <div class="card p-4">
                    <div class="text-center mb-4">
                        <h4 class="fw-semibold">SDRRMC Coordinator Calendar</h4>
                        <p class="text-muted mb-0">Manage your disaster response coordination events</p>
                    </div>

                    <div id="calendar"></div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="calendar-sidebar mb-4">
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#eventModal" onclick="openEventModal()">
                        <i class="fas fa-plus me-2"></i>Add Event
                    </button>
                    <button class="btn btn-outline-secondary w-100 mb-3" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Calendar
                    </button>

                    <h6 class="fw-bold mb-3">Upcoming Events</h6>
                    <div class="upcoming-events" id="upcomingEvents">
                        <!-- Events will be loaded here -->
                    </div>
                </div>

                <!-- Event Types Legend -->
                <div class="calendar-sidebar">
                    <h6 class="fw-bold mb-3">Event Types</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="event-type-badge event-type-meeting">Meeting</span>
                        <span class="event-type-badge event-type-training">Training</span>
                        <span class="event-type-badge event-type-drill">Drill</span>
                        <span class="event-type-badge event-type-inspection">Inspection</span>
                        <span class="event-type-badge event-type-coordination">Coordination</span>
                        <span class="event-type-badge event-type-other">Other</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalTitle">Add New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="eventForm">
                <div class="modal-body">
                    <input type="hidden" id="eventId" name="event_id">

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Event Title *</label>
                            <input type="text" class="form-control" id="eventTitle" name="title" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="eventPriority" name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="eventDescription" name="description" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event Date *</label>
                            <input type="date" class="form-control" id="eventDate" name="event_date" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="eventStartTime" name="start_time">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-control" id="eventEndTime" name="end_time">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" id="eventLocation" name="location">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Event Type</label>
                            <select class="form-select" id="eventType" name="event_type">
                                <option value="meeting" selected>Meeting</option>
                                <option value="training">Training</option>
                                <option value="drill">Drill</option>
                                <option value="inspection">Inspection</option>
                                <option value="coordination">Coordination</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="eventStatus" name="status">
                                <option value="scheduled" selected>Scheduled</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="postponed">Postponed</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Reminder (minutes before)</label>
                            <input type="number" class="form-control" id="eventReminder" name="reminder_minutes" value="15" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Attendees (one email per line)</label>
                        <textarea class="form-control" id="eventAttendees" name="attendees_text" rows="3" placeholder="email1@example.com&#10;email2@example.com"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveEventBtn">Save Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventDetailsContent">
                <!-- Event details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" id="editEventBtn">Edit</button>
                <button type="button" class="btn btn-danger" id="deleteEventBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        height: 'auto',
        events: function(fetchInfo, successCallback, failureCallback) {
            fetch('index.php?action=calendar_api&method=get_events', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    start: fetchInfo.startStr,
                    end: fetchInfo.endStr
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const events = data.events.map(event => ({
                        id: event.id,
                        title: event.title,
                        start: event.event_date + (event.start_time ? 'T' + event.start_time : ''),
                        end: event.event_date + (event.end_time ? 'T' + event.end_time : ''),
                        backgroundColor: getEventColor(event.priority, event.event_type),
                        borderColor: getEventColor(event.priority, event.event_type),
                        extendedProps: event
                    }));
                    successCallback(events);
                } else {
                    failureCallback(data.error);
                }
            })
            .catch(error => failureCallback(error));
        },
        eventClick: function(info) {
            showEventDetails(info.event.extendedProps);
        },
        dateClick: function(info) {
            openEventModal(info.dateStr);
        }
    });

    calendar.render();
    loadUpcomingEvents();

    // Event form handling
    document.getElementById('eventForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const eventData = {
            title: formData.get('title'),
            description: formData.get('description'),
            event_date: formData.get('event_date'),
            start_time: formData.get('start_time'),
            end_time: formData.get('end_time'),
            location: formData.get('location'),
            event_type: formData.get('event_type'),
            priority: formData.get('priority'),
            status: formData.get('status'),
            reminder_minutes: parseInt(formData.get('reminder_minutes')) || 15,
            attendees: formData.get('attendees_text').split('\n').map(email => email.trim()).filter(email => email)
        };

        const eventId = formData.get('event_id');
        const method = eventId ? 'update_event' : 'create_event';

        fetch('index.php?action=calendar_api&method=' + method + (eventId ? '&id=' + eventId : ''), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(eventData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                calendar.refetchEvents();
                loadUpcomingEvents();
                bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
                showAlert('Event ' + (eventId ? 'updated' : 'created') + ' successfully!', 'success');
            } else {
                showAlert(data.error || 'Failed to save event', 'danger');
            }
        })
        .catch(error => {
            showAlert('Error: ' + error.message, 'danger');
        });
    });

    // Delete event
    document.getElementById('deleteEventBtn').addEventListener('click', function() {
        const eventId = this.dataset.eventId;
        if (confirm('Are you sure you want to delete this event?')) {
            fetch('index.php?action=calendar_api&method=delete_event&id=' + eventId, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    calendar.refetchEvents();
                    loadUpcomingEvents();
                    bootstrap.Modal.getInstance(document.getElementById('eventDetailsModal')).hide();
                    showAlert('Event deleted successfully!', 'success');
                } else {
                    showAlert(data.error || 'Failed to delete event', 'danger');
                }
            });
        }
    });

    // Edit event
    document.getElementById('editEventBtn').addEventListener('click', function() {
        const eventData = JSON.parse(this.dataset.eventData);
        openEventModal(null, eventData);
        bootstrap.Modal.getInstance(document.getElementById('eventDetailsModal')).hide();
    });
});

function getEventColor(priority, eventType) {
    const colors = {
        'low': '#28a745',
        'medium': '#ffc107',
        'high': '#fd7e14',
        'critical': '#dc3545'
    };
    return colors[priority] || '#6c757d';
}

function openEventModal(dateStr = null, eventData = null) {
    const modal = new bootstrap.Modal(document.getElementById('eventModal'));
    const form = document.getElementById('eventForm');
    const title = document.getElementById('eventModalTitle');

    if (eventData) {
        title.textContent = 'Edit Event';
        document.getElementById('eventId').value = eventData.id;
        document.getElementById('eventTitle').value = eventData.title;
        document.getElementById('eventDescription').value = eventData.description || '';
        document.getElementById('eventDate').value = eventData.event_date;
        document.getElementById('eventStartTime').value = eventData.start_time || '';
        document.getElementById('eventEndTime').value = eventData.end_time || '';
        document.getElementById('eventLocation').value = eventData.location || '';
        document.getElementById('eventType').value = eventData.event_type;
        document.getElementById('eventPriority').value = eventData.priority;
        document.getElementById('eventStatus').value = eventData.status;
        document.getElementById('eventReminder').value = eventData.reminder_minutes;

        const attendees = eventData.attendees ? JSON.parse(eventData.attendees) : [];
        document.getElementById('eventAttendees').value = attendees.join('\n');
    } else {
        title.textContent = 'Add New Event';
        form.reset();
        if (dateStr) {
            document.getElementById('eventDate').value = dateStr;
        }
        document.getElementById('eventId').value = '';
    }

    modal.show();
}

function showEventDetails(eventData) {
    const content = document.getElementById('eventDetailsContent');
    const attendees = eventData.attendees ? JSON.parse(eventData.attendees) : [];

    content.innerHTML = `
        <div class="event-details">
            <h6 class="fw-bold">${eventData.title}</h6>
            <p class="text-muted mb-2"><i class="fas fa-calendar me-2"></i>${formatDate(eventData.event_date)}</p>
            ${eventData.start_time ? `<p class="text-muted mb-2"><i class="fas fa-clock me-2"></i>${eventData.start_time} - ${eventData.end_time || 'End of day'}</p>` : ''}
            ${eventData.location ? `<p class="text-muted mb-2"><i class="fas fa-map-marker-alt me-2"></i>${eventData.location}</p>` : ''}
            <p class="mb-2"><span class="badge bg-secondary">${eventData.event_type}</span> <span class="badge bg-${getPriorityColor(eventData.priority)}">${eventData.priority}</span></p>
            ${eventData.description ? `<p class="mb-2">${eventData.description}</p>` : ''}
            ${attendees.length > 0 ? `<div class="mb-2"><strong>Attendees:</strong><br>${attendees.map(email => `<small class="text-muted">${email}</small>`).join('<br>')}</div>` : ''}
        </div>
    `;

    document.getElementById('editEventBtn').dataset.eventData = JSON.stringify(eventData);
    document.getElementById('deleteEventBtn').dataset.eventId = eventData.id;

    const modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
    modal.show();
}

function formatDate(dateStr) {
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function getPriorityColor(priority) {
    const colors = {
        'low': 'success',
        'medium': 'warning',
        'high': 'danger',
        'critical': 'dark'
    };
    return colors[priority] || 'secondary';
}

function loadUpcomingEvents() {
    fetch('index.php?action=calendar_api&method=get_upcoming')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('upcomingEvents');
            if (data.success && data.events.length > 0) {
                container.innerHTML = data.events.map(event => `
                    <div class="event-card card mb-2 p-2 priority-${event.priority}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="fw-bold">${event.title}</small>
                                <br>
                                <small class="text-muted">${event.event_date} ${event.start_time || ''}</small>
                            </div>
                            <span class="badge bg-${getPriorityColor(event.priority)}">${event.priority}</span>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<p class="text-muted small">No upcoming events</p>';
            }
        });
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);

    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>

</body>
</html>