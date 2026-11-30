# Training Center Management System

A complete Laravel 11 training center management system: **Courses** and **Students** with a One-to-Many relationship (a Course has many Students, a Student belongs to one Course). Clean English UI with Tailwind CSS, dashboard with totals, full CRUD for courses and students, search + course filter + pagination for students, and a business rule that blocks deleting a course that still has students registered in it.

## Setup (in order)

1. Create the MySQL database:

```sql
CREATE DATABASE training_center;
```

2. Install PHP dependencies:

```bash
composer install
```

3. Copy the environment file (on Windows: `copy .env.example .env`):

```bash
cp .env.example .env
```

4. Generate the application key:

```bash
php artisan key:generate
```

5. Run migrations and seed the demo data:

```bash
php artisan migrate --seed
```

6. Build the frontend assets:

```bash
npm install
npm run build
```

7. Start the development server:

```bash
php artisan serve
```

Then open **http://127.0.0.1:8000** in your browser.

> **Note:** This GitHub repository contains the source code only — it is **not** a live website. To run the site you must follow the steps above on your own machine or a hosting server. The seeded data (4 courses, 5 students) lives in your local database only.

## Running the tests

```bash
php vendor/bin/phpunit
```

Tests run against an in-memory SQLite database (see `phpunit.xml`), so no MySQL is needed for testing.

## Seeded demo data

**Courses:** PHP Course (1500, 40h), Laravel Course (2500, 60h), Python Course (1800, 45h), Web Development Course (2000, 50h).

**Students:** Ahmed Mohamed, Mohamed Ali, Sara Ahmed (PHP Course); Omar Hassan, Ali Mahmoud (Laravel Course).

## Assignment requirements — where each one is implemented

| Requirement | Implementation |
|---|---|
| Course: title, description, price, duration in hours | `database/migrations/2025_01_01_000001_create_courses_table.php` |
| Student: name, email (unique), phone (optional), course_id | `database/migrations/2025_01_01_000002_create_students_table.php` |
| Course `hasMany` Students | `app/Models/Course.php` — `students()` |
| Student `belongsTo` Course | `app/Models/Student.php` — `course()` |
| DB guard: cannot delete a course with students | `onDelete('restrict')` in the students migration + check in `CourseController@destroy` |
| Dashboard with totals + latest items | `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard/index.blade.php` |
| Courses CRUD + students count | `app/Http/Controllers/CourseController.php` (`withCount('students')`, `paginate(10)`), `resources/views/courses/` |
| Students CRUD + search + course filter + pagination | `app/Http/Controllers/StudentController.php` (`with('course')`, `LIKE` search, `where course_id`, `paginate(10)->withQueryString()`), `resources/views/students/` |
| Validation (course: title/price/duration; student: email unique, course exists) | `store()` / `update()` in both controllers |
| Routes | `routes/web.php` — dashboard + `Route::resource('courses')` + `Route::resource('students')` |
| Seeders (courses first, then students) | `database/seeders/DatabaseSeeder.php`, `CourseSeeder.php`, `StudentSeeder.php` |
| Tests | `tests/Feature/CourseTest.php`, `StudentTest.php`, `DashboardTest.php` |
| Frontend (Tailwind + Vite) | `tailwind.config.js`, `postcss.config.js`, `vite.config.js`, `resources/css/app.css`, `resources/js/app.js` |

## Tech stack

- PHP ^8.2, Laravel 11, MySQL (SQLite fallback in `.env.example` and for tests)
- Tailwind CSS 3.4 + Vite 5
- PHPUnit 11 + Mockery (dev dependencies)

## ملخص بالعربية

نظام إدارة مركز تدريب مبني بـ Laravel 11: دورات (العنوان، الوصف، السعر، عدد الساعات) وطلاب (الاسم، البريد، الهاتف، الدورة). العلاقة: الدورة الواحدة لها طلاب كثيرون، وكل طالب ينتمي لدورة واحدة. فيه لوحة تحكم بعدّاد الدورات والطلاب، وإضافة/تعديل/حذف للدورات والطلاب، وبحث وفلترة حسب الدورة مع ترقيم صفحات للطلاب، ولا يمكن حذف دورة مسجّل فيها طلاب. خطوات التشغيل بالترتيب: إنشاء قاعدة البيانات `training_center` ثم `composer install` ثم نسخ `.env.example` إلى `.env` ثم `php artisan key:generate` ثم `php artisan migrate --seed` ثم `php artisan serve` وفتح http://127.0.0.1:8000. المستودع على GitHub فيه الكود فقط وليس موقعاً حياً.
