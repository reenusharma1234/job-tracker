# Job Application Tracker

A web application to record and track job applications, interview dates and offers.

## Features
- User registration and login
- Add, edit and delete job applications
- Search by company or job title, and filter by status
- Dashboard with status counts, doughnut chart and upcoming interviews
- Scrolling ticker of recent applications
- Interview tips page
- Each user can access only their own job records

## Tech Stack
Laravel 13, PHP, MySQL, Blade, Tailwind CSS, Laravel Breeze, Chart.js

## Run Locally
Requires PHP, Composer, Node.js and MySQL.

```bash
git clone https://github.com/reenusharma1234/job-tracker.git
cd job-tracker
composer install
copy .env.example .env
php artisan key:generate
```

Create a MySQL database and add its details in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

## Author
Reenu Sharma

## Screenshots

### Home Page
![Home page](screenshots/login.png)

### Login Page
![Login page](screenshots/welcome.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

### My Jobs
![My Jobs](screenshots/jobs.png)

### Add Job
![Add job form](screenshots/addjob.png)

### Interview Tips
![Interview Tips](screenshots/tips.png)