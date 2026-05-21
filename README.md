# Subscriptions Paying

A personal and team-friendly web app for tracking recurring subscription payments—Netflix, cloud tools, gym memberships, and everything else you pay for on a schedule.

Built with Laravel and Livewire, it keeps platforms, payment history, receipts, and renewal dates in one place instead of scattered notes or spreadsheets.

---

## What is this project?

**Subscriptions Paying** helps you answer simple but important questions:

- What am I subscribed to, and on which platform?
- How much did I pay, and when is the next payment due?
- Who on the team made which subscription?
- How much are we spending per platform over time?

You create **platforms** (services you subscribe to), then log **subscriptions** with amounts, billing cycle (monthly, yearly, one-time), dates, and optional receipt attachments (images or PDFs). A dashboard summarizes spending, and you can export data to Excel for reporting or sharing.

---

## How does it benefit people?

| Audience                                     | Benefit                                                                                                          |
| -------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| **Individuals**                              | See total subscription spend, never lose track of renewal dates, and store receipts in one app.                  |
| **Households / small teams**                 | Assign subscriptions to different users and filter by person to understand who pays for what.                    |
| **Anyone with many SaaS tools**              | Organize platforms with logos and links, restore deleted platforms safely, and renew subscriptions in one click. |
| **People who want less friction signing in** | Optional **passkeys** (passwordless login) plus classic username/password.                                       |
| **Mobile users**                             | Responsive layouts with card views on small screens and full tables on desktop.                                  |

In short: fewer surprise charges, clearer visibility into recurring costs, and less admin work when subscriptions renew.

---

## Features

- **Platforms** — Name, logo, link; soft delete with restore
- **Subscriptions** — Amount (default MYR), billing cycle, subscribe/paid/next dates, attachments
- **Renewals** — “Next subscription” flow from an existing record
- **Dashboard** — Totals, spending by platform, daily trends (date-range filters)
- **Export** — Download filtered subscriptions as `.xlsx`
- **Auth** — Login with username or email; password reset; WebAuthn passkeys
- **Settings** — Profile, password & passkeys, light/dark/system theme
- **Attachments** — Image compression (WebP) and PDF optimization on upload

---

## Architecture

The app follows a **monolithic Laravel** structure: server-rendered UI with **Livewire** full-page components (no separate SPA). Business logic lives in PHP; the browser handles theme, passkeys, and light interactivity via Alpine.js (included with Flux).

```mermaid
flowchart TB
    subgraph Client
        Browser[Browser]
        Vite[Vite assets]
        Alpine[Alpine.js / theme.js / passkeys.js]
    end

    subgraph Laravel
        Routes[Routes web.php / settings.php]
        Fortify[Laravel Fortify]
        Livewire[Livewire 4 pages]
        Services[Services layer]
        Models[Eloquent models]
        DB[(SQLite / DB)]
    end

    Browser --> Routes
    Routes --> Fortify
    Routes --> Livewire
    Livewire --> Services
    Livewire --> Models
    Services --> Models
    Models --> DB
    Vite --> Browser
    Alpine --> Browser
    Fortify --> Models
```

### Layers

| Layer                  | Responsibility                                                  |
| ---------------------- | --------------------------------------------------------------- |
| **Routes**             | HTTP entry; auth middleware; maps URLs to Livewire pages        |
| **Livewire**           | UI state, forms, modals, pagination, file uploads               |
| **Services**           | `SubscriptionDashboard` (stats), `SubscriptionExporter` (Excel) |
| **Support**            | `SubscriptionRenewal`, `Money` helpers                          |
| **Models**             | `User`, `Platform`, `Subscription` (+ enums, concerns)          |
| **Fortify / Passkeys** | Authentication, 2FA-ready stack, WebAuthn registration & login  |

### Main domain model

```
User
 └── Subscription (many)
        └── Platform (belongs to, with soft deletes)
```

