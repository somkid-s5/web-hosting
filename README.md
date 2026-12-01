![Web Hosting Service System Demo](demo.gif)

# Web Hosting Service System

University senior project for managing shared web hosting accounts, user files, domain provisioning, and renewal reminders — backed by PHP, MySQL, Apache, and Webmin/Virtualmin.

## Tech Stack

- **Frontend:** HTML, CSS, Bootstrap, SweetAlert2
- **Backend:** PHP (PDO, PHPMailer)
- **Database & Infra:** MySQL (`jeedhost.sql`), Apache, Ubuntu Server, Webmin/Virtualmin

## Features

### Users
- Account registration with email verification & login
- Hosting package requests, file uploads, and usage tracking
- Profile management and automated renewal reminders

### Administrators
- User, hosting, and server management
- Approval workflows for renewals and hosting provisioning
- Administrator dashboard and search

## Local Setup

1. Import `jeedhost.sql` into a local MySQL database (`jeedhost`).
2. Configure environment variables (see `.env.example`): `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`, and optionally `SMTP_USERNAME` / `SMTP_PASSWORD` and `VIRTUALMIN_*`.
3. Serve the repository root with Apache + PHP 8+ (or `php -S localhost:8080`).
