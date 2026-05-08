<!DOCTYPE html>
<html>
<head>
<title>EduResQ Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    body {
        background: #f8f9fa;
    }
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .task-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 14px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .task-card h5 {
        margin-bottom: 15px;
    }
    .task-card p {
        color: #555;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .welcome-card {
            padding: 15px;
            margin-bottom: 20px;
        }
        .welcome-card h1 {
            font-size: 1.5rem;
        }
        .stat-card {
            padding: 10px;
            margin-bottom: 15px;
        }
        .stat-number {
            font-size: 24px;
        }
        .task-card {
            padding: 15px;
        }
        .d-flex.gap-2 {
            flex-direction: column;
        }
        .d-flex.gap-2 .btn {
            margin-bottom: 5px;
            width: 100%;
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            width: 100%;
        }
        .btn-group .btn {
            margin-bottom: 5px;
            border-radius: 5px !important;
        }
    }

    @media (max-width: 576px) {
        .container-fluid {
            padding: 10px;
        }
        .stat-number {
            font-size: 20px;
        }
        .welcome-card .d-flex {
            flex-direction: column;
            text-align: center;
        }
        .welcome-card .d-flex > div:first-child {
            margin-bottom: 15px;
        }
    }
</style>
</head>

<body>

<!-- Top Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color: #1fa76f; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php?action=home">
      <span style="font-size: 1.5rem; letter-spacing: 1px;">EduResQ</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active fw-semibold" aria-current="page" href="index.php?action=home">Dashboard</a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        <div class="text-white me-4 d-flex flex-column text-end" style="line-height: 1.2;">
            <span class="fw-bold"><?php echo htmlspecialchars($_SESSION['user']['firstname'] . ' ' . ($_SESSION['user']['lastname'] ?? '')); ?></span>
            <small style="opacity: 0.8; font-size: 0.8rem;"><?php echo htmlspecialchars($_SESSION['user']['role'] ?? 'Not Assigned'); ?></small>
        </div>
        <a href="index.php?action=logout" class="btn btn-light btn-sm fw-bold px-3 py-2" style="color: #1fa76f; border-radius: 8px;">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container-fluid px-4 pb-4">
    <!-- Welcome Section -->
    <div class="welcome-card" style="background: linear-gradient(135deg, #2CD18F 0%, #1fa76f 100%);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-bold mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['user']['firstname']); ?> 👋</h1>
                <p class="mb-0 opacity-75" style="font-size: 1.1rem;">Here's what's happening today.</p>
            </div>
        </div>
    </div>

    <?php $role = $_SESSION['user']['role'] ?? ''; ?>

    <?php if ($role === ADMIN_ROLE): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="task-card">
                    <h5>Office of the Students Affairs and Services Head</h5>
                    <p>Create a 1-year emergency preparedness plan and send it to the School Disaster Risk Reduction Management Coordinator for review and coordination.</p>
                    <div class="d-flex gap-2 flex-wrap mt-3">
                        <a href="index.php?action=create_plan" class="btn btn-primary">Create 1-Year Plan</a>
                        <a href="index.php?action=send_plan" class="btn btn-success">Send Plan to Coordinator</a>
                        <a href="index.php?action=view_plans" class="btn btn-outline-secondary">View Sent Plans</a>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif ($role === COORDINATOR_ROLE): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="task-card">
                    <h5>School Disaster Risk Reduction Management Coordinator</h5>
                    <p>Review yearly plans received from the head office, create your coordinator plan, pass it to the Vice President, and prepare meeting or approval letters after review.</p>
                    <div class="d-flex gap-2 flex-wrap mt-3">
                        <a href="index.php?action=review_plans" class="btn btn-primary">Review Incoming Plans</a>
                        <a href="index.php?action=create_coordinator_plan" class="btn btn-success">Create Coordinator Plan</a>
                        <a href="index.php?action=calendar" class="btn btn-info"><i class="fas fa-calendar-alt me-1"></i>Calendar</a>
                        <a href="index.php?action=send_to_vp" class="btn btn-warning">Send to Vice President</a>
                        <a href="index.php?action=prepare_meeting_letter" class="btn btn-secondary">Prepare Meeting Letter</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php if ($role === COMMUNICATION_ROLE): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="task-card">
                        <h5>Communication Team</h5>
                        <p>Create draft minutes for meetings and upload them to the SDRRM Coordinator for review and approval. Ensure accurate documentation of all discussions, decisions, and action items.</p>
                        <div class="d-flex gap-2 flex-wrap mt-3">
                            <a href="index.php?action=create_meeting_minutes" class="btn btn-primary">Create Meeting Minutes</a>
                            <a href="index.php?action=upload_minutes_draft" class="btn btn-success">Upload Draft to Coordinator</a>
                            <a href="index.php?action=view_minutes_history" class="btn btn-outline-secondary">Minutes History</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="task-card">
                        <h5><?php echo htmlspecialchars($role ?: 'Team Member'); ?></h5>
                        <p>Your team focus is to submit information and reports when needed. Use this page to keep leadership updated and coordinate with your team.</p>
                        <div class="d-flex gap-2 flex-wrap mt-3">
                            <a href="index.php?action=submit_report" class="btn btn-primary">Submit Report</a>
                            <a href="index.php?action=view_reports" class="btn btn-success">View Team Reports</a>
                            <a href="index.php?action=team_communication" class="btn btn-outline-secondary">Team Communication</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Quick Stats -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Active Incidents</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Team Members</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Resources</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Completed Tasks</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-12">
            <h4 class="mb-3">Quick Actions</h4>
            <?php if ($role === ADMIN_ROLE): ?>
                <div class="btn-group" role="group">
                    <a href="index.php?action=create_plan" class="btn btn-primary">Create Yearly Plan</a>
                    <a href="index.php?action=send_plan" class="btn btn-success">Send to Coordinator</a>
                    <a href="index.php?action=view_plans" class="btn btn-info">View Submitted Plans</a>
                </div>
            <?php elseif ($role === COORDINATOR_ROLE): ?>
                <div class="btn-group" role="group">
                    <a href="index.php?action=review_plans" class="btn btn-primary">Review Plans</a>
                    <a href="index.php?action=create_coordinator_plan" class="btn btn-success">Create Coordinator Plan</a>
                    <a href="index.php?action=send_to_vp" class="btn btn-warning">Send to VP</a>
                </div>
            <?php else: ?>
                <?php if ($role === COMMUNICATION_ROLE): ?>
                    <div class="btn-group" role="group">
                        <a href="index.php?action=create_meeting_minutes" class="btn btn-primary">Create Minutes</a>
                        <a href="index.php?action=upload_minutes_draft" class="btn btn-success">Upload Draft</a>
                        <a href="index.php?action=view_minutes_history" class="btn btn-info">Minutes History</a>
                    </div>
                <?php else: ?>
                    <div class="btn-group" role="group">
                        <a href="index.php?action=submit_report" class="btn btn-primary">Submit Report</a>
                        <a href="index.php?action=view_reports" class="btn btn-success">View Reports</a>
                        <a href="index.php?action=team_communication" class="btn btn-info">Team Updates</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>