- Each subscription belongs to a **user** and a **platform**.
- **SubscribeConcurrency** enum: `monthly`, `yearly`, `onetime`.
- Attachments stored on the `public` disk.

### Key routes

| Path                   | Purpose                                |
| ---------------------- | -------------------------------------- |
| `/subscriptions`       | List, filter, create, renew, export    |
| `/subscriptions/{id}`  | Subscription detail                    |
| `/platforms`           | Manage platforms                       |
| `/platforms/{id}`      | Platform detail + recent subscriptions |
| `/settings/profile`    | Name, username, email                  |
| `/settings/security`   | Password & passkeys                    |
| `/settings/appearance` | Theme preference                       |

---

## Tech stack

### Backend

| Technology       | Version | Role                                     |
| ---------------- | ------- | ---------------------------------------- |
| PHP              | 8.4     | Runtime                                  |
| Laravel          | 13      | Framework, routing, Eloquent, queues     |
| Laravel Fortify  | 1.x     | Auth (login, reset password, passkeys)   |
| Laravel Passkeys | 0.2.x   | WebAuthn / passkey support (via Fortify) |
| Livewire         | 4       | Reactive full-page UI                    |
| Pest             | 4       | Testing                                  |
| PHPSpreadsheet   | 5.x     | Excel export                             |

### Frontend

| Technology          | Version    | Role                                          |
| ------------------- | ---------- | --------------------------------------------- |
| Livewire Flux       | 2.x        | UI components (forms, modals, tables, toasts) |
| Tailwind CSS        | 4.x        | Styling                                       |
| Vite                | 8.x        | Asset bundling                                |
| Alpine.js           | (via Flux) | Theme toggle, passkey registration UI         |
| `@laravel/passkeys` | 0.2.x      | Client-side WebAuthn helpers                  |

### Tooling & local dev

| Tool                  | Role                                            |
| --------------------- | ----------------------------------------------- |
| Laravel Herd          | Local `.test` site + PHP                        |
| Laravel Pint          | Code style                                      |
| Laravel Pail          | Log tailing                                     |
| Composer `dev` script | Concurrently runs server, queue, logs, and Vite |

### Database

- Default: **SQLite** (see `.env`)
- Migrations for users, platforms, subscriptions, passkeys, cache, jobs

---

## Getting started

### Requirements

- PHP 8.3+
- Composer
- Node.js 18+ and npm
- [Laravel Herd](https://herd.laravel.com/) (recommended on macOS) or another PHP server

### Install

```bash
git clone <repository-url> subscriptions-paying
cd subscriptions-paying

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

npm install
npm run build
```

Or use the Composer setup script:

```bash
composer run setup
```

### Environment

Set your app URL (use **HTTPS** for passkeys on a `.test` domain):

```env
APP_URL=https://subscriptions-paying.test
APP_CURRENCY=MYR
APP_CURRENCY_SYMBOL=RM
```

With Herd, secure the site if needed:

```bash
herd secure subscriptions-paying
```

### Run locally

```bash
# All services (server, queue, logs, Vite)
composer run dev

# Or separately
npm run dev
```

Open **https://subscriptions-paying.test** (or your configured `APP_URL`).

### Tests

```bash
php artisan test --compact
```

---

## Project structure (high level)

```
app/
├── Livewire/          # Subscriptions, Platforms, Settings pages
├── Models/            # User, Platform, Subscription
├── Services/          # Dashboard stats, Excel export
├── Support/           # Renewal rules, money formatting
├── Enums/             # Billing cycle, theme preference
└── Actions/Fortify/   # User creation, password reset

resources/
├── views/
│   ├── livewire/      # Page templates
│   └── components/    # Reusable Blade / Flux UI
├── js/                # app.js, theme.js, passkeys.js
└── css/               # Tailwind entry

routes/
├── web.php            # Subscriptions & platforms
└── settings.php       # Profile, security, appearance
```

---

## License

MIT
