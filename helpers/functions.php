<?php
/**
 * Helper Functions
 */

// Load security helpers
require_once __DIR__ . '/security.php';

/**
 * Redirect to a page
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Normalize names and school names by trimming and title-casing
 */
function normalizeName($value) {
    $value = trim($value);
    $value = preg_replace('/\s+/', ' ', $value);
    return mb_convert_case($value, MB_CASE_TITLE, 'UTF-8');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user']);
}

/**
 * Get logged-in user
 */
function getUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Check user role
 */
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    return $_SESSION['user']['role'] === $role;
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Set flash message
 */
function setFlash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

/**
 * Get and clear flash message
 */
function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Generate a numeric OTP code
 */
function generateOTP($length = 6) {
    $max = intval(str_repeat('9', $length));
    return str_pad(random_int(0, $max), $length, '0', STR_PAD_LEFT);
}

/**
 * Check if email transport is configured
 */
function isMailConfigured() {
    return !empty(MAIL_HOST) && !empty(MAIL_PORT) && !empty(MAIL_USER) && !empty(MAIL_PASS) && !empty(MAIL_FROM);
}

/**
 * Send an email using PHPMailer and Gmail SMTP
 */
function sendMail($to, $subject, $body) {
    if (!isMailConfigured()) {
        error_log('Mail configuration missing.');
        return false;
    }

    require_once __DIR__ . '/../PHPMailer-master/src/Exception.php';
    require_once __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
    require_once __DIR__ . '/../PHPMailer-master/src/SMTP.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USER;
        $mail->Password = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = MAIL_PORT;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom(MAIL_FROM, APP_NAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (PHPMailer\PHPMailer\Exception $e) {
        error_log('Mail error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Send OTP email to user
 */
function sendOtpEmail($email, $otp) {
    $subject = APP_NAME . ' OTP Verification';
    $body = '<p>Hello,</p>' .
            '<p>Your one-time verification code is:</p>' .
            '<h2>' . htmlspecialchars($otp) . '</h2>' .
            '<p>This code expires in 5 minutes.</p>' .
            '<p>If you did not request this code, please ignore this email.</p>' .
            '<p>Thank you,<br>' . APP_NAME . '</p>';

    return sendMail($email, $subject, $body);
}

/**
 * Start OTP verification workflow
 */
function startOtpVerification($email, $action, $user) {
    if (empty($email) || empty($action) || empty($user)) {
        return false;
    }

    $otp = generateOTP(6);
    $success = sendOtpEmail($email, $otp);

    if (!$success) {
        setFlash('error', 'Unable to send OTP email. Please check your Gmail configuration and try again.');
        return false;
    }

    $_SESSION['otp_data'] = [
        'email' => $email,
        'action' => $action,
        'user' => $user,
        'otp_hash' => password_hash($otp, PASSWORD_DEFAULT),
        'expires_at' => time() + 300,
    ];

    setFlash('success', 'A 6-digit verification code has been sent to ' . htmlspecialchars($email) . '.');
    return true;
}

/**
 * Dump and die (for debugging)
 */
function dd($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}
