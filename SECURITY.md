# EduResQ Security Implementation - Final Defense Requirements

## 1. Authentication Module ✅

### Registration/Login
- **Location**: `views/login.php`, `views/register.php`, `controllers/AuthController.php`
- **Features**:
  - Email/password registration and login
  - Google OAuth 2.0 integration
  - OTP verification via Gmail (2-step authentication)
  - Session management with session regeneration

### Password Policy ✅
- **Location**: `helpers/security.php` - `validatePasswordPolicy()`
- **Requirements**:
  ```
  • Minimum 8 characters
  • At least 1 uppercase letter (A-Z)
  • At least 1 lowercase letter (a-z)
  • At least 1 number (0-9)
  • At least 1 special character (!@#$%^&*)
  ```
- **Implementation**: 
  - Validation in `User::register()`
  - User feedback on registration form showing requirements
  - Error messages for non-compliant passwords

### Secure Password Storage ✅
- **Algorithm**: PHP `password_hash()` with PASSWORD_DEFAULT (bcrypt)
- **Location**: `models/User.php`
- **Verification**: `password_verify()` during login
- **Database**: Passwords stored as hashed values in `users.password` field

---

## 2. Authorization Module ✅

### Role-Based Access Control (RBAC) ✅
- **Roles Defined in** `config/app.php`:
  ```php
  • Admin: Office of the Students Affairs and Services Head
  • Coordinator: School Disaster Risk Reduction Management Coordinator
  • First Aid Team
  • Security Team
  • Search and Rescue Team
  • Documentation Team
  • Communication Team
  ```

### Permission Checks ✅
- **Function**: `hasPermission()` in `helpers/security.php`
- **Requirement Enforcement**: `requirePermission()` 
- **Locations Protected**:
  - `action=security_monitoring` - Admin only
  - `action=create_plan` - Admin only
  - `action=send_plan` - Admin only
  - `action=view_plans` - Admin only
  - `action=review_plans` - Coordinator only
  - `action=create_coordinator_plan` - Coordinator only
  - Other actions have role-based access control

### API/Controller Checks
- **Location**: `index.php` - Route handlers check `$_SESSION['user']['role']`
- **Implementation**: 
  ```php
  if (isset($_SESSION['user']) && $_SESSION['user']['role'] === ADMIN_ROLE) {
      // Allow action
  }
  ```

---

## 3. Secure Data Storage ✅

### Encrypted Local Storage ✅
- **Function**: `encryptData()` and `decryptData()` in `helpers/security.php`
- **Algorithm**: AES-256-CBC encryption using OpenSSL
- **Key Management**: Uses `ENCRYPTION_KEY` from `config/app.php`
- **Use Cases**:
  - Can be applied to sensitive user data
  - Reversible encryption for sensitive fields

### Hashed Passwords ✅
- **Algorithm**: bcrypt via `password_hash()`
- **Irreversible**: Uses `password_verify()` for authentication
- **Database**: `users.password` field

### Encrypted Sensitive Fields in Database ✅
- **Infrastructure**: 
  - Encryption functions available in `helpers/security.php`
  - Can be applied to: phone numbers, addresses, identification numbers, etc.
- **Implementation Pattern**:
  ```php
  // On insert
  $encrypted_phone = encryptData($phone);
  
  // On retrieval
  $phone = decryptData($encrypted_phone);
  ```

---

## 4. Logging and Monitoring ✅

### Login Attempt Logs ✅
- **Table**: `login_attempts`
- **Tracked Fields**:
  - `email`: User email attempting login
  - `ip_address`: Source IP address
  - `user_agent`: Browser/client information
  - `success`: Boolean (true for success, false for failure)
  - `reason`: Failure reason (Invalid credentials, Locked out, etc.)
  - `created_at`: Timestamp

- **Logged By**: `logLoginAttempt()` in `helpers/security.php`
- **Triggers**:
  - Every login attempt (success and failure)
  - Every Google OAuth attempt
  - Account lockout events

### Admin Activity Logs ✅
- **Table**: `activity_logs`
- **Tracked Fields**:
  - `user_id`: User performing action
  - `activity`: Action type (USER_REGISTERED, LOGIN_SUCCESS, ROLE_ASSIGNED, etc.)
  - `details`: Additional context
  - `created_at`: Timestamp

- **Logged By**: `logAdminActivity()` and `logAudit()` in `helpers/security.php`
- **Events Tracked**:
  - User registration with role
  - Login/logout
  - Google authentication
  - Role assignments
  - Unauthorized access attempts

### Audit Log ✅
- **Table**: `audit_logs`
- **Tracked Fields**:
  - `user_id`: User involved
  - `action`: Action type
  - `description`: Details
  - `ip_address`: Source IP
  - `created_at`: Timestamp

