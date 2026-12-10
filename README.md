# TeamBoard

Internal announcement system for ** Intranet Systems Development**. TeamBoard is a lightweight staff directory and notice board where employees can view colleagues' details, read announcements, share documents and keep track of company events. Built with Laravel.

## Features

**Announcements**

- Staff read announcements; admins post, edit, delete and pin them

- Categories (General, Urgent, Event, HR) with filter chips

- Unread "New" tags and a notification bell with an unread counter

- Emoji-style reactions on each announcement

- Scheduling: choose a "Show from" and "Hide after" time. Staff only see live posts, admins see everything with a Scheduled or Expired label

**Event calendar**

- Give an announcement an event date and it appears on a month view (`/calendar`)

- Previous / next month navigation

- Counter of events in the next 7 days on the sidebar link, the calendar page and the notification bell

**Staff directory and people**

- Searchable staff directory (name, department, position)

- Admins add, edit and delete staff and choose their role

- Profile page with photo upload, password change and birthday

- Dashboard widget with upcoming birthdays and new joiners

- Admin CSV export of the staff list

**Documents**

- Any staff member uploads and downloads files

- Categories and a download counter

- Only the uploader or an admin can delete a file

**Dashboard and extras**

- Dashboard with staff-by-department and weekly activity charts

- Quick search (Ctrl + K) across staff and announcements

- Light and dark theme, responsive sidebar, skip link and labelled forms for accessibility

- Admin activity log

- Landing page for visitors who are not logged in

## Tech stack

Laravel 13, PHP 8.4, MariaDB / MySQL, Blade templates, plain CSS and JavaScript, Lucide icons.

## Requirements

- PHP 8.2 or higher with the `mbstring`, `xml`, `curl`, `zip` and `pdo\_mysql` extensions

- Composer

- MariaDB or MySQL

## Setup

```
git clone https://github.com/frankielamar/teamboard.git  
cd teamboard  
composer install  
cp .env.example .env  
php artisan key:generate
```

Create an empty database called `teamboard` and a database user, for example:

```
CREATE DATABASE teamboard;  
CREATE USER 'teamboard'@'localhost' IDENTIFIED BY 'choose-a-password';  
GRANT ALL PRIVILEGES ON teamboard.\* TO 'teamboard'@'localhost';  
FLUSH PRIVILEGES;
```

Put those details in `.env` (`DB\_CONNECTION=mariadb`, `DB\_DATABASE`, `DB\_USERNAME`, `DB\_PASSWORD`), then run:

```
php artisan migrate --seed  
php artisan serve
```

Open http://127.0.0.1:8000

## Demo accounts

All demo accounts use the password `password123` (for local testing only).

| Role | Email |
| - | - |
| Admin | [admin@teamboard.test](mailto:admin@teamboard.test) |
| Staff | [alice@teamboard.test](mailto:alice@teamboard.test) |
| Staff | [brice@teamboard.test](mailto:brice@teamboard.test) |
| Staff | [carine@teamboard.test](mailto:carine@teamboard.test) |


## Tests

```
php artisan test
```

The tests use an in-memory SQLite database, so they never touch your real data. They cover login and access control, announcements, scheduling, the calendar and its counter, notifications, reactions, search, avatars, documents, staff management and the birthdays widget.

## Security measures

- **CSRF protection:** every form includes `@csrf`.

- **XSS prevention:** Blade `\{\{ \}\}` escapes all output.

- **SQL injection prevention:** Eloquent and the query builder use bound parameters, including the search boxes.

- **Password hashing:** passwords are stored hashed through the `hashed` cast.

- **Session security:** the session ID is regenerated on login and invalidated on logout.

- **Brute-force protection:** login attempts, search and reactions are rate limited with `throttle` middleware.

- **Authentication middleware:** `auth` and `guest` middleware protect the routes.

- **Role-based access:** only admins manage announcements and staff (403 otherwise). The `role` column is not mass-assignable, so users cannot make themselves admin.

- **Validation:** all input is validated on the server, including dates, categories and birthdays.

- **Safe file uploads:** type and size validation, files kept in private storage with random names, downloads go through an authenticated route.

- **Secrets:** `.env` is excluded from Git; only `.env.example` is committed.


## Team contributions

| Contributor | GitHub | Work |
| - | - | - |
| Kuete Franklin | frankielamar | Project setup, authentication, announcements, staff directory, documents, dashboard, notifications, reactions, search, profile photos, tests, documentation |
| macbraine |  | Staff directory improvements and admin role management (add staff, role assignment) |
| BIMEH MARGARET | Margaret211 | Scheduled and expiring announcements, event calendar with upcoming-events counter and notifications, birthdays and new joiners widget |


Each person's work is committed under their own name in the Git history.

