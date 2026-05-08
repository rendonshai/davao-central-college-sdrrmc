# EduResQ - Emergency Response System

A comprehensive emergency response management system built with MVC architecture for educational institutions.

## Project Structure

```
eduresq/
├── index.php                 # Main router and controller
├── config/
│   ├── app.php              # Application configuration
│   └── google.php           # Google OAuth configuration
├── controllers/
│   └── AuthController.php   # Authentication controller
├── models/
│   └── User.php             # User model
├── views/
│   ├── layouts/
│   │   ├── header.php       # Common header template
│   │   └── footer.php       # Common footer template
│   ├── login.php            # Login page
│   ├── register.php         # Registration page
│   ├── google_role.php      # Google role selection
│   ├── home.php             # Dashboard/home page
│   └── error.php            # Error page
├── database/
│   └── db.php               # Database connection
├── helpers/
│   └── functions.php        # Helper functions
├── modules/                 # Future feature modules
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   ├── js/
│   │   └── main.js          # Main JavaScript
│   └── img/
│       └── logo.png         # Application logo
├── bootstrap-5.3.8-dist/    # Bootstrap framework
├── PHPMailer-master/        # PHPMailer library
├── README.md                # This file
└── .gitignore              # Git ignore rules
```

## Features

- **User Authentication**
  - Email/Password registration and login
  - Google OAuth integration
  - Role-based access control

- **Role System**
  - Office of the Students Affairs and Services Head
  - School Disaster Risk Reduction Management Coordinator
  - First Aid Team
  - Security Team
  - Search and Rescue Team
  - Documentation Team
  - Communication Team

## Getting Started

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- XAMPP or similar

### Installation

1. Download the project to `htdocs/eduresq`
2. Create a MySQL database named `eduresq`
3. Configure database in `config/app.php`
4. Configure Google OAuth in `config/google.php`
5. Access via `http://localhost/eduresq`

### Database Setup

Run these SQL commands:

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255),
    role VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## MVC Architecture

- **Models**: `models/` - Database operations (User.php)
- **Views**: `views/` - User interface templates
- **Controllers**: `controllers/` - Business logic (AuthController.php)
- **Router**: `index.php` - Request routing and dispatch

## Helper Functions

See `helpers/functions.php` for available utilities:
- `isLoggedIn()` - Check user authentication
- `getUser()` - Get current user data
- `hasRole($role)` - Check user role
- `redirect($url)` - Redirect to URL
- `sanitize($data)` - Sanitize user input
- `setFlash()` / `getFlash()` - Flash messages

## Configuration Files

### config/app.php
- Application constants
- Database credentials
- Email settings
- Role constants

### config/google.php
- Google OAuth client ID
- Google OAuth secret
- Redirect URI

## Development

### Adding New Routes
Edit `index.php` to add new actions:

```php
elseif ($action == 'new_action') {
    // Your code here
}
```

### Adding New Models
Create a new file in `models/` following the User.php pattern.

### Adding New Controllers
Create a new file in `controllers/` and include it in `index.php`.

### Adding New Views
Create a new file in `views/` and use the helper functions for consistency.

## Modules

The `modules/` folder is reserved for future feature modules:
- Incident Reporting
- Resource Management
- Team Coordination
- Analytics & Reporting

Each module should follow the MVC structure.

## Security Notes

- Always sanitize user input using `sanitize()`
- Use parameterized queries to prevent SQL injection
- Implement proper session management
- Use HTTPS in production
- Keep credentials in `config/` files (not in git)

## License

Internal Use Only

## Support

For issues or questions, contact the development team.
