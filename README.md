# Smart Remedial Learning & Performance Analytics System

Laravel 12 full-stack application for identifying slow learners from marks, attendance, assignment, and quiz performance. The project uses Blade, Tailwind CSS, MySQL, Laravel Breeze authentication, Chart.js for role-based analytics dashboards, DomPDF for report exports, and database notifications for alerts.

## Features

- Dark glassmorphism SaaS shell with responsive sidebar and sticky topbar.
- Role-based access for Admin, Teacher, and Student.
- Shared student management workflow for admin and teacher workspaces.
- Teacher assignments and quizzes modules backed by shared CRUD logic.
- Assignment submission workflow with student upload and teacher grading/feedback.
- Personalized remedial plans tied to weak subjects.
- Performance tracking for marks, attendance, assignments, and quizzes.
- Analytics dashboard with Chart.js line, donut, and subject charts.
- PDF report exports for student performance, slow learners, attendance, and remedial progress.
- Report history records for generated exports.
- Database notifications with unread counts and a notification center.
- Student and teacher profile tables for ERP-style metadata (roll number, photo, employee code, department).
- Admin activity log center for audit visibility.
- Demo seed data for quick local evaluation.

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js 18 or newer
- MySQL 8+ for production, or a compatible local database configuration

## Setup

1. Copy `.env.example` to `.env` and configure your database credentials.
2. Run `composer install` if dependencies are missing.
3. Run `php artisan key:generate` if the application key is empty.
4. Run `php artisan migrate --seed` to create tables and load demo data.
5. Run `npm install` if frontend dependencies are missing.
6. Run `npm run dev` to compile the frontend assets.
7. Run `php artisan serve --host=127.0.0.1 --port=8000 --no-reload` to start the Laravel app.

## Demo Accounts

Use the following seeded accounts after running the database seed:

- Admin: `admin@school.test` / `password`
- Teacher: `teacher@school.test` / `password`
- Student: `student@school.test` / `password`

## Folder Structure

- `app/Http/Controllers/Admin`, `Teacher`, `Student` for role dashboards and management screens.
- `app/Http/Controllers/Teacher/MarkController.php` powers marks, assignments, and quizzes through category-aware routing.
- `app/Http/Controllers/Student/AssignmentController.php` and `app/Http/Controllers/Teacher/AssignmentSubmissionController.php` for submission and grading workflows.
- `app/Http/Controllers/RemedialPlanController.php` for the teacher intervention workflow.
- `app/Http/Middleware` for role protection.
- `app/Models` for users, subjects, performance records, remedial plans, and remedial support tasks.
- `app/Services` for analytics, weak-subject detection, report generation/history, notifications, and activity logging.
- `database/migrations` for the learning domain schema.
- `database/seeders` for demo content.
- `resources/views/layouts` for the dark dashboard shell and role-aware navigation.
- `resources/views/students`, `subjects`, `admin/teachers`, `admin/activity-logs`, `student/assignments`, and `remedial-plans` for CRUD and workflow pages.

## Notes

The default dashboard route redirects each signed-in user to the correct workspace based on their role. Slow learner detection is driven by the aggregated performance data and remedial-plan status. The student detail page is shared between admin and teacher workspaces through a route-aware controller and view base.
