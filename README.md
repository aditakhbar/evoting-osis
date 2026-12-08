# OSIS E-Voting System (`evoting-osis`)

Web-based student council (OSIS) election and e-voting application built with Laravel 12 and Filament 4.

## Tech Stack

- **Backend:** PHP `^8.2`, Laravel `^12.0`
- **Admin Panel:** Filament `4.0`
- **Frontend:** Tailwind CSS `^4.0.0`, Vite `^7.0.7`

## Features

- Candidate and voter management via Filament admin panel
- Secure voting workflow (one vote per eligible student)
- Real-time vote tallying and election results

## Project Structure

```text
/
├── app/                 # Models, controllers & Filament resources
├── config/              # Application configuration files
├── database/            # Migrations, seeders & factories
├── public/              # Public entry point & compiled assets
├── resources/           # Blade views, CSS & JS sources
├── routes/              # Web & console routes
├── tests/               # Feature & unit tests
├── composer.json
└── package.json
```

## Getting Started

### Prerequisites

- **PHP** `>= 8.2` & **Composer**
- **Node.js** & **npm**
- Database (MySQL / MariaDB / SQLite)

### Quick Setup

```sh
git clone https://github.com/aditakhbar/evoting-osis.git
cd evoting-osis
composer setup
```

`composer setup` automatically installs PHP & Node dependencies, copies `.env.example` to `.env`, generates the application key, runs database migrations, and builds frontend assets.

### Local Development

```sh
composer dev
```

This runs the Laravel server, queue worker, log tail (`pail`), and Vite dev server concurrently.

## Testing

```sh
composer test
```

## Contact

- **Developer:** Adit Akhbar
- **GitHub:** [github.com/aditakhbar](https://github.com/aditakhbar)
