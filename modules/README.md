# Modules Directory

This directory contains feature modules for the EduResQ system.

## Creating a New Module

Each module should follow the MVC structure:

```
modules/ModuleName/
├── controllers/
│   └── ModuleController.php
├── models/
│   └── ModuleModel.php
├── views/
│   ├── list.php
│   ├── create.php
│   ├── edit.php
│   └── view.php
└── routes.php
```

## Planned Modules

- **IncidentReporting** - Report and manage incidents
- **ResourceManagement** - Manage equipment and supplies
- **TeamCoordination** - Coordinate team deployment
- **Analytics** - Generate reports and analytics

## Module Integration

To integrate a module:

1. Create the module folder
2. Create the module structure
3. Register routes in `modules/ModuleName/routes.php`
4. Include in main `index.php`

Example:
```php
// In index.php
if (file_exists('modules/IncidentReporting/routes.php')) {
    include 'modules/IncidentReporting/routes.php';
}
```
