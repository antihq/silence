# AGENTS.md

Guidelines for agentic coding agents working in this repository.

## Project Overview

This is a **Laravel 12** application with **Livewire 4** for reactive components, **Tailwind CSS 4** for styling, and **Vite 7** for asset bundling.

## Development Commands

### Start Development Environment
```bash
composer dev
```
Runs concurrently: PHP server, queue listener, pail logs, and Vite dev server.

### Frontend Assets
```bash
npm run dev      # Start Vite dev server with hot reload
npm run build    # Build production assets
```

### Database
```bash
php artisan migrate              # Run migrations
php artisan migrate --force      # Force migrations in production
php artisan db:seed              # Run seeders
```

## Testing

### Run All Tests
```bash
./vendor/bin/pest
# or
composer test
```
Note: `composer test` also runs lint:check before tests.

### Run Single Test File
```bash
./vendor/bin/pest tests/Feature/ExampleTest.php
./vendor/bin/pest tests/Unit/ExampleTest.php
```

### Run Tests by Filter
```bash
./vendor/bin/pest --filter "returns a successful response"
```

### Run Specific Test Suite
```bash
./vendor/bin/pest --testsuite=Feature
./vendor/bin/pest --testsuite=Unit
```

### Test Environment
- Tests use in-memory SQLite database (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`)
- Feature tests automatically use `RefreshDatabase` trait (configured in `tests/Pest.php`)
- Test configuration is in `phpunit.xml`

## Linting & Formatting

### PHP (Laravel Pint)
```bash
composer lint          # Auto-fix code style issues
composer lint:check    # Check without modifying (CI mode)
```

Pint is configured with the `laravel` preset (see `pint.json`). Always run `composer lint` after modifying PHP files.

### When to Run Linting
- After making changes to PHP files
- Before committing (CI will reject non-compliant code)
- Run `composer lint:check` to preview changes without applying

## PHP Code Style

### Imports
- Group imports by namespace at the top of the file
- Import classes rather than using FQCNs
- Order: framework classes first, then application classes

```php
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\RelatedModel;
```

### Naming Conventions
- **Classes**: PascalCase (`UserFactory`, `CreateUsersTable`)
- **Methods**: camelCase (`initials()`, `configureDefaults()`)
- **Properties**: camelCase or snake_case for Eloquent attributes
- **Constants**: UPPER_SNAKE_CASE
- **Files**: Match class name exactly

### Type Declarations
- Always declare return types on methods
- Use union types and nullable types where appropriate
- Use PHPDoc for complex types and generics

```php
public function definition(): array
protected function casts(): array
protected static ?string $password;
```

### PHPDoc
- Add PHPDoc blocks for class-level documentation
- Document method parameters and return types for complex methods
- Use `@param`, `@return`, `@var` annotations

```php
/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
```

### Anonymous Classes
- Use anonymous classes for single-use migrations:

```php
return new class extends Migration
{
    public function up(): void
    {
        // ...
    }
};
```

## Testing Guidelines

### Pest Syntax
Use Pest's fluent syntax for tests:

```php
test('returns a successful response', function () {
    $response = $this->get('/');
    $response->assertOk();
});

test('that true is true', function () {
    expect(true)->toBeTrue();
});
```

### Feature Tests
- Place in `tests/Feature/`
- Test HTTP endpoints, routes, and integration points
- Automatically use `RefreshDatabase`

### Unit Tests
- Place in `tests/Unit/`
- Test isolated units of logic
- Do not use database by default

### Custom Expectations
Extend Pest expectations in `tests/Pest.php`:

```php
expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});
```

## Frontend Guidelines

### Tailwind CSS 4
- Use `@import 'tailwindcss'` in CSS entry point
- Use `@source` directives to scan view files:

```css
@import 'tailwindcss';
@source '../views';
@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
```

### Vite Configuration
- Entry points: `resources/css/app.css`, `resources/js/app.js`
- Use `@vite()` directive in Blade templates

### Blade Templates
- Store in `resources/views/`
- Use Blade directives for PHP logic
- Use Tailwind classes for styling

## Database

### Migrations
- Place in `database/migrations/`
- Use anonymous class syntax
- Always include `up()` and `down()` methods

### Factories
- Place in `database/factories/`
- Use `fake()` helper for generating data
- Define states as methods returning `$this->state()`

```php
public function unverified(): static
{
    return $this->state(fn (array $attributes) => [
        'email_verified_at' => null,
    ]);
}
```

### Seeders
- Place in `database/seeders/`
- Run with `php artisan db:seed`

## General Conventions

### File Formatting
- Indentation: 4 spaces
- Encoding: UTF-8
- Line endings: LF
- Insert final newline
- Trim trailing whitespace (except in markdown)

### YAML Files
- Use 2-space indentation

### Git Workflow
- Main branches: `develop`, `main`, `master`, `workos`
- CI runs on push and PR to main branches

### Error Handling
- Use Laravel's exception handling
- Return appropriate HTTP status codes
- Log errors using Laravel's logging facilities

## Quick Reference

| Task | Command |
|------|---------|
| Start dev environment | `composer dev` |
| Build assets | `npm run build` |
| Run all tests | `./vendor/bin/pest` |
| Run single test | `./vendor/bin/pest path/to/Test.php` |
| Run tests by name | `./vendor/bin/pest --filter "name"` |
| Fix code style | `composer lint` |
| Check code style | `composer lint:check` |
| Run migrations | `php artisan migrate` |
| Fresh migrate | `php artisan migrate:fresh --seed` |
