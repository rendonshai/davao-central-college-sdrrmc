<?php
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../helpers/security.php';

class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function register($firstname, $lastname, $school_name, $email, $password, $role) {
        // Validate password policy
        $policy_errors = validatePasswordPolicy($password);
        if (!empty($policy_errors)) {
            setFlash('error', 'Password does not meet policy: ' . implode('; ', $policy_errors));
            return false;
        }

        // Check if email already exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            setFlash('error', 'Email already registered. Please login or use a different email.');
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO users (firstname, lastname, school_name, email, password, role) VALUES (?, ?, ?, ?, ?, ?)"
        );

        try {
            $result = $stmt->execute([$firstname, $lastname, $school_name, $email, $hash, $role]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Unknown column') !== false || strpos($e->getMessage(), 'column "school_name"') !== false) {
                $this->ensureSchoolNameColumn();
                $result = $stmt->execute([$firstname, $lastname, $school_name, $email, $hash, $role]);
            } else {
                throw $e;
            }
        }

        if ($result) {
            logAudit(null, 'USER_REGISTERED', "New user registered: $email with role: $role");
        }

        return $result;
    }

    public function login($email, $password) {
        // Check if email is locked out
        if (isLockedOut($email)) {
            logLoginAttempt($email, false, 'Account locked due to too many failed attempts');
            setFlash('error', 'Too many failed login attempts. Account locked for 15 minutes.');
            return false;
        }

        if (empty($email) || empty($password)) {
            logLoginAttempt($email, false, 'Empty credentials');
            return false;
        }

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Log successful login
            logLoginAttempt($email, true);
            logAudit($user['id'], 'LOGIN_SUCCESS', "User logged in from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            return $user;
        }

        // Log failed login attempt
        logLoginAttempt($email, false, 'Invalid credentials');
        logAudit(null, 'LOGIN_FAILED', "Failed login attempt for: $email");

        return false;
    }

    public function getByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function ensureSchoolNameColumn() {
        $this->conn->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS school_name VARCHAR(255) NOT NULL DEFAULT '' AFTER lastname");
    }

    // GOOGLE USER
    public function findOrCreateGoogleUser($firstname, $lastname, $email, $role = null) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($role && empty($user['role'])) {
                $update = $this->conn->prepare("UPDATE users SET role = ? WHERE email = ?");
                $update->execute([$role, $email]);
                $user['role'] = $role;
                logAudit($user['id'], 'ROLE_ASSIGNED', "Role assigned: $role");
            }
            logLoginAttempt($email, true);
            logAudit($user['id'], 'GOOGLE_LOGIN_SUCCESS', "User logged in via Google from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            return $user;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO users (firstname, lastname, school_name, email, password, role) VALUES (?, ?, ?, ?, '', ?)"
        );

        try {
            $stmt->execute([$firstname, $lastname, '', $email, $role]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Unknown column') !== false || strpos($e->getMessage(), 'column "school_name"') !== false) {
                $this->ensureSchoolNameColumn();
                $stmt->execute([$firstname, $lastname, '', $email, $role]);
            } else {
                throw $e;
            }
        }

        // Get the newly created user
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $newUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($newUser) {
            logLoginAttempt($email, true);
            logAudit($newUser['id'], 'GOOGLE_USER_CREATED', "New Google user created: $email with role: $role");
        }

        return $newUser ?: [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'role' => $role
        ];
    }
}
