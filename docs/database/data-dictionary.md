# Data dictionary

_Generated from the migrated MySQL 8 schema. Regenerate after any migration change._


## academic_years

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| name | varchar(30) | NO |  |
| starts_on | date | NO |  |
| ends_on | date | NO |  |
| status | enum('draft','active','closed') | NO | draft |
| active_key | tinyint unsigned | YES | generated |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## assignment_submissions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| assignment_id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| body | text | YES |  |
| file_path | varchar(255) | YES |  |
| submitted_at | timestamp | YES |  |
| awarded_marks | decimal(6,2) | YES |  |
| feedback | text | YES |  |
| graded_by | bigint unsigned | YES |  |
| graded_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## assignments

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| group_id | bigint unsigned | NO |  |
| subject_id | bigint unsigned | YES |  |
| curriculum_lesson_id | bigint unsigned | YES |  |
| title | varchar(255) | NO |  |
| instructions | text | NO |  |
| max_marks | decimal(6,2) | NO |  |
| due_at | datetime | YES |  |
| status | enum('draft','published','closed') | NO | draft |
| created_by | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## attendance_corrections

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| attendance_record_id | bigint unsigned | NO |  |
| old_status | enum('present','absent','late','excused') | NO |  |
| new_status | enum('present','absent','late','excused') | NO |  |
| reason | text | NO |  |
| corrected_by | bigint unsigned | NO |  |
| created_at | timestamp | NO | CURRENT_TIMESTAMP |

## attendance_records

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| classroom_session_id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| status | enum('present','absent','late','excused') | NO |  |
| recorded_by | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## audit_logs

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| actor_id | bigint unsigned | YES |  |
| action | varchar(80) | NO |  |
| target_type | varchar(100) | NO |  |
| target_id | bigint unsigned | NO |  |
| reason | text | YES |  |
| before | json | YES |  |
| after | json | YES |  |
| ip_address | varchar(45) | YES |  |
| user_agent | varchar(500) | YES |  |
| created_at | timestamp | NO | CURRENT_TIMESTAMP |

## cache

| Column | Type | Null | Default |
|---|---|---|---|
| key | varchar(255) | NO |  |
| value | mediumtext | NO |  |
| expiration | bigint | NO |  |

## cache_locks

| Column | Type | Null | Default |
|---|---|---|---|
| key | varchar(255) | NO |  |
| owner | varchar(255) | NO |  |
| expiration | bigint | NO |  |

## classroom_sessions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| group_id | bigint unsigned | NO |  |
| schedule_id | bigint unsigned | YES |  |
| subject_id | bigint unsigned | YES |  |
| title | varchar(255) | NO |  |
| starts_at | datetime | NO |  |
| ends_at | datetime | NO |  |
| status | enum('scheduled','completed','cancelled') | NO | scheduled |
| delivery_mode | enum('in_person','online') | NO | in_person |
| meeting_provider | enum('google_meet','ms_teams','zoom') | YES |  |
| meeting_url | text | YES |  |
| recording_url | text | YES |  |
| created_by | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## curriculum_lessons

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| curriculum_unit_id | bigint unsigned | NO |  |
| title_ar | varchar(255) | NO |  |
| title_en | varchar(255) | YES |  |
| position | smallint unsigned | NO |  |
| source_pages | varchar(40) | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## curriculum_sources

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| title | varchar(255) | NO |  |
| publisher | varchar(255) | YES |  |
| edition | varchar(50) | YES |  |
| source_year | smallint unsigned | YES |  |
| file_path | varchar(255) | YES |  |
| approval_status | enum('pending','approved','rejected') | NO | pending |
| reviewed_by | bigint unsigned | YES |  |
| reviewed_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## curriculum_units

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| curriculum_version_id | bigint unsigned | NO |  |
| title_ar | varchar(255) | NO |  |
| title_en | varchar(255) | YES |  |
| position | smallint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## curriculum_versions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| subject_id | bigint unsigned | NO |  |
| grade_id | bigint unsigned | NO |  |
| curriculum_source_id | bigint unsigned | YES |  |
| label | varchar(60) | NO |  |
| status | enum('draft','published','archived') | NO | draft |
| published_by | bigint unsigned | YES |  |
| published_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## enrollments

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| group_id | bigint unsigned | NO |  |
| status | enum('active','suspended','withdrawn','completed') | NO | active |
| enrolled_on | date | NO |  |
| ended_on | date | YES |  |
| open_key | tinyint unsigned | YES | generated |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## exam_answers

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| exam_attempt_question_id | bigint unsigned | NO |  |
| answer | json | YES |  |
| awarded_marks | decimal(6,2) | YES |  |
| is_auto_graded | tinyint(1) | NO | 0 |
| graded_by | bigint unsigned | YES |  |
| graded_at | timestamp | YES |  |
| feedback | text | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## exam_attempt_questions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| exam_attempt_id | bigint unsigned | NO |  |
| source_question_id | bigint unsigned | YES |  |
| type | varchar(30) | NO |  |
| body | text | NO |  |
| options_snapshot | json | NO |  |
| marks | decimal(6,2) | NO |  |
| position | smallint unsigned | NO |  |
| created_at | timestamp | NO | CURRENT_TIMESTAMP |

