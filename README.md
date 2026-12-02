<div align="center">

# Web Hosting Service System

**University senior project · Shared hosting management**

![Web Hosting product cover](assets/readme/cover.svg)

![PHP](https://img.shields.io/badge/PHP-Backend-777bb4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479a1?logo=mysql)
![Apache](https://img.shields.io/badge/Apache-Web_Server-d22128?logo=apache)

</div>

## Overview

University senior project for managing shared web hosting accounts, user files, domain provisioning, and renewal reminders — backed by PHP, MySQL, Apache, and Webmin/Virtualmin.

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
