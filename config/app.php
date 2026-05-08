<?php
/**
 * Application Configuration
 */

define('APP_NAME', 'EduResQ');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', true);
define('APP_URL', 'http://localhost/eduresq');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eduresq');

// Session Configuration
define('SESSION_TIMEOUT', 60); // 1 minute
define('SESSION_NAME', 'eduresq_session');

// Email Configuration
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'rendonshaira230@gmail.com');
define('MAIL_PASS', 'orqutlxfilsszaws');
define('MAIL_FROM', 'noreply@eduresq.com');

// Role Constants
define('ADMIN_ROLE', 'Office of the Students Affairs and Services Head');
define('COORDINATOR_ROLE', 'School Disaster Risk Reduction Management Coordinator');
define('FIRST_AID_ROLE', 'First Aid Team');
define('SECURITY_ROLE', 'Security Team');
define('RESCUE_ROLE', 'Search and Rescue Team');
define('DOCUMENTATION_ROLE', 'Documentation Team');
define('COMMUNICATION_ROLE', 'Communication Team');

// Password Policy
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_UPPERCASE', true);
define('PASSWORD_REQUIRE_LOWERCASE', true);
define('PASSWORD_REQUIRE_NUMBERS', true);
define('PASSWORD_REQUIRE_SPECIAL', true);

// Security Settings
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 900); // 15 minutes in seconds
define('OTP_EXPIRY', 300); // 5 minutes in seconds
define('ENCRYPTION_KEY', 'eduresq_secure_key_2024'); // Change this to a random string
define('SESSION_REGENERATE_AFTER_LOGIN', true);

$ROLES = [
    'Office of the Students Affairs and Services Head',
    'School Disaster Risk Reduction Management Coordinator',
    'First Aid Team',
    'Security Team',
    'Search and Rescue Team',
    'Documentation Team',
    'Communication Team'
];
