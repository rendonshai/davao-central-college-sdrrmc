# EduResQ Project Structure - Complete Reference

## Directory Tree

```
eduresq/
│
├── 📄 index.php                          ← Main router/dispatcher
├── 📄 README.md                          ← Project documentation
├── 📄 .gitignore                         ← Git ignore rules
│
├── 📁 config/
│   ├── app.php                           ← Application constants & config
│   └── google.php                        ← Google OAuth configuration
│
├── 📁 controllers/
│   └── AuthController.php                ← Authentication logic
│       ├── register($data)
│       ├── login($data)
│       ├── googleLogin()
│       ├── googleCallback()
│       └── saveGoogleRole($role)
│
├── 📁 models/
│   └── User.php                          ← User data operations
│       ├── register()
│       ├── login()
│       ├── getByEmail()
│       └── findOrCreateGoogleUser()
│
├── 📁 views/
│   ├── login.php                         ← Login form
│   ├── register.php                      ← Registration form
│   ├── google_role.php                   ← Google role selection
│   ├── home.php                          ← Dashboard
│   ├── error.php                         ← Error page
│   │
│   └── layouts/
│       ├── header.php                    ← Common HTML header
│       └── footer.php                    ← Common HTML footer
│
├── 📁 database/
│   ├── db.php                            ← Database connection (PDO)
│   └── schema.sql                        ← Database schema & tables
│
├── 📁 helpers/
│   └── functions.php                     ← Utility functions
│       ├── redirect()
│       ├── sanitize()
│       ├── isLoggedIn()
│       ├── getUser()
│       ├── hasRole()
│       ├── isValidEmail()
│       ├── hashPassword()
│       ├── setFlash()
│       ├── getFlash()
│       └── dd() [for debugging]
│
├── 📁 assets/
│   ├── css/
│   │   └── style.css                     ← Main stylesheet
│   ├── js/
│   │   └── main.js                       ← Main JavaScript
│   └── img/
│       └── logo.png                      ← Application logo
│
├── 📁 modules/                           ← Future feature modules
│   ├── README.md                         ← Module development guide
│   └── IncidentReporting/                ← Sample module (template)
│       ├── routes.php                    ← Module routes
│       ├── controllers/
│       │   └── IncidentController.php    ← Incident logic
│       ├── models/
│       │   └── Incident.php              ← Incident data
│       └── views/
│           ├── list.php                  ← List incidents
│           ├── create.php                ← Create form
│           ├── edit.php                  ← Edit form
│           └── view.php                  ← View detail
│
├── 📁 bootstrap-5.3.8-dist/              ← Bootstrap framework
└── 📁 PHPMailer-master/                  ← Email library
```

## MVC Architecture Breakdown

### Models (Data Layer)
- **Location**: `models/`
- **Responsibility**: Database operations
- **Files**: 
  - `User.php` - User authentication & profile
  - `modules/IncidentReporting/models/Incident.php` - Incident management

### Views (Presentation Layer)
- **Location**: `views/`
- **Responsibility**: User interface & display
- **Files**:
  - `login.php` - Login interface
  - `register.php` - Registration interface
  - `home.php` - Dashboard
  - `error.php` - Error display
  - `google_role.php` - Role selection after OAuth
  - `layouts/` - Reusable template parts

### Controllers (Business Logic Layer)
- **Location**: `controllers/`
- **Responsibility**: Request handling & logic
- **Files**:
  - `AuthController.php` - Authentication workflow
  - `modules/IncidentReporting/controllers/IncidentController.php` - Incident workflow

### Router (Entry Point)
- **File**: `index.php`
- **Responsibility**: Route requests to appropriate controller/view
- **Actions**:
  - `register` - Handle registration
  - `login` - Handle login
  - `google_login` - Initiate Google OAuth
  - `google_callback` - Handle Google callback
  - `google_role` - Show role selection
  - `google_role_submit` - Process role selection
  - `home` - Show dashboard
  - `logout` - Clear session

## Key Functions

### Helper Functions (`helpers/functions.php`)

