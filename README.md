# Craft Haven E-commerce

CakePHP-based demo e-commerce web application for handcrafted products.

For Chinese documentation, see [README.zh-CN.md](docs/screenshots/README.zh-CN.md).

## Table of Contents

- [Tech Stack](#tech-stack)
- [Prerequisites](#prerequisites)
- [Quick Start (All Platforms)](#quick-start-all-platforms)
- [Platform Notes](#platform-notes)
- [Useful Commands](#useful-commands)
- [Screenshots](#screenshots)
- [AI-Generated Image Notice](#ai-generated-image-notice)

## Tech Stack

- Backend: PHP 8.1+, CakePHP 5
- Authentication & Authorization: `cakephp/authentication`, `cakephp/authorization`
- Database: MariaDB (default), SQLite for tests
- Email: PHPMailer
- Frontend: CakePHP templates (PHP), HTML/CSS/JavaScript, Bootstrap
- Package manager: Composer

## Prerequisites

- PHP >= 8.1
- Composer 2.x
- MariaDB 10.6+ (MySQL-compatible)
- Git

## Quick Start (All Platforms)

1. Clone the repository:

```bash
git clone <your-repo-url>
cd team051-app_fit3047
```

2. Install dependencies:

```bash
composer install
```

3. Configure local app settings:

```bash
cp config/app_local.example.php config/app_local.php
```

4. Update database credentials in `config/app_local.php`:
- `Datasources.default.host`
- `Datasources.default.username`
- `Datasources.default.password`
- `Datasources.default.database`

5. Run database migrations:

```bash
bin/cake migrations migrate
```

6. Start development server:

```bash
bin/cake server -H 0.0.0.0 -p 8765
```

7. Open in browser:

`http://localhost:8765`

## Platform Notes

### macOS / Linux

Use Terminal and run the same commands above directly.

### Windows (PowerShell)

If `bin/cake` is not directly executable, run with PHP:

```powershell
php .\bin\cake.php migrations migrate
php .\bin\cake.php server -H 0.0.0.0 -p 8765
```

If your environment supports Git Bash, the Unix-style commands also work.

## Useful Commands

```bash
composer test
composer cs-check
composer stan
```

## Screenshots

### Homepage

![Homepage](docs/screenshs/homepage.png)

### Login Page

![Login Page](docs/screenshs/login_page.png)

### All Products

![All Products](docs/screenshs/all_products.png)

## AI-Generated Image Notice

All images used in this project are AI-generated or demo placeholder assets and are provided strictly for demonstration purposes only.  
They are not intended for commercial use, brand use, or production distribution.

