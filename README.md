# PHP Guestbook - Improved

A modern, responsive PHP guestbook application with an enhanced UI and simplified deployment.

## Features

✨ **Modern UI**
- Beautiful gradient design with smooth animations
- Fully responsive layout (mobile-friendly)
- Card-based interface with hover effects
- Clean typography and spacing

🚀 **Easy Deployment**
- Single command deployment
- Automatic database initialization
- Health checks for reliability
- Persistent data storage

🔒 **Security Improvements**
- Input validation and sanitization
- XSS protection with htmlspecialchars
- Email validation
- SQL injection prevention

## Quick Start

### Prerequisites
- Docker
- Docker Compose

### Installation

1. Clone or download this repository

2. Start the application:
```bash
docker-compose up -d
```

3. Access the guestbook:
```
http://localhost:8080
```

That's it! The database will be automatically created and initialized.

### Stopping the Application

```bash
docker-compose down
```

To remove all data (including the database):
```bash
docker-compose down -v
```

## Configuration

You can customize the application by editing environment variables in `docker-compose.yml`:

```yaml
environment:
  TIME_ZONE: Europe/Berlin          # Your timezone
  PAGE_HEADER: "My Custom Guestbook" # Page title
```

## Project Structure

```
.
├── docker-compose.yml       # Docker orchestration
├── db/
│   ├── Dockerfile          # Database container
│   └── createdb.sql        # Database schema
└── web/
    ├── Dockerfile          # Web server container
    └── html/
        ├── index.php       # Main page
        ├── add.php         # Form handler
        ├── view.php        # Display entries
        ├── db_connect.php  # Database connection
        └── functions.php   # Helper functions
```

## Features Details

- **Latest 10 Entries**: Shows the most recent guestbook entries
- **Timestamp Display**: Entries show formatted date and time
- **Input Validation**: All fields are required and validated
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile
- **Smooth Animations**: Fade-in and slide-up effects for better UX

## Tech Stack

- PHP 7 with Apache
- MariaDB 10
- Docker & Docker Compose

## Troubleshooting

**Port already in use?**
Change the port in `docker-compose.yml`:
```yaml
ports:
  - "8080:80"  # Change 8080 to another port
```

**Database connection issues?**
Wait a few seconds for the database to initialize on first run. The health check ensures the web container only starts when the database is ready.

## License

Open source - feel free to use and modify!

## UI & Visual Changes

The project now includes a small set of front-end improvements to give the guestbook a cleaner, more modern look and feel.

Files added
- `web/html/style.css` — external stylesheet with improved layout, card styles, animations, responsive breakpoints, and a toast style for feedback.
- `web/html/script.js` — tiny vanilla JS that shows a success toast when an entry is added (reads `?success=1` and then removes it from the URL).

What changed
- `web/html/index.php` — removed the large inline <style> block and now links to `/style.css` and `/script.js`. A toast container (`#toast`) was added so the JS can show success messages.

How it behaves
- After submitting an entry the app redirects back to `/?success=1`. The new script picks up that parameter and shows a small success toast in the top-right, then removes the query parameter to avoid repeated toasts on refresh.

If you prefer to keep CSS inline for some reason, you can copy the styles from `web/html/style.css` back into `index.php`, but the external file makes it easier to extend and maintain.

Design notes
- Colors are driven by CSS variables at the top of `style.css`. Tweaking those values allows quick theme changes.
- The visual changes are minimal and high-signal: better spacing, card shadows, hover lift, and subtle motion to make the interface feel more responsive.