## exam_attempts

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| exam_id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| attempt_number | tinyint unsigned | NO |  |
| status | enum('in_progress','submitted','graded') | NO | in_progress |
| started_at | datetime | NO |  |
| expires_at | datetime | NO |  |
| submitted_at | datetime | YES |  |
| exam_snapshot | json | NO |  |
| total_marks | decimal(7,2) | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## exam_questions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| exam_id | bigint unsigned | NO |  |
| question_id | bigint unsigned | NO |  |
| position | smallint unsigned | NO |  |
| marks | decimal(6,2) | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## exam_results

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| exam_attempt_id | bigint unsigned | NO |  |
| score | decimal(7,2) | NO |  |
| max_score | decimal(7,2) | NO |  |
| status | enum('draft','under_review','approved','published') | NO | draft |
| approved_by | bigint unsigned | YES |  |
| approved_at | timestamp | YES |  |
| published_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## exams

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| group_id | bigint unsigned | NO |  |
| subject_id | bigint unsigned | NO |  |
| title | varchar(255) | NO |  |
| instructions | text | YES |  |
| duration_minutes | smallint unsigned | NO |  |
| max_attempts | tinyint unsigned | NO | 1 |
| opens_at | datetime | NO |  |
| closes_at | datetime | NO |  |
| status | enum('draft','published','closed') | NO | draft |
| settings | json | YES |  |
| published_at | timestamp | YES |  |
| created_by | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## failed_jobs

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| uuid | varchar(255) | NO |  |
| connection | varchar(255) | NO |  |
| queue | varchar(255) | NO |  |
| payload | longtext | NO |  |
| exception | longtext | NO |  |
| failed_at | timestamp | NO | CURRENT_TIMESTAMP |

## grades

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| code | varchar(20) | NO |  |
| name_ar | varchar(255) | NO |  |
| name_en | varchar(255) | NO |  |
| stage | enum('preparatory','secondary') | NO |  |
| level | tinyint unsigned | NO |  |
| is_active | tinyint(1) | NO | 0 |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## group_subjects

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| group_id | bigint unsigned | NO |  |
| subject_id | bigint unsigned | NO |  |
| curriculum_version_id | bigint unsigned | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## groups

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| academic_year_id | bigint unsigned | NO |  |
| grade_id | bigint unsigned | YES |  |
| program_id | bigint unsigned | YES |  |
| name | varchar(80) | NO |  |
| capacity | smallint unsigned | YES |  |
| status | enum('planned','active','closed') | NO | planned |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## job_batches

| Column | Type | Null | Default |
|---|---|---|---|
| id | varchar(255) | NO |  |
| name | varchar(255) | NO |  |
| total_jobs | int | NO |  |
| pending_jobs | int | NO |  |
| failed_jobs | int | NO |  |
| failed_job_ids | longtext | NO |  |
| options | mediumtext | YES |  |
| cancelled_at | int | YES |  |
| created_at | int | NO |  |
| finished_at | int | YES |  |

## jobs

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| queue | varchar(255) | NO |  |
| payload | longtext | NO |  |
| attempts | smallint unsigned | NO |  |
| reserved_at | int unsigned | YES |  |
| available_at | int unsigned | NO |  |
| created_at | int unsigned | NO |  |

## learning_materials

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| curriculum_lesson_id | bigint unsigned | YES |  |
| program_id | bigint unsigned | YES |  |
| group_id | bigint unsigned | YES |  |
| title | varchar(255) | NO |  |
| type | enum('file','video','link') | NO |  |
| external_url | text | YES |  |
| status | enum('draft','published') | NO | draft |
| published_at | timestamp | YES |  |
| created_by | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |
| deleted_at | timestamp | YES |  |

## lesson_progress

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| curriculum_lesson_id | bigint unsigned | NO |  |
| academic_year_id | bigint unsigned | NO |  |
| status | enum('not_started','in_progress','completed') | NO | not_started |
| started_at | timestamp | YES |  |
| completed_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## material_files

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| learning_material_id | bigint unsigned | NO |  |
| disk | varchar(30) | NO | local |
| path | varchar(255) | NO |  |
| original_name | varchar(255) | NO |  |
| mime_type | varchar(120) | NO |  |
| size_bytes | bigint unsigned | NO |  |
| checksum | char(64) | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## migrations

| Column | Type | Null | Default |
|---|---|---|---|
| id | int unsigned | NO |  |
| migration | varchar(255) | NO |  |
| batch | int | NO |  |

