# Barber Shop Management System

A comprehensive barber shop management application built with Laravel 11 and Vue 3, featuring appointment booking, user management, and administrative controls.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database](#database)
- [User Roles](#user-roles)
- [Features in Detail](#features-in-detail)
- [API Routes](#api-routes)
- [Frontend Architecture](#frontend-architecture)
- [Testing](#testing)
- [Development](#development)

## Overview

This is a full-featured barber shop management system that allows customers to book appointments, barbers to manage their schedules, and administrators to oversee the entire operation. The application uses a modern tech stack with Laravel 11 on the backend and Vue 3 with Inertia.js on the frontend.

### Project Inspiration

This project was inspired by an Upwork project specification. The original project requirements served as the foundation for building this comprehensive barber shop management system with modern web technologies and best practices.

**Original Project Reference**: [Upwork Job Details](https://www.upwork.com/nx/search/jobs/details/~021997413734256741394?q=laravel&page=1&per_page=50&pageTitle=Job%20Details&_modalInfo=%5B%7B%22navType%22%3A%22slider%22,%22title%22%3A%22Job%20Details%22,%22modalId%22%3A%221765101136428%22%7D%5D&is_sts_vector_search_result=null)

## Features

### Public Features
- **Landing Page**: Beautiful, responsive landing page with hero section, services showcase, barber profiles, and contact information
- **Service Display**: Dynamic service listings with images, descriptions, and pricing
- **Barber Profiles**: Public display of available barbers

### Customer Features
- **User Registration & Authentication**: Secure user registration and login system
- **Appointment Booking**: Book appointments with preferred barbers and time slots
- **Available Time Slots**: Real-time availability checking for barbers
- **Dashboard**: View upcoming appointments, appointment history, and statistics
- **Profile Management**: Update personal information and manage account settings
- **Two-Factor Authentication**: Enhanced security with 2FA support

### Barber Features
- **Barber Dashboard**: View today's appointments and upcoming schedule
- **Appointment Management**: Create, update, and cancel appointments
- **Appointment Status Management**: Update appointment status (pending, confirmed, completed, cancelled)
- **Statistics**: View appointment statistics and completion rates
- **Customer Management**: Access customer information for appointments

### Admin Features
- **Admin Dashboard**: Comprehensive overview with statistics and charts
- **User Management**: View and manage all users (customers, barbers, admins)
- **Appointment Management**: View and manage all appointments across all barbers
- **Settings Management**: Configure hero section and footer settings
- **Analytics**: View appointment statistics by status, barber, and date
- **Service Management**: Manage services (via database seeders)

## Technology Stack

### Backend
- **Laravel 11**: PHP framework with modern features
- **Laravel Fortify**: Authentication scaffolding with 2FA support
- **Inertia.js**: Server-side routing for SPA-like experience
- **SQLite**: Database (can be configured for MySQL/PostgreSQL)

### Frontend
- **Vue 3**: Progressive JavaScript framework
- **Inertia.js Vue 3**: Vue adapter for Inertia
- **Tailwind CSS 4**: Utility-first CSS framework
- **Reka UI**: Vue component library
- **Chart.js**: Data visualization for dashboards
- **VueUse**: Composition utilities
- **Lucide Vue Next**: Icon library

### Development Tools
- **Vite**: Next-generation frontend build tool
- **TypeScript**: Type-safe JavaScript
- **Pest PHP**: Modern PHP testing framework
- **Laravel Pint**: Code style fixer
- **ESLint**: JavaScript linting
- **Prettier**: Code formatting

## Project Structure

```
barber-shop/
├── app/
│   ├── Actions/Fortify/          # Fortify authentication actions
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # Admin controllers
│   │   │   ├── Barber/           # Barber controllers
│   │   │   ├── Settings/         # User settings controllers
│   │   │   ├── BookingController.php
│   │   │   └── DashboardController.php
│   │   ├── Middleware/           # Custom middleware
│   │   └── Requests/             # Form request validation
│   ├── Models/                   # Eloquent models
│   └── Providers/                # Service providers
├── database/
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── resources/
│   ├── js/
│   │   ├── components/           # Vue components
│   │   ├── layouts/              # Inertia layouts
│   │   ├── pages/                # Inertia pages
│   │   └── routes/               # Wayfinder route definitions
│   └── views/                    # Blade templates
│       ├── layouts/              # Blade layouts
│       └── partials/landing/     # Landing page partials
├── routes/
│   ├── admin.php                 # Admin routes
│   ├── barber.php                # Barber routes
│   ├── settings.php              # Settings routes
│   └── web.php                   # Main web routes
└── tests/                        # Pest test files
```

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- SQLite (or MySQL/PostgreSQL)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd barber-shop
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   ```bash
   # For SQLite (default)
   touch database/database.sqlite
   
   # Or configure MySQL/PostgreSQL in .env
   php artisan migrate
   php artisan db:seed
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Start development server**
   ```bash
   # Using Laravel Herd (recommended)
   # Project will be available at http://barber-shop.test
   
   # Or using artisan serve
   php artisan serve
   npm run dev
   ```

## Configuration

### Environment Variables

Key environment variables in `.env`:

```env
APP_NAME="Barber Shop"
APP_URL=http://barber-shop.test

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

FORTIFY_FEATURES=registration,login,emailVerification,twoFactorAuthentication
```

### Fortify Configuration

The application uses Laravel Fortify for authentication. Key features enabled:
- User registration
- Email verification
- Two-factor authentication
- Password reset
- Username field set to `phone` (can login with phone or email)

### Inertia Configuration

Inertia.js is configured to use Vue 3 with server-side rendering (SSR) support. The configuration is in `config/inertia.php`.

## Database

### Database Schema

#### Users Table
- `id`: Primary key
- `name`: User's full name
- `email`: Email address (unique)
- `phone`: Phone number (unique, used for login)
- `password`: Hashed password
- `role`: Enum ('user', 'barber', 'admin')
- `two_factor_secret`: Encrypted 2FA secret
- `two_factor_recovery_codes`: Encrypted recovery codes
- `two_factor_confirmed_at`: 2FA confirmation timestamp
- `email_verified_at`: Email verification timestamp
- `timestamps`: Created/updated timestamps

#### Appointments Table
- `id`: Primary key
- `user_id`: Foreign key to users (customer)
- `barber_id`: Foreign key to users (barber)
- `appointment_date`: Date of appointment
- `time_slot`: Time slot (format: HH:MM)
- `service`: Service name/description
- `notes`: Additional notes
- `status`: Enum ('pending', 'confirmed', 'completed', 'cancelled')
- `timestamps`: Created/updated timestamps
- Index on `(barber_id, appointment_date, time_slot)` for performance

#### Services Table
- `id`: Primary key
- `name`: Service name
- `description`: Service description
- `price`: Decimal price
- `image_url`: Service image URL
- `duration`: Duration in minutes
- `sort_order`: Display order
- `is_active`: Boolean active status
- `timestamps`: Created/updated timestamps

#### Settings Table
- `id`: Primary key
- `key`: Setting key (unique)
- `value`: Setting value
- `group`: Setting group ('hero', 'footer', etc.)
- `type`: Input type ('text', 'textarea', etc.)
- `description`: Setting description
- `timestamps`: Created/updated timestamps

### Database Seeders

The application includes seeders for:
- **UserSeeder**: Creates default admin, barber, and user accounts
- **ServiceSeeder**: Seeds default services (Haircut, Beard Trim, Full Groom)
- **SettingsSeeder**: Seeds hero and footer settings

Run seeders:
```bash
php artisan db:seed
```

## User Roles

### User (Customer)
- Can register and login
- Can book appointments
- Can view their own appointments
- Can manage their profile and settings
- Access: `/dashboard`, `/book`, `/settings/*`

### Barber
- All user permissions
- Can view their own appointments
- Can create, update, and cancel appointments for customers
- Can manage appointment statuses
- Access: `/barber/dashboard`, `/admin/*` (limited)

### Admin
- All barber permissions
- Can view all users
- Can view all appointments
- Can manage settings (hero, footer)
- Full system access
- Access: `/admin/*`, `/barber/*`, `/dashboard`

### Middleware

- `EnsureUserIsAdminOrBarber`: Protects admin and barber routes
- Applied to routes in `routes/admin.php` and `routes/barber.php`

## Features in Detail

### Landing Page

The landing page (`/`) is built with Blade templates and includes:

- **Hero Section**: Configurable heading, description, and CTA button
- **Barber Section**: Displays available barbers with their contact information
- **Services Section**: Shows active services with images, descriptions, and pricing
- **Contact Section**: Contact form and business information
- **Footer**: Configurable footer with business hours, contact info, and social links

All content is dynamically loaded from the database via the `Setting` model.

### Appointment Booking System

#### Booking Flow
1. User selects a barber
2. User selects a date (must be today or future)
3. System fetches available time slots for that barber and date
4. User selects a time slot
5. User optionally adds service and notes
6. Appointment is created with 'pending' status

#### Time Slot Management
- Business hours: 9:00 AM to 6:00 PM
- 30-minute intervals
- Slots are checked against existing appointments
- Only 'pending' and 'confirmed' appointments block slots
- Real-time availability checking via AJAX endpoint

#### Appointment Statuses
- **pending**: Newly created, awaiting confirmation
- **confirmed**: Confirmed by barber or system
- **completed**: Service completed
- **cancelled**: Appointment cancelled

### Dashboard System

#### User Dashboard
- Upcoming appointments (next 5)
- Total appointments count
- Upcoming appointments count
- Completed appointments count

#### Barber Dashboard
- Today's appointments list
- Upcoming appointments count
- Today's appointments count
- Total appointments count
- Completion statistics
- Chart visualization of appointment statuses
- Ability to create, update, and delete appointments

#### Admin Dashboard
- Total users count
- Total barbers count
- Total appointments count
- Today's appointments count
- Recent appointments list
- Chart: Appointments by status
- Chart: Appointments by barber
- Chart: Appointments over last 7 days

### Settings Management

#### Hero Settings
- `hero_heading`: Main heading text
- `hero_heading_highlight`: Highlighted text
- `hero_description`: Description text
- `hero_button_text`: CTA button text
- `hero_button_link`: CTA button link

#### Footer Settings
- `footer_tagline`: Footer description
- `footer_address`: Business address
- `footer_phone`: Contact phone
- `footer_email`: Contact email
- `footer_facebook`: Facebook URL
- `footer_instagram`: Instagram URL
- `footer_twitter`: Twitter URL
- `footer_hours_monday_friday`: Business hours (Mon-Fri)
- `footer_hours_saturday`: Saturday hours
- `footer_hours_sunday`: Sunday hours
- `footer_copyright`: Copyright text
- `footer_privacy_link`: Privacy policy link
- `footer_terms_link`: Terms of service link

Settings are managed through the admin panel at `/admin/settings`.

### Authentication & Security

#### Laravel Fortify Features
- User registration with email verification
- Login with email or phone number
- Password reset functionality
- Two-factor authentication (2FA)
- Session management

#### Two-Factor Authentication
- QR code generation for authenticator apps
- Recovery codes generation
- Backup codes for account recovery
- Configured in `/settings/two-factor`

#### User Profile Management
- Update name, email, phone
- Change password
- Delete account
- Manage 2FA settings
- Available at `/settings/profile` and `/settings/password`

### Service Management

Services are managed through the database. Each service has:
- Name and description
- Price (decimal)
- Image URL
- Duration (minutes)
- Sort order for display
- Active/inactive status

Services are displayed on the landing page and can be selected during booking.

## API Routes

### Public Routes
- `GET /`: Landing page
- `GET /login`: Login page
- `GET /register`: Registration page
- `POST /register`: Register new user
- `POST /login`: Authenticate user
- `POST /logout`: Logout user

### Authenticated Routes
- `GET /dashboard`: User dashboard
- `GET /book`: Booking page
- `POST /book`: Create appointment
- `GET /book/available-slots`: Get available time slots (AJAX)
- `GET /settings/profile`: Profile settings
- `PATCH /settings/profile`: Update profile
- `DELETE /settings/profile`: Delete account
- `GET /settings/password`: Password settings
- `PUT /settings/password`: Update password
- `GET /settings/two-factor`: 2FA settings

### Barber Routes
- `GET /barber/dashboard`: Barber dashboard
- `POST /barber/appointments`: Create appointment
- `PUT /barber/appointments/{id}`: Update appointment
- `DELETE /barber/appointments/{id}`: Delete appointment

### Admin Routes
- `GET /admin/users`: User management
- `GET /admin/appointments`: All appointments
- `GET /admin/settings`: Settings page
- `POST /admin/settings`: Update settings

## Frontend Architecture

### Inertia.js Setup
- Server-side routing with SPA-like experience
- No API layer needed - direct data passing
- Shared layouts and components
- Form handling with validation

### Vue 3 Components
- Composition API used throughout
- TypeScript support
- Reusable components in `resources/js/components/`
- Page components in `resources/js/pages/`
- Layout components in `resources/js/layouts/`

### Styling
- Tailwind CSS 4 for utility-first styling
- Reka UI components for consistent design
- Responsive design for mobile and desktop
- Custom CSS in `resources/css/app.css`

### State Management
- Inertia.js handles page state
- VueUse composables for reactive utilities
- No Vuex/Pinia needed (Inertia handles state)

### Routing
- Wayfinder for type-safe route generation
- Routes defined in `resources/js/routes/`
- Server-side route definitions in `routes/`

## Testing

The project uses Pest PHP for testing. Test files are located in `tests/`.

### Running Tests
```bash
php artisan test
```

### Test Structure
- `tests/Feature/Auth/`: Authentication tests
- `tests/Feature/Settings/`: Settings tests
- `tests/Feature/DashboardTest.php`: Dashboard tests
- `tests/Unit/`: Unit tests

## Development

### Development Commands

```bash
# Start development server (Laravel + Vite)
composer dev

# Start with SSR
composer dev:ssr

# Run tests
composer test

# Code formatting (PHP)
./vendor/bin/pint

# Code formatting (JavaScript)
npm run format

# Linting (JavaScript)
npm run lint

# Build for production
npm run build
```

### Code Style
- PHP: Laravel Pint (PSR-12)
- JavaScript: ESLint + Prettier
- TypeScript: Strict mode enabled

### Database Migrations
```bash
# Create migration
php artisan make:migration create_example_table

# Run migrations
php artisan migrate

# Rollback
php artisan migrate:rollback
```

### Creating Seeders
```bash
php artisan make:seeder ExampleSeeder
```

## Additional Notes

### Local Development
The project is configured for Laravel Herd. The main URL is `http://barber-shop.test` (based on folder name).

### Production Considerations
- Configure proper database (MySQL/PostgreSQL)
- Set up email service for verification emails
- Configure queue workers for background jobs
- Set up proper file storage for service images
- Enable HTTPS
- Configure proper session driver
- Set up caching (Redis recommended)

### Future Enhancements
Potential features to add:
- Email notifications for appointments
- SMS notifications
- Calendar integration
- Payment processing
- Service categories
- Barber availability schedules
- Recurring appointments
- Customer reviews and ratings
- Appointment reminders

---

Built with ❤️ using Laravel 11 and Vue 3

