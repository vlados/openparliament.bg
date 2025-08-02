# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview
OpenParliament.bg - A Laravel 12.x application for Bulgarian Parliament transparency, built with Livewire for reactive components and TailwindCSS for styling.

## Technology Stack
- **Backend**: Laravel 12.21.0, PHP 8.2+
- **Frontend**: Livewire Volt, Livewire Flux UI, TailwindCSS 4.x, Vite
- **Database**: SQLite (dev), supports MySQL/PostgreSQL (production)
- **Testing**: Pest PHP
- **Code Style**: Laravel Pint

## Essential Commands

### Development
```bash
# Start full development environment (server, queue, logs, vite)
composer dev

# Or start individual services
php artisan serve      # Start development server
npm run dev           # Start Vite dev server
php artisan queue:work # Process queue jobs
php artisan pail      # Watch logs
```

### Testing
```bash
# Run all tests
composer test
# or
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthenticationTest.php

# Run with coverage
php artisan test --coverage
```

### Database
```bash
# Run migrations
php artisan migrate

# Fresh migration with seeds
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_table_name
```

### Code Quality
```bash
# Format code with Laravel Pint
./vendor/bin/pint

# Run with specific preset
./vendor/bin/pint --preset laravel
```

### Build Assets
```bash
# Development build with hot reload
npm run dev

# Production build
npm run build
```

## Architecture

### Directory Structure
- `app/Livewire/` - Livewire components for reactive UI
- `app/Models/` - Eloquent models
- `resources/views/` - Blade templates and Livewire views
- `routes/web.php` - Web routes using Volt for Livewire pages
- `database/migrations/` - Database schema migrations
- `tests/Feature/` - Feature tests using Pest
- `tests/Unit/` - Unit tests

### Key Patterns
1. **Authentication**: Complete auth system with Livewire components (login, register, password reset, email verification)
2. **Livewire Components**: Located in `app/Livewire/` with corresponding views in `resources/views/livewire/`
3. **Volt Pages**: Single-file Livewire components in `resources/views/livewire/pages/`
4. **Flux UI Components**: Pre-built UI components from Livewire Flux for consistent design

### Database Configuration
- Development uses SQLite (`database/database.sqlite`)
- Sessions, cache, and queue jobs stored in database
- Test environment uses in-memory SQLite

### Testing Approach
- Uses Pest PHP testing framework
- Feature tests use `RefreshDatabase` trait
- Livewire components tested with `Livewire::test()`
- Authentication flows fully tested

## Development Workflow

### Creating New Features
1. Create Livewire component: `php artisan make:livewire ComponentName`
2. Or create Volt page: `php artisan make:volt page-name`
3. Add routes in `routes/web.php`
4. Write Pest tests in `tests/Feature/`

### Working with Livewire
- Components use wire:model for two-way binding
- Actions use wire:click or wire:submit
- Validation happens in component classes
- Use Flux UI components for consistent styling

### Database Changes
1. Create migration: `php artisan make:migration description`
2. Define schema in migration file
3. Run `php artisan migrate`
4. Create/update models in `app/Models/`
5. Update tests to cover new functionality

## Important Notes
- Environment configuration in `.env` (copy from `.env.example`)
- Vite config handles hot reload and TailwindCSS compilation
- Queue jobs run synchronously in development (QUEUE_CONNECTION=sync)
- Email uses log driver in development (check `storage/logs/`)