<!-- Session Timeout Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Session timeout is <?php echo SESSION_TIMEOUT; ?> seconds
    const sessionTimeout = <?php echo SESSION_TIMEOUT; ?> * 1000; // Convert to milliseconds
    const warningTime = 15000; // Show warning 15 seconds before expiry
    const checkInterval = 5000; // Check every 5 seconds

    let warningShown = false;
    let countdownInterval;

    // Function to show session expiry warning
    function showExpiryWarning(remainingMinutes) {
        if (warningShown) return;

        warningShown = true;

        // Create warning modal
        const modalHtml = `
            <div class="modal fade" id="sessionWarningModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title text-dark">
                                <i class="fas fa-exclamation-triangle me-2"></i>Session Expiring Soon
                            </h5>
                        </div>
                        <div class="modal-body">
                            <p>Your session will expire in <span id="countdown" class="fw-bold text-danger">${remainingSeconds}</span> second(s) due to inactivity.</p>
                            <p>Click "Stay Logged In" to extend your session, or you will be automatically logged out.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="logout()">Logout Now</button>
                            <button type="button" class="btn btn-primary" onclick="extendSession()">Stay Logged In</button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById('sessionWarningModal'));
        modal.show();

        // Start countdown
        let countdown = remainingSeconds;
        countdownInterval = setInterval(() => {
            countdown--;
            document.getElementById('countdown').textContent = countdown;

            if (countdown <= 0) {
                clearInterval(countdownInterval);
                logout();
            }
        }, 1000);
    }

    // Function to extend session
    window.extendSession = function() {
        fetch(window.location.href, {
            method: 'HEAD', // Just ping the server to update session
            headers: {
                'Cache-Control': 'no-cache'
            }
        }).then(() => {
            clearInterval(countdownInterval);
            warningShown = false;
            const modal = bootstrap.Modal.getInstance(document.getElementById('sessionWarningModal'));
            if (modal) {
                modal.hide();
                document.getElementById('sessionWarningModal').remove();
            }
            showToast('Session extended successfully!', 'success');
        }).catch(() => {
            logout();
        });
    };

    // Function to logout
    window.logout = function() {
        window.location.href = 'index.php?action=logout';
    };

    // Function to show toast notifications
    function showToast(message, type = 'info') {
        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type} border-0 position-fixed"
                 style="top: 20px; right: 20px; z-index: 9999;" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = document.querySelector('.toast:last-child');
        const toast = new bootstrap.Toast(toastElement);
        toast.show();

        setTimeout(() => {
            toastElement.remove();
        }, 5000);
    }

    // Check session status periodically
    setInterval(() => {
        fetch('index.php?action=check_session', {
            method: 'GET',
            headers: {
                'Cache-Control': 'no-cache'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.expired) {
                showToast('Your session has expired. Redirecting to login...', 'danger');
                setTimeout(() => {
                    window.location.href = 'index.php?action=login';
                }, 2000);
            } else if (data.warning && !warningShown) {
                const remainingSeconds = Math.ceil(data.remaining_time);
                showExpiryWarning(remainingSeconds);
            }
        })
        .catch(error => {
            console.log('Session check failed:', error);
        });
    }, checkInterval);
});
</script>
</body>
</html>