## notifications

| Column | Type | Null | Default |
|---|---|---|---|
| id | char(36) | NO |  |
| type | varchar(255) | NO |  |
| notifiable_type | varchar(255) | NO |  |
| notifiable_id | bigint unsigned | NO |  |
| data | text | NO |  |
| read_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## parent_profiles

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| user_id | bigint unsigned | NO |  |
| account_type | varchar(10) | NO | parent |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## parent_student

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| parent_profile_id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| relationship_type | enum('father','mother','guardian') | NO |  |
| status | enum('pending','active','revoked') | NO | pending |
| authorized_by | bigint unsigned | YES |  |
| authorized_at | timestamp | YES |  |
| revoked_at | timestamp | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## password_reset_tokens

| Column | Type | Null | Default |
|---|---|---|---|
| email | varchar(255) | NO |  |
| token | varchar(255) | NO |  |
| created_at | timestamp | YES |  |

## permission_role

| Column | Type | Null | Default |
|---|---|---|---|
| role_id | bigint unsigned | NO |  |
| permission_id | bigint unsigned | NO |  |

## permissions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| name | varchar(80) | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## programs

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| code | varchar(30) | NO |  |
| name_ar | varchar(255) | NO |  |
| name_en | varchar(255) | NO |  |
| description_ar | text | YES |  |
| description_en | text | YES |  |
| is_active | tinyint(1) | NO | 0 |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## question_options

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| question_id | bigint unsigned | NO |  |
| body | text | NO |  |
| is_correct | tinyint(1) | NO | 0 |
| position | tinyint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## questions

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| subject_id | bigint unsigned | NO |  |
| grade_id | bigint unsigned | NO |  |
| curriculum_lesson_id | bigint unsigned | YES |  |
| type | enum('single_choice','multiple_choice','true_false','short_text','essay') | NO |  |
| body | text | NO |  |
| default_marks | decimal(6,2) | NO |  |
| created_by | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |
| deleted_at | timestamp | YES |  |

## result_corrections

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| exam_result_id | bigint unsigned | NO |  |
| old_score | decimal(7,2) | NO |  |
| new_score | decimal(7,2) | NO |  |
| reason | text | NO |  |
| corrected_by | bigint unsigned | NO |  |
| created_at | timestamp | NO | CURRENT_TIMESTAMP |

## role_user

| Column | Type | Null | Default |
|---|---|---|---|
| user_id | bigint unsigned | NO |  |
| role_id | bigint unsigned | NO |  |

## roles

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| name | varchar(50) | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## schedules

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| group_id | bigint unsigned | NO |  |
| subject_id | bigint unsigned | YES |  |
| day_of_week | tinyint unsigned | NO |  |
| starts_at | time | NO |  |
| ends_at | time | NO |  |
| location | varchar(255) | YES |  |
| effective_from | date | NO |  |
| effective_until | date | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## sessions

| Column | Type | Null | Default |
|---|---|---|---|
| id | varchar(255) | NO |  |
| user_id | bigint unsigned | YES |  |
| ip_address | varchar(45) | YES |  |
| user_agent | text | YES |  |
| payload | longtext | NO |  |
| last_activity | int | NO |  |

## student_notes

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| student_profile_id | bigint unsigned | NO |  |
| author_id | bigint unsigned | NO |  |
| visibility | enum('internal','parent','student') | NO | internal |
| body | text | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |
| deleted_at | timestamp | YES |  |

## student_profiles

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| user_id | bigint unsigned | NO |  |
| account_type | varchar(10) | NO | student |
| student_code | varchar(30) | NO |  |
| grade_id | bigint unsigned | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## subjects

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| code | varchar(30) | NO |  |
| name_ar | varchar(255) | NO |  |
| name_en | varchar(255) | NO |  |
| is_active | tinyint(1) | NO | 1 |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## terms

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| academic_year_id | bigint unsigned | NO |  |
| name_ar | varchar(255) | NO |  |
| name_en | varchar(255) | NO |  |
| sequence | tinyint unsigned | NO |  |
| starts_on | date | NO |  |
| ends_on | date | NO |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |

## users

| Column | Type | Null | Default |
|---|---|---|---|
| id | bigint unsigned | NO |  |
| name | varchar(255) | NO |  |
| username | varchar(60) | NO |  |
| email | varchar(255) | YES |  |
| phone | varchar(30) | YES |  |
| account_type | varchar(10) | NO |  |
| status | enum('active','suspended','disabled') | NO | active |
| locale | varchar(2) | NO | ar |
| email_verified_at | timestamp | YES |  |
| password | varchar(255) | NO |  |
| remember_token | varchar(100) | YES |  |
| created_at | timestamp | YES |  |
| updated_at | timestamp | YES |  |
| deleted_at | timestamp | YES |  |

