# The Fragrance Hub

A full-stack PHP web application for browsing and managing luxury fragrances, featuring user authentication, OAuth login, password reset via email, CRUD operations, and data visualisation.

## ✨ Features

- **Authentication**
  - Register / login with username and password
  - Passwords hashed with bcrypt (`password_hash`)
  - Session ID regenerated and stored in the database on login
  - Remember Me (30-day persistent cookie)
  - reCAPTCHA v2 triggered after 3 failed login attempts
  - GitHub OAuth login
  - Google HybridAuth login

- **Password Reset**
  - Sends a time-limited (30 min) reset link to the user's email
  - Token stored and cleared in the database on use
  - Built with PHPMailer via SMTP (Gmail)

- **Fragrance Management (CRUD)**
  - Create, read, update, and delete fragrance entries
  - Bulk import from JSON files (14 luxury brands)
  - Attributes: name, brand, price, longevity, sillage, gender, image URL

- **Pagination**
  - Configurable rows per page (8, 16, 24)
  - Preference persisted in a 30-day cookie

## 🗂️ Project Structure

```
├── index.php                        # Entry point / router
├── index.view.php                   # Homepage view
├── composer.json
├── .env                             # Environment variables (not committed)
├── app/
│   ├── controllers/
│   │   ├── auth.php                 # Login & registration
│   │   ├── reset.php                # Password reset flow
│   │   ├── charts.php               # Data visualisation
│   │   ├── fragrance.php            # Fragrance detail
│   │   ├── profile.php              # User profile
│   │   ├── admin.php                # Admin panel
│   │   ├── common.php               # Shared utilities (session checks)
│   │   ├── logout.php               # Logout handler
│   │   └── expired.php              # Session expiry handler
│   ├── models/
│   │   ├── connection.php           # PDO connection (reads from .env)
│   │   └── DAO/
│   │       ├── fragrance/           # Fragrance CRUD queries
│   │       └── user/                # User CRUD queries
│   └── views/                       # HTML/PHP templates
├── database/
│   ├── data/                        # JSON seed files (14 brands)
│   └── fragrancedb.sql              # Full DB dump
├── lib/
│   ├── GithubOauth/                 # GitHub OAuth callback
│   └── Hybridauth/                  # OAuth library
├── public/
│   ├── images/                      # Static images
│   └── styles/                      # CSS stylesheets
└── vendor/                          # Composer dependencies
```

## 🚀 Getting Started

### Prerequisites

- XAMPP (Apache + MariaDB + PHP 8.1+)
- [Composer](https://getcomposer.org/)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repo-url>
   cd TheFragranceHub
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment variables**

   Create a `.env` file at the project root:
   ```env
   DB_HOST=localhost
   DB_NAME=fragrancedb
   DB_USER=root
   DB_PASS=

   APP_URL=http://localhost/TheFragranceHub

   GITHUB_CLIENT_ID=your_github_client_id
   GITHUB_CLIENT_SECRET=your_github_client_secret

   MAILER_EMAIL=your_email@gmail.com
   MAILER_PASS=your_app_password
   MAILER_PORT=587

   RECAPTCHA_SECRET=your_recaptcha_secret_key
   RECAPTCHA_SITEKEY=your_recaptcha_site_key
   ```

4. **Set up the database**

   Start XAMPP, then import the schema:
   ```bash
   mysql -u root < database/fragrancedb.sql
   ```

5. **Import fragrance data**

   Navigate to:
   ```
   http://localhost/TheFragranceHub/index.php?action=filldb
   ```

6. **Access the app**
   ```
   http://localhost/TheFragranceHub
   ```

## 🗄️ Database Schema

### `users`
| Column                 | Type         | Description                        |
|------------------------|--------------|------------------------------------|
| id                     | INT (PK)     | Auto-increment primary key         |
| username               | VARCHAR(100) | Unique username                    |
| email                  | VARCHAR(255) | Unique email address               |
| password_hash          | VARCHAR(255) | bcrypt hashed password             |
| session                | VARCHAR(255) | Current session ID                 |
| remember_token         | VARCHAR(255) | Remember Me token                  |
| isAdmin                | TINYINT(1)   | Admin flag                         |
| origin                 | VARCHAR(10)  | Registration method (email/github) |
| reset_token            | VARCHAR(64)  | Password reset token               |
| reset_token_expiration | DATETIME     | Token expiry (30 minutes)          |

### `fragrances`
| Column    | Type          | Description                |
|-----------|---------------|----------------------------|
| id        | INT (PK)      | Auto-increment primary key |
| name      | VARCHAR(255)  | Fragrance name             |
| brand     | VARCHAR(100)  | Brand name                 |
| image_url | TEXT          | Product image URL          |
| gender    | ENUM          | men / women / unisex       |
| price     | DECIMAL(10,2) | Price                      |
| longevity | VARCHAR(10)   | Longevity rating           |
| sillage   | VARCHAR(10)   | Projection rating          |

## 🔐 Security

- PDO prepared statements throughout (no SQL injection)
- bcrypt password hashing
- Session ID regenerated on login/register
- Database-backed session validation
- reCAPTCHA v2 after repeated login failures
- All credentials and secrets stored in `.env` (never hardcoded)
- Reset tokens are single-use and expire after 30 minutes

## 🔧 Tech Stack

- **Backend**: PHP 8.1+, PDO
- **Database**: MariaDB / MySQL
- **Frontend**: HTML5, CSS3, Vanilla JS
- **Dependencies**: Composer — `vlucas/phpdotenv`, `phpmailer/phpmailer`, `guzzlehttp/guzzle`
- **Architecture**: MVC
