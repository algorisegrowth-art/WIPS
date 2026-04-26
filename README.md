# WIPS Project

This project is a web application built with the [Laravel 12](https://laravel.com) framework. The frontend is powered by [Tailwind CSS](https://tailwindcss.com/) for styling and [Alpine.js](https://alpinejs.dev/) for reactivity, with assets bundled using [Vite](https://vitejs.dev/).

## Tech Stack

- **Framework:** Laravel 12
- **Language:** PHP ^8.2
- **Frontend:** Tailwind CSS, Alpine.js
- **Asset Bundler:** Vite
- **Testing:** Pest PHP

## Prerequisites

Before setting up the project, make sure you have the following installed on your system:
- PHP >= 8.2
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) and npm (or yarn/pnpm)

## Installation & Setup

Follow these steps to set up the project locally:

1. **Install PHP Dependencies**
   ```bash
   composer install
   ```

2. **Install Frontend Dependencies**
   ```bash
   npm install
   ```

3. **Environment Setup**
   Copy the example `.env` file and configure your database and other services:
   ```bash
   cp .env.example .env
   ```
   *Make sure to update the database credentials in the `.env` file.*

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

## Development Server

You can start the local development server (which includes Laravel's server, Vite, and queue worker) using the predefined Composer script:

```bash
composer run dev
```

Alternatively, you can run the servers separately:
- **Backend:** `php artisan serve`
- **Frontend Assets:** `npm run dev`

## Testing

This project uses [Pest](https://pestphp.com/) for its test suite. To run the tests, execute:

```bash
composer run test
```
*(or simply run `php artisan test`)*