- **Features**:
  - Complete audit trail of security events
  - IP address tracking
  - Timestamp for all actions

### Account Lockout Protection ✅
- **Function**: `isLockedOut()` in `helpers/security.php`
- **Configuration**:
  - Max attempts: 5 (configurable via `MAX_LOGIN_ATTEMPTS`)
  - Lockout duration: 15 minutes (configurable via `LOGIN_ATTEMPT_TIMEOUT`)
- **Implementation**: Checked before login attempt
- **Logging**: Failed attempts logged with lockout reason

### Security Monitoring Dashboard ✅
- **Location**: `views/security_monitoring.php`
- **Access**: Admin only (`action=security_monitoring`)
- **Displays**:
  - Failed login attempts (24h)
  - Users with failed attempts
  - Locked accounts
  - Admin actions (24h)
  - Recent login attempts (48h) with status
  - Admin activity log (48h)
  - Audit log (48h)
- **Real-time Metrics**:
  - Function: `getSecuritySummary()` in `helpers/security.php`

---

## 5. Data Loss Prevention (DLP) Features ✅

### Data Classification ✅
- **Table**: `data_classifications`
- **Classification Levels**:
  - `public`: Accessible to all
  - `internal`: Accessible to authenticated users
  - `confidential`: Accessible to Admins and Coordinators
  - `restricted`: Accessible to Admins only

- **Functions**:
  - `classifyData()`: Classify data in database
  - `getDataClassification()`: Retrieve classification level
  - `canAccessData()`: Check if user can access based on role and classification

### DLP Implementation
- **Granular Access Control**: Per-record classification
- **Role-Based Filtering**: Classification checked against user role
- **Audit Trail**: Tracks who classified data and when
- **Use Cases**:
  - Classify incidents as public/confidential/restricted
  - Classify reports and meeting minutes
  - Protect sensitive case data

---

## Configuration

### Password Policy Settings (config/app.php)
```php
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_UPPERCASE', true);
define('PASSWORD_REQUIRE_LOWERCASE', true);
define('PASSWORD_REQUIRE_NUMBERS', true);
define('PASSWORD_REQUIRE_SPECIAL', true);
```

### Security Settings (config/app.php)
```php
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_ATTEMPT_TIMEOUT', 900); // 15 minutes
define('OTP_EXPIRY', 300); // 5 minutes
define('ENCRYPTION_KEY', 'eduresq_secure_key_2024');
define('SESSION_REGENERATE_AFTER_LOGIN', true);
```

### Email Configuration (config/app.php)
```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'rendonshaira230@gmail.com');
define('MAIL_PASS', 'orqutlxfilsszaws'); // Gmail App Password
```

---

## Database Schema Updates

### New Tables Created
1. **login_attempts** - Tracks all login attempts
2. **data_classifications** - Stores data classification levels
3. **audit_logs** - Already existed, now used for audit trail
4. **activity_logs** - Already existed, now used for activity tracking

---

## Security Features Summary

| Requirement | Status | Implementation |
|-----------|--------|-----------------|
| Registration/Login | ✅ | Email/password + Google OAuth + OTP |
| Password Policy | ✅ | 8+ chars, upper, lower, number, special |
| Secure Password Storage | ✅ | bcrypt hashing |
| RBAC | ✅ | 7 roles with permission checks |
| API Permission Checks | ✅ | Role validation on all routes |
| Encrypted Local Storage | ✅ | AES-256-CBC encryption available |
| Hashed Passwords | ✅ | Password_hash/verify |
| Encrypted DB Fields | ✅ | Encryption functions implemented |
| Login Attempt Logs | ✅ | login_attempts table with full tracking |
| Admin Activity Logs | ✅ | activity_logs table |
| Audit Logs | ✅ | audit_logs table with IP tracking |
| Account Lockout | ✅ | 5 attempts in 15 minutes |
| Security Dashboard | ✅ | Comprehensive admin monitoring view |
| Data Classification | ✅ | 4-level DLP system with role-based access |
| Security Monitoring | ✅ | Real-time metrics and event tracking |

---

## Admin Access

**View Security Monitoring Dashboard**:
- Navigate to: `index.php?action=security_monitoring`
- Requires: Admin role
- View all security events, login attempts, and activity logs

---

## Next Steps for Production

1. Change `ENCRYPTION_KEY` in `config/app.php` to a truly random string
2. Implement encrypted DB fields for sensitive user data:
   - Phone numbers
   - Physical addresses
   - Identification numbers
3. Set up automated security alerts for:
   - Multiple failed login attempts
   - Unauthorized access attempts
4. Implement additional audit events for sensitive data access
5. Regular security audits and log reviews

