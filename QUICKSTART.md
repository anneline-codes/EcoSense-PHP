# EcoSense Rwanda — Quick Start (5 Minutes)

## Prerequisites

- **XAMPP** running (Apache + MySQL)
- **PHP 7.4+**
- **MySQL 5.7+**

## Setup Steps

### 1. Open Terminal & Navigate

```powershell
cd C:\xampp\htdocs\Y1C_Programs\ecosense
```

### 2. Verify Installation

```
Visit: http://localhost/Y1C_Programs/ecosense/public/verify.php
```

This will check all configurations and requirements.

### 3. Create Database

```powershell
# Option A: From terminal
cd C:\xampp\mysql\bin
mysql -u root < C:\xampp\htdocs\Y1C_Programs\ecosense\database\schema.sql

# Option B: Via phpMyAdmin
# 1. Go to http://localhost/phpmyadmin
# 2. Create database: ecosense_rw
# 3. Import: database/schema.sql
```

### 4. Configure Database

Edit `config/config.php`:

```php
define('DB_HOST',   'localhost');
define('DB_USER',   'root');        // your MySQL username
define('DB_PASS',   '');            // your MySQL password
define('DB_NAME',   'ecosense_rw');
```

### 5. Access Application

```
http://localhost/Y1C_Programs/ecosense/
```

## First Login

Create an account via the registration page, or check `database/schema.sql` for seeded users.

## Troubleshooting

| Issue          | Solution                                   |
| -------------- | ------------------------------------------ |
| 404 error      | Enable Apache mod_rewrite                  |
| Database error | Verify DB credentials in config/config.php |
| Upload issues  | Ensure `uploads/` folder is writable       |
| Session errors | Check PHP session.save_path is writable    |

## Next Steps

- Read **SETUP_GUIDE.md** for detailed configuration
- Check **README.md** for full documentation
- Review controller routes in `app/controllers/Controllers.php`

---

**Status:** ✅ All systems configured and optimized.
