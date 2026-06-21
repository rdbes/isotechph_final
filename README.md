# ISOTECHPH CMS

The custom Content Management System (CMS) for the ISOTECHPH website is designed to provide secure, centralized control over the website's frontend content, incoming leads, and client feedback.

Access to the system is protected by a secure login portal requiring administrative credentials to authenticate users and establish encrypted sessions. Once authenticated, administrators navigate the platform using a structured menu system that features main links for top-level pages and expandable sub-navigation links for specific website subsections. The interface also includes a persistent right-hand sidebar dedicated to quick administrative actions, recent system activity logs, and snapshot metrics for immediate visibility.

Within the central workspace, the CMS provides full Create, Read, Update, and Delete (CRUD) functionality mapped directly to the main sections of the website. This allows administrators to seamlessly update text blocks, modify media, and adjust service descriptions without needing to alter the underlying codebase. Furthermore, the system incorporates dedicated communication and data modules, including a Message Center to capture, track, and manage all client inquiries submitted through the frontend contact page.

## Requirements

- PHP 8.2 or newer
- MySQL or MariaDB
- Composer
- PHP extensions: `mysqli`, `gd`, and `zlib`

## Tech Stack

Frontend
- HTML
- CSS  
- Javascript
- TailwindCSS
- Font Awesome
- Google Fonts

Backend
- PHP
- Composer

Utilities
- PHP Mailer
- Google Analytics
- Crisp Chat
- FPDF

Version Control and Deployment
- Git
- Github
- Digital Ocean

## Local Setup

1. Install the PHP dependencies:

   ```bash
   composer install
   ```

2. Create a MySQL database named `isotechph_cms`.

3. Import the database schema:

   ```bash
   mysql -u root -p isotechph_cms < cms/database/schema.sql
   ```

4. Create a `.env` file in the project root and configure the application:

   ```dotenv
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=isotechph_cms
   DB_USER=root
   DB_PASSWORD=
   DB_CHARSET=utf8mb4
   ```

5. Start the local PHP server:

   ```bash
   php -S localhost:8000
   ```

Open `http://localhost:8000` for the website or `http://localhost:8000/cms/login.php` for the CMS.

## Deployment

A DigitalOcean deployment connected to this GitHub repository is accessible at `https://isotechph-ygdlx.ondigitalocean.app/`.
