# KapItBangon — Laravel CMS & React Website

Complete database-driven Content Management System (CMS) integrated into the **KapItBangon** nonprofit website.

---

## Architecture Overview

- **Frontend:** React 19 + TypeScript + Vite (`frontend/`)
  - Warm cream, navy, coral-red, and gold design system.
  - Dynamic consumption of CMS pages, news, events, programs, gallery, settings, contact messaging, and Stripe donations.
  - Seamless fallback to default branding when backend is offline.
- **Backend:** Laravel 12 (`backend/`)
  - MySQL database (`kapitbangon_cms`).
  - RESTful API registered in `routes/api.php` with Laravel Sanctum authentication.
  - Server-side rich-text HTML purification (HTMLPurifier) preventing stored XSS.
  - Automated unique slug generation across pages, news, events, and programs.
  - Role-Based Access Control (RBAC) with Super Administrator, Administrator, and Content Editor roles.
- **CMS Dashboard:** Laravel Admin (`http://127.0.0.1:8000/admin`)
  - Blade views styled with the KapItBangon design system.
  - Rich text editor with formatting tools, image previews, and confirmation modals.
  - Full CRUD operations for Pages, News & Announcements, Events, Programs & Projects, Photo Gallery, General Website Settings, and Users & Roles.

---

## Prerequisites

1. **PHP 8.2+** (e.g. XAMPP PHP at `C:\xampp\php\php.exe`) with PDO MySQL, OpenSSL, and cURL extensions.
2. **Composer** (`composer`)
3. **MySQL / MariaDB** (e.g. XAMPP MySQL at port 3306)
4. **Node.js 20+** and **npm**

---

## 1. Backend Setup (Laravel)

Navigate to `backend/`:

```bash
cd backend
```

### Environment Configuration
Copy `.env.example` to `.env`:

```bash
copy .env.example .env
```

Ensure MySQL credentials in `backend/.env` match your local environment:

```env
APP_NAME="KapItBangon CMS"
APP_ENV=local
APP_KEY=base64:6/PD/QDbXt6077bQDVZBuYBzHGTaHwettXG+Kyzrg1M=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
FRONTEND_URL=http://localhost:5173

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kapitbangon_cms
DB_USERNAME=root
DB_PASSWORD=

# Optional Stripe & Mail configuration
STRIPE_SECRET_KEY=sk_test_replace_me
CONTACT_TO=mariondatu81@gmail.com
```

### Database Migration & Seeders
Run migrations and initial seeders:

```bash
php artisan migrate:fresh --seed
```

This creates:
- Roles (`super_admin`, `administrator`, `content_editor`) and permission matrix.
- Initial seed content (starter pages, news articles, events, programs, gallery SVG assets, and website settings).
- Two initial administrative accounts (see credentials below).

### Storage Link
Connect public upload storage:

```bash
php artisan storage:link
```

### Initial Administrator Accounts

| Account | Email | Password | Role |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@kapitbangon.org` | `KapItAdmin!2026` | Super Administrator (Full access) |
| **Content Editor**| `editor@kapitbangon.org`| `KapItEditor!2026`| Content Editor (Content management) |

To create or promote an administrator via CLI anytime:

```bash
php artisan cms:create-admin --name="Your Name" --email="your@email.com" --password="YourSecurePassword" --role=super_admin
```

### Run Laravel Server
Start the Laravel development server:

```bash
php artisan serve --port=8000
```

- **Admin CMS Dashboard:** [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)
- **API Base URL:** [http://127.0.0.1:8000/api](http://127.0.0.1:8000/api)

---

## 2. Frontend Setup (React)

Open a second terminal and navigate to `frontend/`:

```bash
cd frontend
```

### Environment Configuration
Verify `frontend/.env` points to the Laravel backend:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
VITE_STRIPE_PUBLISHABLE_KEY=pk_test_replace_me
```

### Install & Start Frontend

```bash
npm install
npm run dev
```

Open the public website at [http://localhost:5173](http://localhost:5173).

---

## 3. REST API Endpoint Reference (`routes/api.php`)

### Public Endpoints (Dynamic Content Consumption)
- `GET /api/health` — Backend, Stripe, and SMTP readiness status
- `GET /api/settings` — Organization branding, contact info, social links, footer
- `POST /api/contact` — Rate-limited email inquiry submission
- `POST /api/create-payment-intent` — Stripe PaymentIntent initialization
- `GET /api/pages` — Paginated list of published pages (`?search=`)
- `GET /api/pages/{slug}` — Single published page by slug
- `GET /api/news` — Paginated list of published news articles (`?search=`)
- `GET /api/news/{slug}` — Single published news article by slug
- `GET /api/events` — Published events (`?filter=upcoming|past`, `?search=`)
- `GET /api/events/{id}` — Single published event
- `GET /api/programs` — Published programs (`?status=active|planned|completed`, `?search=`)
- `GET /api/programs/{id}` — Single published program
- `GET /api/gallery` — Published gallery photos (`?category=`, `?search=`)

### Authentication & Token Management
- `POST /api/login` — Returns Sanctum bearer token and user permission matrix
- `POST /api/logout` *(auth:sanctum)* — Revokes bearer token
- `GET /api/user` *(auth:sanctum)* — Returns current authenticated user and permissions

### Protected Administrative Endpoints (`auth:sanctum` + RBAC)
- `GET /api/admin/dashboard` — System statistics (counts, recent content updates)
- `GET /api/admin/pages`, `POST /api/pages`, `PUT /api/pages/{id}`, `DELETE /api/pages/{id}`
- `GET /api/admin/news`, `POST /api/news`, `PUT /api/news/{id}`, `DELETE /api/news/{id}`
- `GET /api/admin/events`, `POST /api/events`, `PUT /api/events/{id}`, `DELETE /api/events/{id}`
- `GET /api/admin/programs`, `POST /api/programs`, `PUT /api/programs/{id}`, `DELETE /api/programs/{id}`
- `GET /api/admin/gallery`, `POST /api/gallery`, `PUT /api/gallery/{id}`, `DELETE /api/gallery/{id}`
- `PUT /api/settings` — Update organization branding, logo, contact, and social settings
- `GET /api/admin/users`, `POST /api/admin/users`, `PUT /api/admin/users/{id}`, `DELETE /api/admin/users/{id}`
- `GET /api/admin/roles`, `GET /api/admin/permissions`, `PUT /api/admin/roles/{id}`

---

## 4. Verification & Testing

To run the automated API integration test suite on the backend:

```bash
cd backend
php test_api_suite.php
```

All 14 test scenarios test:
- Public health & configuration endpoints
- Dynamic retrieval of published pages, news, events, programs, gallery, and settings
- Authentication failures vs. token generation
- RBAC authorization checks
- Content creation, immediate reflection on public GET endpoints, and cleanup.
