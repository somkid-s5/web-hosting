<div align="center">

# Web Hosting Service System

**University senior project · Shared hosting management**

![Web Hosting product cover](assets/readme/cover.svg)

![PHP](https://img.shields.io/badge/PHP-Backend-777bb4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479a1?logo=mysql)
![Apache](https://img.shields.io/badge/Apache-Web_Server-d22128?logo=apache)

</div>

## Overview

A university capstone demonstrating shared hosting account administration, file handling, domain provisioning requests and renewal workflows. The current repository externalizes database, SMTP and Virtualmin credentials through environment configuration; it remains a historical academic project.

## Tech stack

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

## Product preview

![Historical application walkthrough](demo.gif)

The animated demo shows the historical application. Explore the user and administrator workflows in the source; this is an academic project, not a managed hosting service.

## Local development

1. Import `jeedhost.sql` into a local MySQL database (`jeedhost`).
2. Configure environment variables (see `.env.example`): `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`, and optionally `SMTP_USERNAME` / `SMTP_PASSWORD` and `VIRTUALMIN_*`.
3. Serve the repository root with Apache + PHP 8+ (or `php -S localhost:8080`).

Keep database, SMTP and Virtualmin credentials in environment variables; do not commit secrets or expose this historical application directly to the internet without a security review.

## Verification

Use an isolated PHP/MySQL development environment with synthetic accounts. Check registration, email configuration, hosting request and admin approval workflows. Actual Virtualmin provisioning requires a separately configured test server. Do not use real hosting credentials for demonstrations.
