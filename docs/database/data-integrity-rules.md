# Data integrity rules

_Generated from the migrated MySQL 8 schema. Regenerate after any migration change._

## CHECK constraints

| Table | Name | Rule |
|---|---|---|
| academic_years | academic_years_dates | `(`ends_on` > `starts_on`)` |
| attendance_corrections | attendance_correction_reason | `(char_length(trim(`reason`)) > 0)` |
| classroom_sessions | sessions_times | `(`ends_at` > `starts_at`)` |
| curriculum_versions | curriculum_published_has_source | `((`status` <> _utf8mb4'published') or (`curriculum_source_id` is not null))` |
| exam_questions | exam_questions_marks | `(`marks` > 0)` |
| exam_results | results_approval_recorded | `((`status` not in (_utf8mb4'approved',_utf8mb4'published')) or (`approved_at` is not null))` |
| exam_results | results_score_range | `((`score` >= 0) and (`score` <= `max_score`))` |
| exams | exams_window | `((`closes_at` > `opens_at`) and (`duration_minutes` > 0) and (`max_attempts` > 0))` |
| groups | groups_grade_or_program | `((`grade_id` is not null) or (`program_id` is not null))` |
| parent_profiles | parent_profiles_type | `(`account_type` = _utf8mb4'parent')` |
| parent_student | parent_student_active_authorized | `((`status` <> _utf8mb4'active') or (`authorized_at` is not null))` |
| questions | questions_marks | `(`default_marks` > 0)` |
| result_corrections | result_correction_reason | `(char_length(trim(`reason`)) > 0)` |
| schedules | schedules_times | `((`ends_at` > `starts_at`) and (`day_of_week` <= 6))` |
| student_profiles | student_profiles_type | `(`account_type` = _utf8mb4'student')` |
| terms | terms_dates | `(`ends_on` > `starts_on`)` |
| users | users_account_type | `(`account_type` in (_utf8mb4'staff',_utf8mb4'student',_utf8mb4'parent'))` |

## Unique rules
See `indexing-strategy.md`: one attendance row per session and student, one open enrolment per student and group, one active academic year, one result per attempt.

## Enforced by Eloquent models (query-builder and raw SQL bypass these)
- Append-only: audit logs, attendance and result corrections, attempt question snapshots.
- Attempt snapshot fields cannot change; attempts, results and attendance cannot be deleted.
- Attendance status and approved/published scores change only through `CorrectAttendance` and `CorrectExamResult`.

## Not enforced yet
- Student grade matches group grade; curriculum version matches group grade (Stages 7 and 9).
- Term dates inside the academic year; schedule conflicts; group capacity (Stages 7 and 9).
- Published curriculum and published exams are not yet frozen (Stages 7 and 13).

