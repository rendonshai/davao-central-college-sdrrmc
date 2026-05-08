<?php
/**
 * Security Helper Functions
 * Password policy, encryption, logging, and authorization
 */

/**
 * Validate password against policy
 */
function validatePasswordPolicy($password) {
    $errors = [];

    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.';
    }

    if (PASSWORD_REQUIRE_UPPERCASE && !preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    }

    if (PASSWORD_REQUIRE_LOWERCASE && !preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    }

    if (PASSWORD_REQUIRE_NUMBERS && !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number.';
    }

    if (PASSWORD_REQUIRE_SPECIAL && !preg_match('/[!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~]/', $password)) {
        $errors[] = 'Password must contain at least one special character (!@#$%^&*).';
    }

    return $errors;
}

/**
 * Get password policy description
 */
function getPasswordPolicyDescription() {
    $requirements = [];
    $requirements[] = 'At least ' . PASSWORD_MIN_LENGTH . ' characters';
    if (PASSWORD_REQUIRE_UPPERCASE) $requirements[] = 'At least 1 uppercase letter';
    if (PASSWORD_REQUIRE_LOWERCASE) $requirements[] = 'At least 1 lowercase letter';
    if (PASSWORD_REQUIRE_NUMBERS) $requirements[] = 'At least 1 number';
    if (PASSWORD_REQUIRE_SPECIAL) $requirements[] = 'At least 1 special character (!@#$%^&*)';

    return implode(', ', $requirements);
}

/**
 * Simple encryption using OpenSSL (user data encryption)
 */
function encryptData($data) {
    if (empty($data)) {
        return '';
    }

    $method = 'AES-256-CBC';
    $key = hash('sha256', ENCRYPTION_KEY, true);
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($method));

    $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $encrypted);
}

/**
 * Decrypt data encrypted with encryptData()
 */
function decryptData($data) {
    if (empty($data)) {
        return '';
    }

    try {
        $method = 'AES-256-CBC';
        $key = hash('sha256', ENCRYPTION_KEY, true);
        $raw = base64_decode($data);
        $iv = substr($raw, 0, openssl_cipher_iv_length($method));
        $encrypted = substr($raw, openssl_cipher_iv_length($method));

        return openssl_decrypt($encrypted, $method, $key, OPENSSL_RAW_DATA, $iv);
    } catch (Exception $e) {
        error_log('Decryption error: ' . $e->getMessage());
        return '';
    }
}

/**
 * Ensure login_attempts table exists
 */
function ensureLoginAttemptsTableExists() {
    global $conn;

    $conn->exec(
        "CREATE TABLE IF NOT EXISTS login_attempts (
            id INT PRIMARY KEY AUTO_INCREMENT,
            email VARCHAR(255) NOT NULL,
            ip_address VARCHAR(45),
            user_agent TEXT,
            success BOOLEAN DEFAULT FALSE,
            reason VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_created_at (created_at),
            INDEX idx_ip_address (ip_address)
        )"
    );
}

/**
 * Log login attempt
 */
function logLoginAttempt($email, $success, $reason = null) {
    global $conn;

    ensureLoginAttemptsTableExists();

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $stmt = $conn->prepare(
        "INSERT INTO login_attempts (email, ip_address, user_agent, success, reason) 
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([$email, $ip_address, $user_agent, $success ? 1 : 0, $reason]);
}

/**
 * Check if email has too many failed login attempts
 */
function isLockedOut($email, $max_attempts = MAX_LOGIN_ATTEMPTS, $timeout = LOGIN_ATTEMPT_TIMEOUT) {
    global $conn;

    ensureLoginAttemptsTableExists();

    $time_limit = date('Y-m-d H:i:s', time() - $timeout);

    $stmt = $conn->prepare(
        "SELECT COUNT(*) as count FROM login_attempts 
         WHERE email = ? AND success = 0 AND created_at > ? 
         ORDER BY created_at DESC LIMIT " . intval($max_attempts)
    );

    $stmt->execute([$email, $time_limit]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['count'] >= $max_attempts;
}

/**
 * Ensure audit_logs table exists
 */
function ensureAuditLogsTableExists() {
    global $conn;

    $conn->exec(
        "CREATE TABLE IF NOT EXISTS audit_logs (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT,
            action VARCHAR(255),
            description LONGTEXT,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_created_at (created_at)
        )"
    );
}

/**
 * Ensure activity_logs table exists
 */
function ensureActivityLogsTableExists() {
    global $conn;

    $conn->exec(
        "CREATE TABLE IF NOT EXISTS activity_logs (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT,
            activity VARCHAR(255),
            details LONGTEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_created_at (created_at)
        )"
    );
}

/**
 * Log admin/administrative activity
 */
