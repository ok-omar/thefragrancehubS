# The Fragrance Hub

PHP web application for browsing and managing fragrances. Includes user authentication, OAuth login, email-based password reset, and a REST API.

## Features

- **Authentication**
  - Register / login with username and password
  - bcrypt password hashing
  - Session stored in database
  - 30-day remember me cookie
  - reCAPTCHA after 3 failed login attempts
  - GitHub OAuth login
  - Google OAuth login

- **Password Reset**
  - 30-minute time-limited reset link via email
  - Uses PHPMailer via SMTP

- **Fragrance Management**
  - Create, read, update, delete fragrances
  - Bulk JSON import (14 brands included)
  - Fields: name, brand, price, longevity, sillage, gender, image URL

- **Pagination**
  - Configurable per page (8, 16, 24)
  - Saved in cookie

- **Auto-Sync Charts Page**
  - Polls for changes every 10 seconds
  - No page refresh needed

## Project Structure

```
├── index.php                        # Main entry point
├── index.view.php                   # Homepage
├── .htaccess                        # URL rewriting
├── .env                             # Config (not in git)
├── app/
│   ├── controllers/
│   │   ├── auth.php                 # Login/register
│   │   ├── reset.php                # Password reset
│   │   ├── charts.php               # Fragrances page
│   │   ├── fragrance.php            # Detail/edit page
│   │   ├── profile.php              # User profile
│   │   ├── admin.php                # Admin panel
│   │   ├── logout.php
│   │   ├── common.php               # Shared functions
│   │   └── api/
│   │       ├── fragrances.php       # REST API
│   │       ├── response.php         # JSON helpers
│   │       └── charts-api.php       # Polling endpoint
│   ├── models/
│   │   ├── connection.php           # Database connection
│   │   └── DAO/
│   │       ├── fragrance/           # Fragrance queries
│   │       └── user/                # User queries
│   └── views/                       # HTML templates
├── database/
│   ├── fragrancedb.sql              # Schema
│   └── data/                        # JSON seed files
├── lib/
│   ├── GithubOauth/
│   └── Hybridauth/
├── public/
│   ├── images/
│   ├── styles/
│   └── js/
│       └── charts.js                # Polling script
└── vendor/                          # Dependencies
```

## Getting Started

### Requirements

- XAMPP (PHP 8.1+, MariaDB)
- Composer

### Setup

1. Clone and install:
```bash
git clone <repo-url>
cd TheFragranceHub
composer install
```

2. Create `.env` file :
```env
DB_HOST=localhost
DB_NAME=fragrancedb
DB_USER=root
DB_PASS=

APP_URL=http://localhost/TheFragranceHub

GITHUB_CLIENT_ID=your_id
GITHUB_CLIENT_SECRET=your_secret

MAILER_EMAIL=your_email@gmail.com
MAILER_PASS=your_app_password
MAILER_PORT=587

RECAPTCHA_SECRET=your_secret
RECAPTCHA_SITEKEY=your_sitekey
```

3. Import database:
```bash
mysql -u root < database/fragrancedb.sql
```

4. Load fragrance data:
```
http://localhost/TheFragranceHub/index.php?action=filldb
```

5. Access app:
```
http://localhost/TheFragranceHub
```

## Database

### users table
| Column | Type | Notes |
|--------|------|-------|
| id | INT | Primary key |
| username | VARCHAR(100) | Unique |
| email | VARCHAR(255) | Unique |
| password_hash | VARCHAR(255) | bcrypt |
| session | VARCHAR(255) | Current session ID |
| remember_token | VARCHAR(255) | Cookie token |
| isAdmin | TINYINT | Admin flag |
| origin | VARCHAR(10) | Registration source |
| reset_token | VARCHAR(64) | Password reset token |
| reset_token_expiration | DATETIME | Token expires in 30 min |

### fragrances table
| Column | Type | Notes |
|--------|------|-------|
| id | INT | Primary key |
| name | VARCHAR(255) | |
| brand | VARCHAR(100) | |
| image_url | TEXT | |
| gender | ENUM | men/women/unisex |
| price | DECIMAL(10,2) | |
| longevity | VARCHAR(10) | |
| sillage | VARCHAR(10) | |

## Security

- PDO prepared statements (prevents SQL injection)
- bcrypt password hashing
- Session ID regenerated on login
- Sessions stored in database
- reCAPTCHA for brute force protection
- All secrets in .env file (never hardcoded)
- Reset tokens are single-use and expire

## Tech Stack

- PHP 8.1+, PDO
- MariaDB / MySQL
- HTML5, CSS3, JavaScript
- Composer dependencies: phpdotenv, phpmailer, guzzle

## REST API

Public read-only API for fragrance data.

### Endpoints

List fragrances:
```
GET /api/fragrances?page=1&limit=8&order=default
```

Get single fragrance:
```
GET /api/fragrances/{id}
```

### Query params

| Param | Type | Default | Max |
|-------|------|---------|-----|
| page | int | 1 | - |
| limit | int | 8 | 100 |
| order | string | default | - |

Order options: `default`, `price-asc`, `price-desc`, `name-asc`, `name-desc`

### Response

Success (200):
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Sauvage",
      "brand": "Dior",
      "price": 99.99,
      "gender": "men",
      "image_url": "...",
      "longevity": "12h",
      "sillage": "High"
    }
  ],
  "pagination": {
    "current_page": 1,
    "total_pages": 29,
    "per_page": 8,
    "total_items": 226
  }
}
```

Error (404):
```json
{
  "status": "error",
  "message": "Fragrance not found."
}
```

### Test

With cURL:
```bash
curl http://localhost/TheFragranceHub/api/fragrances?limit=8
curl http://localhost/TheFragranceHub/api/fragrances/5
curl "http://localhost/TheFragranceHub/api/fragrances?page=2&limit=16&order=price-asc"
```

Or import Postman collection: `TheFragranceHub.postman_collection.json`

## Polling System

Charts page automatically syncs every 10 seconds.

### How it works

1. Every 10 seconds, fetch latest fragrance IDs from `/api/fragrances`
2. Compare IDs with previous list
3. If changed, fetch updated HTML and refresh display
4. If no changes, do nothing

### Features

- Syncs deletions and additions across tabs
- Respects current page, limit, and sort order
- Doesn't block the UI (async)
- Minimal server load (small polling requests)

### Manual control

In browser console:
```javascript
FragrancePoller.stopPolling();  // Stop polling
FragrancePoller.startPolling(); // Resume polling
```
