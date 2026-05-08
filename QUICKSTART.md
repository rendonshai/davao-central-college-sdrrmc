# EduResQ - Quick Start Guide

## Installation (5 minutes)

### Step 1: Database Setup
```sql
-- Create database
CREATE DATABASE eduresq;
USE eduresq;

-- Import schema
-- Copy contents of database/schema.sql and run
```

### Step 2: Configure Application
Edit `config/app.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eduresq');
```

### Step 3: Set Google OAuth (Optional)
Edit `config/google.php`:
```php
$client->setClientId('YOUR_CLIENT_ID.apps.googleusercontent.com');
$client->setClientSecret('YOUR_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/eduresq/index.php?action=google_callback');
```

### Step 4: Test
Navigate to `http://localhost/eduresq/`

---

## Common Tasks

### Create New User (Programmatically)
```php
$auth = new AuthController();
$auth->register([
    'firstname' => 'John',
    'lastname' => 'Doe',
    'email' => 'john@example.com',
    'password' => 'secure123',
    'role' => 'First Aid Team'
]);
```

### Check If User is Logged In
```php
if (!isLoggedIn()) {
    redirect('index.php?action=login');
}
```

### Get Current User Data
```php
$user = getUser();
echo $user['firstname'];
echo $user['role'];
```

### Validate User Role
```php
if (hasRole('Office of the Students Affairs and Services Head')) {
    // Show admin panel
}
```

### Sanitize User Input
```php
$email = sanitize($_POST['email']);
$name = sanitize($_POST['name']);
```

### Show Success Message
```php
setFlash('success', 'Profile updated successfully!');
redirect('index.php?action=home');

// In next page
if ($msg = getFlash('success')) {
    echo "<div class='alert alert-success'>$msg</div>";
}
```

---

## Adding a New Page

### 1. Create View (`views/mypage.php`)
```php
<!DOCTYPE html>
<html>
<head>
    <title>My Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container p-5">
        <h1>My Page</h1>
        <p>Welcome, <?php echo htmlspecialchars(getUser()['firstname']); ?></p>
    </div>
</body>
</html>
```

### 2. Add Route (`index.php`)
```php
elseif ($action == 'mypage') {
    if (!isLoggedIn()) {
        redirect('index.php?action=login');
    }
    include 'views/mypage.php';
}
```

### 3. Access
Navigate to `http://localhost/eduresq/index.php?action=mypage`

---

## Adding a New Database Table

### 1. Create Migration
Add to `database/schema.sql`:
```sql
CREATE TABLE IF NOT EXISTS my_table (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    data VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user_id (user_id)
);
```

### 2. Create Model (`models/MyModel.php`)
```php
<?php
class MyModel {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function getAll() {
        $query = "SELECT * FROM my_table";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### 3. Use in Controller
```php
require_once 'models/MyModel.php';
$model = new MyModel($conn);
$data = $model->getAll();
```

---

## File Permissions

If you get permission errors:

```bash
# On Linux/Mac
chmod 755 assets/
chmod 755 assets/img/
chmod 755 database/

# Ensure write permissions if needed
chmod 775 assets/uploads/
```

---

## Debugging

### Enable Debug Mode
In `config/app.php`:
```php
define('APP_DEBUG', true);
```

### Dump Variables
```php
dd($_POST);      // Prints and stops
var_dump($user); // Prints
print_r($user);  // Prints
```

### Check Error Logs
```bash
# On XAMPP (Windows)
# C:\xampp\apache\logs\error.log
# C:\xampp\mysql\data\*.err

# View in PHP
error_log("Debug message");
```

### Common Issues

**Issue**: "Failed to open stream" error
- **Solution**: Check file paths in `require_once` statements

**Issue**: Database connection fails
- **Solution**: Verify credentials in `config/app.php`

**Issue**: Google OAuth not working
- **Solution**: Check Client ID/Secret and Redirect URI in `config/google.php`

**Issue**: Session not persisting
- **Solution**: Ensure `session_start()` is called at top of `index.php`

---

## Database Queries

### Insert User
```php
$stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['John', 'Doe', 'john@example.com', password_hash('pass', PASSWORD_DEFAULT), 'Admin']);
```

### Get User by Email
```php
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute(['john@example.com']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
```

### Update User
```php
$stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
$stmt->execute(['Admin', 1]);
```

### Delete User
```php
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([1]);
```

---

## Module Development

See `modules/IncidentReporting/` for a complete example.

### Create New Module

1. Create folder: `modules/MyModule/`
2. Create structure:
   ```
   controllers/MyController.php
   models/MyModel.php
   views/list.php
   views/create.php
   routes.php
   ```

3. Create `modules/MyModule/routes.php`:
   ```php
   <?php
   if ($action == 'mymodule') {
       // Handle routes
   }
   ```

4. Call from `index.php`:
   ```php
   if (file_exists('modules/MyModule/routes.php')) {
       include 'modules/MyModule/routes.php';
   }
   ```

---

## Useful Resources

- **Bootstrap**: https://getbootstrap.com/docs/5.3/
- **PHP PDO**: https://www.php.net/manual/en/book.pdo.php
- **Google OAuth**: https://developers.google.com/identity/authentication
- **PHPMailer**: https://github.com/PHPMailer/PHPMailer

---

## Support & Documentation

- See `README.md` for project overview
- See `STRUCTURE.md` for detailed structure
- See `config/app.php` for configuration options
- See `helpers/functions.php` for available utility functions

## Questions?

- Check existing code for examples
- Review `STRUCTURE.md` for architecture
- Check database schema in `database/schema.sql`
- Test with simple `dd()` statements
