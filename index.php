<?php
// Load Configuration FIRST
require_once 'config/app.php';

// Configure session settings BEFORE starting session
ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
ini_set('session.cookie_lifetime', 0); // Session cookie

session_start();

// SESSION TIMEOUT CHECK
if (isset($_SESSION['user']) && isset($_SESSION['last_activity'])) {
    $inactive_time = time() - $_SESSION['last_activity'];

    if ($inactive_time >= SESSION_TIMEOUT) {
        // Session expired - destroy session and redirect to login
        session_unset();
        session_destroy();
        session_start(); // Start new session for flash message

        setFlash('error', 'Your session has expired due to inactivity. Please login again.');
        header('Location: index.php?action=login');
        exit();
    }
}

// Update last activity timestamp - but NOT on API calls to allow timeout
if (isset($_SESSION['user']) && !in_array($_GET['action'] ?? '', ['check_session'])) {
    $_SESSION['last_activity'] = time();
}

// Load Helpers
require_once 'helpers/functions.php';

// Load Controllers
require_once 'controllers/AuthController.php';

$auth = new AuthController();
$action = $_GET['action'] ?? 'login';

// REGISTER
if ($action == 'register' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = normalizeName(sanitize($_POST['firstname'] ?? ''));
    $lastname = normalizeName(sanitize($_POST['lastname'] ?? ''));
    $school_name = normalizeName(sanitize($_POST['school_name'] ?? ''));
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = sanitize($_POST['role'] ?? '');

    if (empty($firstname) || empty($lastname) || empty($school_name) || empty($email) || empty($password) || empty($role)) {
        setFlash('error', 'Please fill in all required fields, including school name.');
        header('Location: index.php?action=register');
        exit();
    }

    if (!isValidEmail($email)) {
        setFlash('error', 'Please enter a valid email address.');
        header('Location: index.php?action=register');
        exit();
    }

    $registerData = [
        'firstname' => $firstname,
        'lastname' => $lastname,
        'school_name' => $school_name,
        'email' => $email,
        'password' => $password,
        'role' => $role,
    ];

    if ($auth->register($registerData)) {
        $user = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'school_name' => $school_name,
            'email' => $email,
            'role' => $role,
        ];

        if (startOtpVerification($email, 'register', $user)) {
            header('Location: index.php?action=verify_otp');
            exit();
        }

        header('Location: index.php?action=register');
        exit();
    }

    setFlash('error', 'Registration failed. The email may already be in use.');
    header('Location: index.php?action=register');
    exit();
}

// LOGIN
elseif ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        setFlash('error', 'Email and password are required.');
        header('Location: index.php?action=login');
        exit();
    }

    $user = $auth->login(['email' => $email, 'password' => $password]);
    if ($user) {
        if (startOtpVerification($email, 'login', $user)) {
            header('Location: index.php?action=verify_otp');
            exit();
        }

        header('Location: index.php?action=login');
        exit();
    }

    setFlash('error', 'Invalid email or password.');
    header('Location: index.php?action=login');
    exit();
}

// VERIFY OTP
elseif ($action == 'verify_otp') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (empty($_SESSION['otp_data'])) {
            setFlash('error', 'OTP session expired. Please login or register again.');
            header('Location: index.php?action=login');
            exit();
        }

        $otp = trim($_POST['otp'] ?? '');
        if (empty($otp)) {
            setFlash('error', 'Please enter the OTP code.');
            header('Location: index.php?action=verify_otp');
            exit();
        }

        if (time() > $_SESSION['otp_data']['expires_at']) {
            setFlash('error', 'This OTP has expired. Please resend the code.');
            header('Location: index.php?action=verify_otp');
            exit();
        }

        if (!password_verify($otp, $_SESSION['otp_data']['otp_hash'])) {
            setFlash('error', 'Invalid OTP. Please try again.');
            header('Location: index.php?action=verify_otp');
            exit();
        }

        $_SESSION['user'] = $_SESSION['otp_data']['user'];
        unset($_SESSION['otp_data']);
        session_regenerate_id(true);
        header('Location: index.php?action=home');
        exit();
    }

    include 'views/verify_otp.php';
}

// RESEND OTP
elseif ($action == 'resend_otp') {
    if (empty($_SESSION['otp_data']) || empty($_SESSION['otp_data']['email'])) {
        setFlash('error', 'No OTP request found. Please login or register again.');
        header('Location: index.php?action=login');
        exit();
    }

    startOtpVerification(
        $_SESSION['otp_data']['email'], 
        $_SESSION['otp_data']['action'], 
        $_SESSION['otp_data']['user']
    );

    header('Location: index.php?action=verify_otp');
    exit();
}

// GOOGLE LOGIN
elseif ($action == 'google_login') {
    $auth->googleLogin();
}

// GOOGLE CALLBACK
elseif ($action == 'google_callback') {
    $auth->googleCallback();
}

// GOOGLE ROLE SELECTION
elseif ($action == 'google_role') {
    include 'views/google_role.php';
}

// GOOGLE ROLE SUBMIT
elseif ($action == 'google_role_submit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $auth->saveGoogleRole($_POST['role']);
    if ($user) {
        if (startOtpVerification($user['email'], 'google', $user)) {
            header('Location: index.php?action=verify_otp');
            exit();
        }

        setFlash('error', 'Unable to send OTP email. Please try again.');
        header('Location: index.php?action=login');
        exit();
    }

    setFlash('error', 'Google signup failed. Please try again.');
    header('Location: index.php?action=login');
    exit();
}

