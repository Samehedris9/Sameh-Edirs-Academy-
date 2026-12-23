# Database decisions

1. **Login identifier:** `username` is required and unique; `email` and `phone` are optional, because students may have neither. Email password reset therefore works only for accounts with an email (Stage 3).
2. **Separate account types:** `users.account_type` plus composite foreign keys and CHECKs make a user a student, a parent or staff, never two. These columns are strings: MySQL compares ENUM foreign keys by position, which let a staff account hold a student profile during development.
3. **Mastery** has no column. It is read from assessment results, separately from attendance and lesson progress.
4. **Parent links** start as `pending`; only `active` links with an authorisation time count.
5. **Added:** `assignment_submissions`, needed for students to complete assignments.
6. **Not created:** `grading_records` (grading fields live on `exam_answers`, changes go to the audit log), `student_reports`, `notification_preferences`, `branches`, `teacher_profiles`, direct user permissions.
7. **Tokens:** no Sanctum token table yet. The web app will use cookie sessions (Stage 3); add the table when the mobile client needs tokens.
8. **Times:** instants are UTC; weekly `schedules` times are academy local time.
9. **SQLite is not supported:** CHECK constraints and tests target MySQL.
