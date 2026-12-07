# Vizit Hotel & Suites

Official web platform, digital catalog, and content management system for **Vizit Hotel & Suites** (Benin City, Edo State, Nigeria), built with Laravel 12 and Tailwind CSS.

![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-Modern_UI-38bdf8.svg)

## Features

### Public Website & Luxury UI
- **Dynamic 5-Star Navigation**: Header menu, dropdown submenus, and CTA button managed directly from Admin Site Settings (`header_menu`), with a synchronized mobile accordion drawer.
- **Light & Dark Mode**: Instant theme switching with zero flash of unstyled content.
- **Custom Page Loader & Transitions**: Admin-configurable loader graphic, reveal color, and smooth page transitions.
- **VIP Concierge Hotline Modal**: Quick-call, copy-to-clipboard, and WhatsApp concierge modal across desktop and mobile.
- **Full Hotel Showcase**: Home, Suites & Rooms, Dining & Lounge, Amenities & Services, Gallery, Explore, About Us, Contact, Search Availability, and Terms & Conditions.

### Digital QR Catalog (`/catalog`)
- **Rooms, Food & Drinks**: Dedicated mobile-friendly catalog views with QR code generation (`/catalog/qrcode`).
- **Admin-Controlled Catalog Settings**: Customizable header, footer, layout, and currency settings from `/admin/catalog-settings`.
- **Fallback Iconography**: Styled food and drink icons when menu item images are not uploaded.

### Admin CMS (`/admin`)
- **Clean White Admin Theme**: Consistent white-surface (`#ffffff` / `#f8fafc`) dashboard and sidebar across all admin modules.
- **Full Page Editors**: Edit content, section visibility, drag-and-drop section ordering, per-page styles, and SEO metadata for every public page.
- **Hospitality Management**: Manage room types, room gallery, food menu, bar/drinks menu, gallery images, subscribers, theme settings, and site settings.

## Requirements

- PHP >= 8.2
- MySQL 5.7+ / MariaDB (or SQLite for local development)
- Composer 2.x
- Node.js 18+ (for asset bundling)
- Required PHP extensions: BCMath, Ctype, Fileinfo, GD, JSON, Mbstring, OpenSSL, PDO, XML

## Local Setup

```bash
# Install PHP dependencies
composer install

# Copy environment configuration
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database credentials in .env, then run migrations
php artisan migrate

# Create storage symlink for uploaded media
php artisan storage:link

# Install frontend dependencies & build assets (if needed)
npm install && npm run build

# Start local development server
php artisan serve
```

## Production / cPanel Deployment

When deploying UI or controller updates to an existing live server:

1. Pull or upload the updated `app/`, `resources/`, `routes/`, and any new files in `database/migrations/`.
2. Do **not** overwrite `.env` or `storage/` on the live server.
3. Clear cached views and configuration:

```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
```

## Project Structure

```text
├── app/
│   ├── Helpers/              # Image & view helpers
│   ├── Http/Controllers/     # Public, Catalog, and Admin controllers
│   └── Models/               # Eloquent models & page settings
├── config/                   # Laravel configuration
├── database/
│   ├── migrations/           # Database schema migrations
│   └── seeders/              # Database seeders
├── public/                   # Public entry point & assets
├── resources/
│   ├── views/                # Blade templates (public, catalog, admin)
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript
└── routes/                   # Web & console routes
```

## Security

- CSRF protection on all forms
- Role-based access control via Spatie Laravel Permission
- Bcrypt password hashing & rate-limited authentication
- Encrypted session handling & input validation