function logAdminActivity($user_id, $action, $details = null) {
    global $conn;

    ensureActivityLogsTableExists();

    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_id, activity, details) VALUES (?, ?, ?)"
    );

    $stmt->execute([$user_id, $action, $details]);
}

/**
 * Log audit event
 */
function logAudit($user_id, $action, $description = null) {
    global $conn;

    ensureAuditLogsTableExists();

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $stmt = $conn->prepare(
        "INSERT INTO audit_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([$user_id, $action, $description, $ip_address]);
}

/**
 * Check if user has permission for action
 */
function hasPermission($user_id, $action, $resource = null) {
    global $conn;

    if (!$user_id) {
        return false;
    }

    // Get user role
    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return false;
    }

    $role = $user['role'];

    // Define role-based permissions
    $permissions = [
        ADMIN_ROLE => ['create_plan', 'send_plan', 'view_plans', 'manage_users', 'view_logs', 'manage_roles'],
        COORDINATOR_ROLE => ['review_plans', 'create_coordinator_plan', 'send_to_vp', 'prepare_meeting_letter'],
        COMMUNICATION_ROLE => ['create_meeting_minutes', 'upload_minutes_draft', 'view_minutes_history'],
        'all' => ['submit_report', 'view_reports', 'team_communication'],
    ];

    // Check if user's role has permission
    if (isset($permissions[$role]) && in_array($action, $permissions[$role])) {
        return true;
    }

    // Check if action is available to all roles
    if (in_array($action, $permissions['all'] ?? [])) {
        return true;
    }

    return false;
}

/**
 * Require permission or die
 */
function requirePermission($action, $resource = null) {
    $user = getUser();

    if (!$user || !hasPermission($user['id'], $action, $resource)) {
        logAudit($user['id'] ?? null, 'UNAUTHORIZED_ACCESS', "Attempted to access: $action");
        setFlash('error', 'You do not have permission to perform this action.');
        header('Location: index.php?action=home');
        exit();
    }
}

/**
 * Classify data for DLP
 */
function classifyData($table_name, $record_id, $classification, $user_id = null) {
    global $conn;

    $user = $user_id ?? (getUser()['id'] ?? null);

    $stmt = $conn->prepare(
        "INSERT INTO data_classifications (table_name, record_id, classification, classified_by) 
         VALUES (?, ?, ?, ?) 
         ON DUPLICATE KEY UPDATE classification = ?, classified_at = NOW()"
    );

    $stmt->execute([$table_name, $record_id, $classification, $user, $classification]);
}

/**
 * Get data classification
 */
function getDataClassification($table_name, $record_id) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT classification FROM data_classifications WHERE table_name = ? AND record_id = ?"
    );

    $stmt->execute([$table_name, $record_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['classification'] ?? 'internal';
}

/**
 * Check if data can be accessed based on classification and user role
 */
function canAccessData($table_name, $record_id) {
    $user = getUser();

    if (!$user) {
        return false;
    }

    $classification = getDataClassification($table_name, $record_id);
    $role = $user['role'];

    // Admin can access all classifications
    if ($role === ADMIN_ROLE) {
        return true;
    }

    // Public data accessible to all
    if ($classification === 'public') {
        return true;
    }

    // Internal and above for authenticated users
    if ($classification === 'internal') {
        return true;
    }

    // Confidential/Restricted - only for coordinators and admins
    if (in_array($classification, ['confidential', 'restricted']) && 
        ($role === COORDINATOR_ROLE || $role === ADMIN_ROLE)) {
        return true;
    }

    return false;
}

/**
 * Get security summary for admin dashboard
 */
function getSecuritySummary() {
    global $conn;

    $summary = [];

    // Failed login attempts (last 24 hours)
    $stmt = $conn->prepare(
        "SELECT COUNT(*) as count FROM login_attempts 
         WHERE success = 0 AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)"
    );
    $stmt->execute();
    $summary['failed_logins_24h'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Unique users with failed attempts
    $stmt = $conn->prepare(
        "SELECT COUNT(DISTINCT email) as count FROM login_attempts 
         WHERE success = 0 AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)"
    );
    $stmt->execute();
    $summary['users_with_failed_attempts'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Admin actions (last 24 hours)
    $stmt = $conn->prepare(
        "SELECT COUNT(*) as count FROM activity_logs 
         WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)"
    );
    $stmt->execute();
    $summary['admin_actions_24h'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Locked out accounts
    $stmt = $conn->prepare(
        "SELECT COUNT(DISTINCT email) as count FROM login_attempts 
         WHERE success = 0 
         AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)
         GROUP BY email HAVING COUNT(*) >= ?
    ");
    $stmt->execute([LOGIN_ATTEMPT_TIMEOUT, MAX_LOGIN_ATTEMPTS]);
    $locked_accounts = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $locked_accounts++;
    }
    $summary['locked_accounts'] = $locked_accounts;

    return $summary;
}