| Function | Purpose | Example |
|----------|---------|---------|
| `isLoggedIn()` | Check user authentication | `if (isLoggedIn()) { }` |
| `getUser()` | Get current user data | `$user = getUser();` |
| `hasRole($role)` | Check user role | `if (hasRole('Admin')) { }` |
| `redirect($url)` | Redirect to URL | `redirect('index.php?action=home');` |
| `sanitize($data)` | Escape user input | `$safe = sanitize($_POST['email']);` |
| `isValidEmail($email)` | Validate email format | `if (isValidEmail($email)) { }` |
| `setFlash($key, $msg)` | Store flash message | `setFlash('success', 'Done!');` |
| `getFlash($key)` | Retrieve flash message | `$msg = getFlash('success');` |
| `dd($data)` | Debug: dump and die | `dd($_POST);` |

## Configuration Constants (`config/app.php`)

```php
APP_NAME = 'EduResQ'
APP_VERSION = '1.0.0'
APP_DEBUG = true
APP_URL = 'http://localhost/eduresq'

DB_HOST = 'localhost'
DB_USER = 'root'
DB_PASS = ''
DB_NAME = 'eduresq'

SESSION_TIMEOUT = 3600
SESSION_NAME = 'eduresq_session'

// Email settings, Role constants, etc.
```

## Database Tables

### users
- `id` - Primary key
- `firstname`, `lastname` - User name
- `email` - Unique email
- `password` - Hashed password
- `role` - User role
- `profile_image` - Avatar URL
- `created_at`, `updated_at` - Timestamps

### incidents (future)
- `id` - Primary key
- `title`, `description` - Incident details
- `location` - Location
- `severity` - Level (low/medium/high/critical)
- `status` - State (open/in_progress/resolved/closed)
- `reported_by`, `assigned_to` - User IDs

### teams, team_members, resources, audit_logs (future)
- See `database/schema.sql` for full schema

## Common Workflows

### Login Flow
1. User fills login form → POST to `index.php?action=login`
2. `AuthController::login()` validates credentials
3. `User::login()` queries database
4. Session set → redirect to home

### Google OAuth Flow
1. User clicks "Sign in with Google" → `index.php?action=google_login`
2. `AuthController::googleLogin()` initiates OAuth
3. User grants permission → redirected to callback
4. `AuthController::googleCallback()` processes token
5. Check if user exists and has role
6. If no role → redirect to `google_role` to select role
7. `AuthController::saveGoogleRole()` creates/updates user
8. Session set → redirect to home

### Adding a New Module

1. Create folder: `modules/ModuleName/`
2. Add structure:
   ```
   ModuleName/
   ├── controllers/
   ├── models/
   ├── views/
   └── routes.php
   ```
3. Create routes in `routes.php`
4. Include in `index.php`: `require_once 'modules/ModuleName/routes.php';`
5. Access via: `index.php?action=modulename&module_action=action_name`

## Security Best Practices

1. **Input Sanitization**
   ```php
   $email = sanitize($_POST['email']);
   ```

2. **Password Hashing**
   ```php
   $hash = hashPassword($password);
   ```

3. **SQL Injection Prevention**
   - Always use prepared statements
   - Never concatenate user input into queries

4. **Session Security**
   - Session timeout: 1 hour (configurable)
   - Regenerate ID on login: `session_regenerate_id(true)`
   - Validate user role before actions

5. **HTTPS in Production**
   - Set `APP_URL` to HTTPS URL
   - Use secure session cookies

## Development Tips

1. **Debugging**
   ```php
   dd($_POST);  // Dump and die
   ```

2. **Flash Messages**
   ```php
   setFlash('success', 'Operation successful!');
   redirect('index.php?action=home');
   
   // In view
   $msg = getFlash('success');
   ```

3. **Check Authentication**
   ```php
   if (!isLoggedIn()) {
       redirect('index.php?action=login');
   }
   ```

4. **Check User Role**
   ```php
   if (!hasRole('Office of the Students Affairs and Services Head')) {
       // Show error
   }
   ```

## File Upload Checklist

- [ ] Create `database/schema.sql` tables in MySQL
- [ ] Configure `config/google.php` with OAuth credentials
- [ ] Set correct paths in `config/app.php`
- [ ] Set folder permissions for `assets/` (if needed)
- [ ] Test login/register flows
- [ ] Test Google OAuth callback

## Next Steps

1. Run SQL schema to create database tables
2. Configure Google OAuth credentials
3. Test registration & login
4. Create additional modules as needed
5. Customize styling in `assets/css/style.css`
6. Add business logic to controllers
