# Katrina Portfolio

A full-stack portfolio website built with **PHP**, **MySQL**, **HTML5**, **CSS3**, and **JavaScript**. Features a public-facing portfolio with interactive comments, reactions, and sharing, plus a secure admin panel for content and image management.

## Features

### Public Site
- Responsive homepage with hero, featured projects, services, and skills
- Portfolio gallery with category filters, search, and pagination
- Project detail pages with image galleries
- Comments, reactions (Like, Love, Clap), and social sharing
- Contact page with feedback form
- About page with contact info and social links

### Admin Panel
- Secure login/logout with session management
- Forgot password with token-based reset (demo mode shows reset link)
- Dashboard with statistics
- Project CRUD with image uploads
- Image management (upload, replace, delete, primary image)
- Content management (homepage, about, skills, services, contact, footer)
- Comment moderation and feedback inbox

### Security
- Password hashing (bcrypt)
- CSRF protection on all forms
- XSS prevention (output escaping)
- SQL injection prevention (PDO prepared statements)
- Secure file upload validation (MIME type, size, image verification)
- Secure session handling

---

## Requirements

- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache with mod_rewrite (or PHP built-in server for development)
- PDO MySQL extension
- GD extension (for image validation)

---

## Installation

### 1. Clone or download the project

```bash
cd katrinaport
```

### 2. Configure environment

```bash
copy .env.example .env
```

Edit `.env` with your database credentials:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=katrinaport
DB_USER=root
DB_PASS=your_password
APP_URL=http://localhost:8000
```

### 3. Run the installer

**Option A — CLI:**
```bash
php install.php
```

**Option B — Browser:**
Start the server first, then visit `http://localhost:8000/install.php`

### 4. Start the development server

```bash
php -S localhost:8000 router.php
```

### 5. Access the site

| URL | Description |
|-----|-------------|
| http://localhost:8000 | Public portfolio |
| http://localhost:8000/admin/login | Admin panel |

**Default admin credentials** (set in `.env`):
- Username: `admin`
- Password: `Admin@123456`

> Change the password immediately after first login.

### 6. Remove install.php in production

Delete or rename `install.php` before deploying to a live server.

---

## Project Structure

```
katrinaport/
├── index.php              # Front controller & routes
├── router.php             # Dev server router
├── install.php            # Database installer
├── .env.example           # Environment template
├── .htaccess              # Apache rewrite rules
├── Dockerfile             # Docker configuration
├── docker-compose.yml     # Docker Compose stack
├── config/
│   └── config.php         # App configuration
├── database/
│   └── schema.sql         # MySQL schema
├── src/
│   ├── bootstrap.php      # App bootstrap
│   ├── helpers.php        # Helper functions
│   ├── Database.php       # PDO wrapper
│   ├── Session.php        # Session management
│   ├── Auth.php           # Authentication
│   ├── CSRF.php           # CSRF protection
│   ├── Validator.php      # Input validation
│   ├── Router.php         # URL router
│   ├── FileUploader.php   # Secure uploads
│   ├── Models/            # Data models
│   └── Controllers/       # Request handlers
├── views/
│   ├── layouts/           # Page layouts
│   ├── public/            # Public pages
│   └── admin/             # Admin pages
└── assets/
    ├── css/               # Stylesheets
    ├── js/                # JavaScript
    └── uploads/           # Uploaded images
```

---

## Deployment

### Vercel Limitation

**Vercel does not support PHP natively.** Vercel is designed for static sites and serverless Node.js/Edge functions. PHP requires a server with a PHP runtime (Apache/Nginx + PHP-FPM).

The included `vercel.json` is provided for reference only. For a PHP portfolio, use one of these alternatives:

### Recommended Hosting Options

| Platform | Best For | Notes |
|----------|----------|-------|
| **Hostinger** | Budget shared hosting | Upload files via FTP, import SQL via phpMyAdmin |
| **InfinityFree** | Free hosting | Free PHP + MySQL hosting |
| **Railway** | Docker deployment | Use included `Dockerfile` |
| **Render** | Docker deployment | Use included `Dockerfile` |
| **DigitalOcean App Platform** | Scalable hosting | Docker-based deployment |

### Docker Deployment (Railway / Render)

```bash
docker-compose up -d
```

Then run the installer inside the web container:

```bash
docker-compose exec web php install.php
```

Access at `http://localhost:8080`

### Shared Hosting (Hostinger / InfinityFree)

1. Upload all files to `public_html/` (or point document root to project root)
2. Create a MySQL database via hosting control panel
3. Import `database/schema.sql` via phpMyAdmin
4. Copy `.env.example` to `.env` and set credentials
5. Run `install.php` once via browser, then delete it
6. Ensure `assets/uploads/` is writable (chmod 755)
7. Ensure `.htaccess` is enabled (Apache mod_rewrite)

### Production Checklist

- [ ] Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
- [ ] Delete `install.php`
- [ ] Change default admin password
- [ ] Enable HTTPS
- [ ] Set strong database credentials
- [ ] Verify `assets/uploads/` permissions
- [ ] Uncomment HTTPS redirect in `.htaccess`

---

## Admin Panel Guide

### Dashboard
View total counts for projects, images, comments, feedback, and reactions.

### Projects
Create, edit, and delete portfolio projects. Upload multiple images per project. Mark projects as featured.

### Images
Select a project to upload, replace, or delete images. Set a primary image for thumbnails.

### Content
Update all site text: hero section, about page, skills, services, contact info, social links, and footer.

### Comments
Search and delete inappropriate comments from visitors.

### Feedback
View and manage contact form submissions. Mark messages as read.

### Password Reset
1. Go to `/admin/forgot-password`
2. Enter admin email
3. A reset link is displayed on screen (demo mode — configure SMTP for production email delivery)

---

## API Endpoints

| Method | URL | Description |
|--------|-----|-------------|
| POST | `/api/react/{id}` | Toggle reaction on project |
| POST | `/project/{slug}/comment` | Submit comment (JSON response) |
| POST | `/contact` | Submit feedback form |

---

## Database Tables

| Table | Purpose |
|-------|---------|
| `admins` | Admin user accounts |
| `settings` | Site content (key-value CMS) |
| `portfolio_projects` | Portfolio projects |
| `project_images` | Project image files |
| `comments` | Visitor comments |
| `reactions` | Like/Love/Clap reactions |
| `feedback` | Contact form submissions |
| `password_resets` | Password reset tokens |

---

## License

This project is open source and available for personal and commercial use.

---

## Support

For issues or questions, check that:
1. MySQL is running and credentials in `.env` are correct
2. `install.php` has been run successfully
3. PHP extensions `pdo_mysql` and `gd` are enabled
4. The dev server uses `router.php`: `php -S localhost:8000 router.php`
