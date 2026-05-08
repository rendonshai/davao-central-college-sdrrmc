<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../database/db.php';

class AuthController {
    private $user;

    public function __construct() {
        global $conn;
        $this->user = new User($conn);
    }

    public function register($data) {
        return $this->user->register(
            $data['firstname'],
            $data['lastname'],
            $data['school_name'],
            $data['email'],
            $data['password'],
            $data['role']
        );
    }

    public function login($data) {
        return $this->user->login(
            $data['email'],
            $data['password']
        );
    }

    // GOOGLE LOGIN
    public function googleLogin() {
        require_once __DIR__ . '/../config/google.php';
        
        $authUrl = getGoogleAuthUrl();
        
        if (!$authUrl) {
            setFlash('error', 'Google OAuth is not configured properly. Please configure credentials.');
            header('Location: index.php?action=login');
            exit();
        }
        
        header('Location: ' . $authUrl);
        exit();
    }

    // GOOGLE CALLBACK
    public function googleCallback() {
        require_once __DIR__ . '/../config/google.php';

        // Check for errors from Google
        if (!empty($_GET['error'])) {
            setFlash('error', 'Google authentication failed: ' . htmlspecialchars($_GET['error']));
            header('Location: index.php?action=login');
            exit();
        }

        if (empty($_GET['code'])) {
            setFlash('error', 'No authorization code received from Google');
            header('Location: index.php?action=login');
            exit();
        }

        // Exchange code for access token
        $tokenData = getGoogleAccessToken($_GET['code']);
        
        if (!empty($tokenData['error'])) {
            setFlash('error', 'Token error: ' . htmlspecialchars($tokenData['error']));
            header('Location: index.php?action=login');
            exit();
        }

        if (empty($tokenData['access_token'])) {
            setFlash('error', 'Failed to retrieve access token from Google');
            header('Location: index.php?action=login');
            exit();
        }

        // Get user info
        $googleData = getGoogleUserInfo($tokenData['access_token']);
        
        if (!empty($googleData['error'])) {
            setFlash('error', 'User info error: ' . htmlspecialchars($googleData['error']));
            header('Location: index.php?action=login');
            exit();
        }

        if (empty($googleData['email'])) {
            setFlash('error', 'Could not retrieve email from Google account');
            header('Location: index.php?action=login');
            exit();
        }

        // Check if user exists with role
        $user = $this->user->getByEmail($googleData['email']);

        if ($user && !empty($user['role'])) {
            // Store Google tokens for existing user
            storeGoogleTokens(
                $user['id'],
                $tokenData['access_token'],
                $tokenData['refresh_token'] ?? null,
                $tokenData['expires_in'] ?? null
            );

            if (startOtpVerification($user['email'], 'google', $user)) {
                header('Location: index.php?action=verify_otp');
                exit();
            }

            setFlash('error', 'Unable to send OTP email. Please try again.');
            header('Location: index.php?action=login');
            exit();
        }

        // Store user data temporarily for role selection
        $_SESSION['google_user_data'] = [
            'given_name' => $googleData['given_name'] ?? '',
            'family_name' => $googleData['family_name'] ?? '',
            'email' => $googleData['email'],
            'picture' => $googleData['picture'] ?? ''
        ];

        // Store tokens temporarily for role selection
        $_SESSION['google_tokens'] = $tokenData;

        header('Location: index.php?action=google_role');
        exit();
    }

    public function saveGoogleRole($role) {
        if (empty($_SESSION['google_user_data'])) {
            return false;
        }

        $data = $_SESSION['google_user_data'];
        $user = $this->user->findOrCreateGoogleUser(
            $data['given_name'],
            $data['family_name'],
            $data['email'],
            $role
        );

        // Store Google tokens if available in session
        if (!empty($_SESSION['google_tokens'])) {
            storeGoogleTokens(
                $user['id'],
                $_SESSION['google_tokens']['access_token'],
                $_SESSION['google_tokens']['refresh_token'] ?? null,
                $_SESSION['google_tokens']['expires_in'] ?? null
            );
            unset($_SESSION['google_tokens']);
        }

        unset($_SESSION['google_user_data']);
        return $user;
    }
}