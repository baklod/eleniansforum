# Elenians Forum

An open, anonymous community forum platform built with Laravel 12, Vue.js 3, and Inertia.js. No registration required — users can post instantly while device identity is managed via secure UUID cookies.

## Features

### Core Features
- **Anonymous Posting** — No login required. Device identified by HttpOnly UUID cookie
- **Forum Threads** — Create, browse, filter, and reply to threaded discussions
- **Categories** — Tag-based category system managed by admin
- **Thread Pinning** — Admin can pin important threads to the top
- **Moderation Tools** — Report system, content removal, and device banning
- **Admin Dashboard** — Stats, thread management, category management, reported content
- **Search & Filter** — Full-text thread search and tab-based filtering

### What's NOT Included (V1)
- User accounts, profiles, or authentication for regular users
- Direct messaging or private threads
- File or image uploads
- Email notifications
- Reactions or upvote systems

## Technology Stack

| Component | Technology |
|-----------|------------|
| Backend Framework | Laravel 12 (PHP 8.3) |
| Frontend Framework | Vue.js 3 (Composition API) |
| SPA Bridge | Inertia.js |
| Database | MySQL 8 / SQLite (dev) |
| Auth (admin only) | Laravel Breeze (session-based) |
| Styling | Custom CSS embedded in Vue files |
| Device Identity | HttpOnly UUID cookie (server-generated) |

## Installation

### Prerequisites
- PHP 8.3 or higher
- Composer
- Node.js 18+ and NPM
- MySQL 8 or SQLite

### Step 1: Clone and Install Dependencies

```bash
cd elenians
composer install
npm install
```

### Step 2: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database:

```env
DB_CONNECTION=sqlite
# OR for MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elenians
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 3: Database Setup

```bash
# Create SQLite database (if using SQLite)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

### Step 4: Build Assets

```bash
npm run build
```

For development with hot reload:
```bash
npm run dev
```

### Step 5: Start the Server

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the forum.

## Default Admin Credentials

After seeding, you can log in to the admin panel:

- **URL:** `http://localhost:8000/admin/login`
- **Email:** `admin@elenians.com`
- **Password:** `password`

## Project Structure

```
elenians/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ThreadController.php
│   │   │   ├── ReplyController.php
│   │   │   ├── ReportController.php
│   │   │   └── Admin/
│   │   │       ├── AuthController.php
│   │   │       ├── DashboardController.php
│   │   │       ├── ThreadController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── ReportController.php
│   │   │       └── BannedDeviceController.php
│   │   └── Middleware/
│   │       ├── AssignDeviceUuid.php
│   │       ├── EnsureNotBanned.php
│   │       ├── EnsureAdmin.php
│   │       └── HandleInertiaRequests.php
│   └── Models/
│       ├── Admin.php
│       ├── Thread.php
│       ├── Reply.php
│       ├── Category.php
│       ├── Report.php
│       └── BannedDevice.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/
│   └── js/
│       ├── Pages/
│       │   ├── Forum/
│       │   │   ├── Index.vue
│       │   │   ├── Show.vue
│       │   │   └── Create.vue
│       │   └── Admin/
│       │       ├── Login.vue
│       │       ├── Dashboard.vue
│       │       ├── Threads.vue
│       │       ├── Categories.vue
│       │       ├── Reports.vue
│       │       └── BannedDevices.vue
│       ├── Components/
│       │   ├── ThreadCard.vue
│       │   ├── ReplyItem.vue
│       │   ├── CategoryBadge.vue
│       │   └── Pagination.vue
│       ├── Layouts/
│       │   ├── ForumLayout.vue
│       │   └── AdminLayout.vue
│       └── app.js
├── routes/
│   ├── web.php
│   └── admin.php
└── public/
    └── index.php
```

## User Flows

### Anonymous User Flow
1. User visits the site for the first time
2. Server middleware (`AssignDeviceUuid`) checks for UUID cookie; if absent, generates a new UUID and sets it as HttpOnly cookie
3. User browses thread listings, filtered by category or tab (All / Latest / Trending)
4. User clicks a thread to view it and all replies
5. User submits a new thread or reply — UUID from cookie is stored as `device_uuid` in the database, never shown in UI
6. If device UUID is in `banned_devices`, posting is blocked with an error message

