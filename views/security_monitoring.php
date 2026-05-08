<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== ADMIN_ROLE) {
    header('Location: index.php?action=home');
    exit();
}

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../helpers/functions.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Security Monitoring</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px; }
        .card { margin-bottom: 20px; }
        .stat-card { text-align: center; padding: 20px; }
        .stat-number { font-size: 2.5rem; font-weight: bold; color: #007bff; }
        .stat-label { color: #6c757d; margin-top: 10px; }
        table { font-size: 0.9rem; }
        .alert-locked { background-color: #fff3cd; }
    </style>
</head>
<body>

<div class="container-fluid">
    <h1 class="mb-4">🔒 Security Monitoring Dashboard</h1>

    <!-- Security Summary -->
    <div class="row mb-4">
        <?php
        $summary = getSecuritySummary();
        ?>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="stat-number" style="color: #dc3545;"><?php echo $summary['failed_logins_24h']; ?></div>
                <div class="stat-label">Failed Logins (24h)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="stat-number" style="color: #fd7e14;"><?php echo $summary['users_with_failed_attempts']; ?></div>
                <div class="stat-label">Users with Failed Attempts</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="stat-number" style="color: #ffc107;"><?php echo $summary['locked_accounts']; ?></div>
                <div class="stat-label">Locked Accounts</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="stat-number" style="color: #17a2b8;"><?php echo $summary['admin_actions_24h']; ?></div>
                <div class="stat-label">Admin Actions (24h)</div>
            </div>
        </div>
    </div>

    <!-- Login Attempts -->
    <div class="card">
        <div class="card-header">
            <h5>Recent Login Attempts (Last 48 Hours)</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>IP Address</th>
                        <th>Status</th>
                        <th>Reason</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->prepare(
                        "SELECT email, ip_address, success, reason, created_at FROM login_attempts 
                         WHERE created_at > DATE_SUB(NOW(), INTERVAL 48 HOUR) 
                         ORDER BY created_at DESC LIMIT 50"
                    );
                    $stmt->execute();
                    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr class="<?php echo $log['success'] ? '' : 'table-danger'; ?>">
                            <td><?php echo htmlspecialchars($log['email']); ?></td>
                            <td><?php echo htmlspecialchars($log['ip_address']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $log['success'] ? 'success' : 'danger'; ?>">
                                    <?php echo $log['success'] ? 'Success' : 'Failed'; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($log['reason'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($log['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Admin Activity Log -->
    <div class="card">
        <div class="card-header">
            <h5>Admin Activity Log (Last 48 Hours)</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Activity</th>
                        <th>Details</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->prepare(
                        "SELECT al.id, al.user_id, u.email, al.activity, al.details, al.created_at 
                         FROM activity_logs al 
                         LEFT JOIN users u ON al.user_id = u.id 
                         WHERE al.created_at > DATE_SUB(NOW(), INTERVAL 48 HOUR) 
                         ORDER BY al.created_at DESC LIMIT 50"
                    );
                    $stmt->execute();
                    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($log['email'] ?? 'System'); ?></td>
                            <td><strong><?php echo htmlspecialchars($log['activity']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($log['details'] ?? 'N/A', 0, 70)); ?></td>
                            <td><?php echo htmlspecialchars($log['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Audit Log -->
    <div class="card">
        <div class="card-header">
            <h5>Audit Log (Last 48 Hours)</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->prepare(
                        "SELECT al.id, al.user_id, u.email, al.action, al.description, al.ip_address, al.created_at 
                         FROM audit_logs al 
                         LEFT JOIN users u ON al.user_id = u.id 
                         WHERE al.created_at > DATE_SUB(NOW(), INTERVAL 48 HOUR) 
                         ORDER BY al.created_at DESC LIMIT 100"
                    );
                    $stmt->execute();
                    while ($log = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($log['email'] ?? 'System'); ?></td>
                            <td><?php echo htmlspecialchars($log['action']); ?></td>
                            <td><?php echo htmlspecialchars(substr($log['description'] ?? 'N/A', 0, 50)); ?></td>
                            <td><?php echo htmlspecialchars($log['ip_address']); ?></td>
                            <td><?php echo htmlspecialchars($log['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="index.php?action=home" class="btn btn-secondary mt-3">← Back to Home</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
