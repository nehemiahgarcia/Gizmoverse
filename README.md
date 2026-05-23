# Gizmoverse

Gizmoverse is a beginner PHP and MySQL tech blog website. It was built as a school-style web project with public blog pages, post categories, user sign up/sign in, and a basic dashboard for managing posts and users.

This is a learning project, not a production-ready CMS. The goal was to practice server-side PHP, MySQL database queries, page routing, forms, sessions, file uploads, and responsive page styling.

## Features

- Public home page with featured and recent posts
- Blog listing with search and pagination
- Category-based post browsing
- Single post page
- User registration and login
- Password hashing with PHP `password_hash`
- Session-based dashboard access
- Add, edit, and delete posts
- Basic user management pages
- Thumbnail and avatar upload handling
- Responsive layout using custom CSS and small JavaScript interactions

## Tech Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP, MAMP, or a local PHP/MySQL setup

## What I Practiced

- Connecting PHP pages to a MySQL database
- Writing SQL queries with `mysqli`
- Handling user sessions
- Creating CRUD pages for blog posts
- Working with forms and file uploads
- Organizing reusable includes for database, sessions, and avatars
- Building a simple responsive blog layout

## Project Structure

```text
Gizmoverse/
├── includes/       # Database, session, and avatar helpers
├── images/         # Static images used by the site
├── postmedia/      # Sample post thumbnails
├── uploads/        # Runtime user uploads, ignored by git
├── database/       # Example database schema
├── index.php       # Home page
├── blog.php        # Blog listing page
├── dashboard.php   # Post management dashboard
└── styles.css      # Main stylesheet
```

## How to Run Locally

1. Start Apache and MySQL using XAMPP, MAMP, or another local PHP/MySQL setup.
2. Create the database using `database/schema.sql`.
3. Make sure the database name is `gizmoverse`.
4. Keep the default local database settings, or set these environment variables if needed:

```bash
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=gizmoverse
```

5. Place the project folder in your local web server folder, such as `htdocs` for XAMPP.
6. Open the site in the browser:

```text
http://localhost/Gizmoverse/index.php
```

## Notes

- Uploaded avatars are ignored by git so personal/local files are not committed.
- The database schema is included as a starter structure only. Add your own sample users and posts locally.
- Some pages are beginner-level and may still need cleanup before being used in a real deployment.
- Do not use this as a production app without improving validation, authorization, upload security, and error handling.