// HOME
elseif ($action == 'home') {
    if (isset($_SESSION['user'])) {
        if ($_SESSION['user']['role'] === COORDINATOR_ROLE) {
            include 'views/coordinator_dashboard.php';
        } else {
            include 'views/home.php';
        }
    } else {
        header('Location: index.php?action=login');
    }
}

// LOGOUT
elseif ($action == 'logout') {
    session_destroy();
    header('Location: index.php?action=login');
}

// ADMIN ACTIONS
elseif ($action == 'security_monitoring') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === ADMIN_ROLE) {
        include 'views/security_monitoring.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'create_plan') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === ADMIN_ROLE) {
        include 'views/create_plan.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'send_plan') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === ADMIN_ROLE) {
        include 'views/send_plan.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'view_plans') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === ADMIN_ROLE) {
        include 'views/view_plans.php';
    } else {
        header('Location: index.php?action=home');
    }
}

// COORDINATOR DASHBOARD PAGES
elseif ($action == 'coordinator_committees') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/coordinator_committees.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'coordinator_drills') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/coordinator_drills.php';
    } else {
        header('Location: index.php?action=home');
    }
}

// COORDINATOR ACTIONS
elseif ($action == 'review_plans') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/review_plans.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'create_coordinator_plan') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/create_coordinator_plan.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'send_to_vp') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/send_to_vp.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'prepare_meeting_letter') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/prepare_meeting_letter.php';
    } else {
        header('Location: index.php?action=home');
    }
}

// TEAM ACTIONS
elseif ($action == 'submit_report') {
    if (isset($_SESSION['user'])) {
        include 'views/submit_report.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'view_reports') {
    if (isset($_SESSION['user'])) {
        include 'views/view_reports.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'team_communication') {
    if (isset($_SESSION['user'])) {
        include 'views/team_communication.php';
    } else {
        header('Location: index.php?action=home');
    }
}

// COMMUNICATION TEAM ACTIONS
elseif ($action == 'create_meeting_minutes') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COMMUNICATION_ROLE) {
        include 'views/create_meeting_minutes.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'upload_minutes_draft') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COMMUNICATION_ROLE) {
        include 'views/upload_minutes_draft.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'view_minutes_history') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COMMUNICATION_ROLE) {
        include 'views/view_minutes_history.php';
    } else {
        header('Location: index.php?action=home');
    }
}

// CALENDAR ACTIONS (SDRRMC Coordinator only)
elseif ($action == 'calendar') {
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] === COORDINATOR_ROLE) {
        include 'views/calendar.php';
    } else {
        header('Location: index.php?action=home');
    }
}
elseif ($action == 'calendar_api') {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== COORDINATOR_ROLE) {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit();
    }

    require_once 'helpers/calendar.php';

    $method = $_GET['method'] ?? '';
    $user_id = $_SESSION['user']['id'];

    header('Content-Type: application/json');

    switch ($method) {
        case 'get_events':
            $start_date = $_POST['start'] ?? null;
            $end_date = $_POST['end'] ?? null;
            $events = getCalendarEvents($user_id, $start_date, $end_date);
            echo json_encode(['success' => true, 'events' => $events]);
            break;

        case 'create_event':
            $event_data = json_decode(file_get_contents('php://input'), true);
            $result = createCalendarEvent($user_id, $event_data);
            echo json_encode($result);
            break;

        case 'update_event':
            $event_id = (int)($_GET['id'] ?? 0);
            $event_data = json_decode(file_get_contents('php://input'), true);
            $result = updateCalendarEvent($event_id, $user_id, $event_data);
            echo json_encode($result);
            break;

        case 'delete_event':
            $event_id = (int)($_GET['id'] ?? 0);
            $result = deleteCalendarEvent($event_id, $user_id);
            echo json_encode($result);
            break;

        case 'get_upcoming':
            $events = getUpcomingEvents($user_id, 5);
            echo json_encode(['success' => true, 'events' => $events]);
            break;

        default:
            echo json_encode(['error' => 'Invalid method']);
    }
    exit();
}

// SESSION CHECK API
elseif ($action == 'check_session') {
    header('Content-Type: application/json');

    // Don't update session activity for check requests
    if (!isset($_SESSION['user'])) {
        echo json_encode(['expired' => true]);
        exit();
    }

    if (!isset($_SESSION['last_activity'])) {
        echo json_encode(['expired' => true]);
        exit();
    }

    $inactive_time = time() - $_SESSION['last_activity'];
    $remaining_time = SESSION_TIMEOUT - $inactive_time;

    if ($remaining_time <= 0) {
        // Session expired
        session_unset();
        session_destroy();
        echo json_encode(['expired' => true]);
    } else {
        // Session still valid
        $warning = $remaining_time <= 15; // Warning when 15 seconds or less remaining
        echo json_encode([
            'expired' => false,
            'remaining_time' => $remaining_time,
            'warning' => $warning
        ]);
    }
    exit();
}

// REGISTER VIEW
elseif ($action == 'register') {
    include 'views/register.php';
}

// DEFAULT
else {
    include 'views/login.php';
}