### Moderation Flow
1. Any user can flag a thread or reply using the report button
2. Report is stored in the `reports` table with `status = open`
3. Admin sees pending count on sidebar badge in admin panel
4. Admin reviews reported content and either dismisses the report or deletes the content
5. If a device is a repeat offender, admin adds UUID to `banned_devices`

### Admin Flow
1. Admin accesses `/admin/login` — the only page requiring credentials
2. After login, admin can:
   - View dashboard with site stats
   - Manage threads (view, pin, delete)
   - Manage categories (create, rename, delete)
   - Review and resolve reported content
   - Ban/unban devices

## Database Schema

| Table | Purpose |
|-------|---------|
| `admins` | Admin accounts for authentication |
| `categories` | Forum categories with colors |
| `threads` | Forum threads with device UUID |
| `replies` | Thread replies with device UUID |
| `reports` | Flagged content (polymorphic) |
| `banned_devices` | Banned device UUIDs |
| `sessions` | Laravel sessions |
| `cache` | Laravel cache |
| `jobs` | Laravel queue jobs |

## API Routes

### Public Routes
- `GET /` — Forum index
- `GET /threads/create` — Create thread form
- `POST /threads` — Store new thread
- `GET /threads/{thread}` — View thread
- `POST /threads/{thread}/replies` — Add reply
- `POST /reports` — Submit report

### Admin Routes (requires authentication)
- `GET /admin/login` — Login form
- `POST /admin/login` — Login
- `POST /admin/logout` — Logout
- `GET /admin/dashboard` — Dashboard
- `GET /admin/threads` — Threads list
- `POST /admin/threads/{thread}/pin` — Pin thread
- `POST /admin/threads/{thread}/unpin` — Unpin thread
- `DELETE /admin/threads/{thread}` — Delete thread
- `GET /admin/categories` — Categories list
- `POST /admin/categories` — Create category
- `PUT /admin/categories/{category}` — Update category
- `DELETE /admin/categories/{category}` — Delete category
- `GET /admin/reports` — Reports list
- `POST /admin/reports/{report}/resolve` — Resolve report
- `POST /admin/reports/{report}/dismiss` — Dismiss report
- `GET /admin/banned-devices` — Banned devices list
- `POST /admin/banned-devices` — Ban device
- `DELETE /admin/banned-devices/{bannedDevice}` — Unban device

## Security Considerations

- **Device UUID Cookie**: HttpOnly, Secure (in production), SameSite=Lax
- **CSRF Protection**: All forms include CSRF tokens
- **XSS Protection**: Vue.js escapes content by default
- **SQL Injection**: Protected by Eloquent ORM parameter binding
- **Rate Limiting**: Recommended to add Laravel throttle middleware for post endpoints

## Customization

### Adding New Categories
1. Log in to admin panel
2. Navigate to Categories
3. Click "Add New Category"
4. Enter name, select color, add optional description

### Changing Colors
Each category has a customizable color that affects:
- Category badge background
- Thread card accents

### Modifying Styles
All CSS is embedded in Vue components. To modify styles:
1. Edit the `<style scoped>` section in the relevant `.vue` file
2. No Tailwind CSS is used — all styles are custom

## Deployment

### Requirements
- PHP 8.3+
- MySQL 8+ or SQLite
- Web server (Apache/Nginx)
- SSL certificate (recommended)

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set strong `APP_KEY`
- [ ] Configure database credentials
- [ ] Set `SESSION_SECURE_COOKIE=true`
- [ ] Configure mail settings
- [ ] Set up queue worker (optional)
- [ ] Configure cron for scheduled tasks
- [ ] Run `npm run build`
- [ ] Set proper file permissions

### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/elenians/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## License

This project is open-source software licensed under the MIT license.

## Credits

Built with:
- [Laravel](https://laravel.com)
- [Vue.js](https://vuejs.org)
- [Inertia.js](https://inertiajs.com)
- [Inter Font](https://rsms.me/inter/)

---

**Elenians Forum** — Anonymous community discussions made simple.
