# QUIZIN

### A Mobile-Based Quiz and Learning Application

**QUIZIN** is a mobile-based learning application that enables users to test and strengthen their knowledge through interactive quizzes. The application organizes questions into categories, subcategories, and progressive learning stages, providing users with a structured way to explore topics and assess their understanding.

## Overview

QUIZIN allows users to choose a subject, complete multiple-choice quizzes, and receive automatically calculated scores. Users can also review their quiz results and track their learning history.

The application uses **Flutter** to build the mobile interface and **Laravel** to handle backend services and application logic. **MySQL** serves as the database for managing user information, quiz content, and learning records.

## Objectives

- Provide an interactive platform for knowledge assessment through quizzes.
- Organize learning materials into structured categories, subcategories, and stages.
- Enable users to practice and evaluate their understanding of different topics.
- Automate score calculation and maintain quiz result records.
- Integrate the mobile application with a centralized backend and database.

## Local API and database setup

1. Use the existing MySQL database named `quizin_db`, then configure `backend/.env` with
   the database host, username, and password. Do not commit that file.
2. From `backend`, run `composer install` and `php artisan key:generate` if this
   is a fresh setup. Check `php artisan migrate:status` before running
   `php artisan migrate`; do not run migrations against the existing database
   until you have a backup. Do not run `php artisan db:seed` on existing data:
   seeders can add or update sample content.
3. Start Laravel from the `backend` directory with
   `php artisan serve --host=127.0.0.1 --port=8000`. Port `8000` may already be
   used by another local project.
4. Start Flutter with the API URL for the device:

   - Android emulator: `flutter run` (uses `10.0.2.2` automatically)
   - Web or local desktop: `flutter run` (uses `127.0.0.1` automatically)
   - Physical phone: bind Laravel to `0.0.0.0` and run with
     `--dart-define=API_BASE_URL=http://<LAN-IP-KOMPUTER>:8000/api`.

Set `API_BASE_URL` with `--dart-define` to override the platform default. The
backend must be running before launching the app. Android debug builds allow
local HTTP for development; production builds should use HTTPS.
