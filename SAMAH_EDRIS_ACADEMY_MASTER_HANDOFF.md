# SAMAH EDRIS ACADEMY

## Master Analysis, Architecture, Design & Direct Implementation Handoff

**Document type:** Single source of truth and implementation handoff\
**Version:** 2.0\
**Date:** 2026-12-23\
**Target coding agents:** Claude Code / Google Antigravity\
**Local environment:** Windows 11 + Laragon\
**Production stack:** Laravel + Vue.js 3 + TypeScript + MySQL + Tailwind
CSS

------------------------------------------------------------------------

# PART 1 --- EXECUTIVE DIRECTIVE

This document consolidates the project analysis, business requirements,
database architecture, authorization model, design system, UI/UX
direction, technical architecture, implementation sequence, quality
gates, and acceptance criteria for **Samah Edris Academy**.

The coding agent receiving this document is NOT being asked to repeat
discovery or produce another planning-only response. The analysis and
design decisions in this document are the approved baseline.

**Your task is to start implementation immediately after the mandatory
workspace and environment safety inspection.** Do not stop after
creating another proposal, ERD, or implementation plan. Create the real
application code, migrations, models, API, Vue interfaces, tests, and
documentation in the repository.

If a genuinely blocking ambiguity is discovered, record it with the
affected feature and a safe default. Continue with all non-blocked work.
Never invent owner-specific facts, official curriculum content,
credentials, testimonials, pricing, or legal claims.

## 1.1 Fixed technology decisions

-   Backend: Laravel, using a currently supported stable version
    compatible with the installed PHP environment.
-   Frontend: Vue.js 3 + TypeScript.
-   Database: MySQL.
-   Styling: Tailwind CSS.
-   API prefix: `/api/v1`.
-   Authentication: Laravel Sanctum or the most appropriate officially
    supported Laravel approach after checking the installed Laravel
    version.
-   Local development: Windows 11 + Laragon.
-   Future mobile applications: Flutter for Android and iOS, using the
    same documented REST API.
-   Version control: Git and a private GitHub repository.
-   Testing: Pest or PHPUnit, Vitest where applicable, and Playwright or
    an equivalent browser test setup.

Do not replace the stack with React, Node.js, Firebase, or another
framework. Do not create a second production backend.

## 1.2 Agent responsibilities

The coding agent owns implementation, integration, debugging, testing,
and technical documentation. The project owner supplies missing business
facts, official curriculum sources, final content, credentials, and
approvals for external services.

Do not claim a feature, test, integration, deployment, Git push, or
backup succeeded unless it was actually executed and verified.

------------------------------------------------------------------------

# PART 2 --- PRODUCT DEFINITION & BUSINESS ANALYSIS

## 2.1 Product purpose

Samah Edris Academy is an Egyptian educational platform focused on
teaching computer studies, digital skills, programming, and approved
school curriculum content to preparatory and secondary students.

The platform includes: - Public bilingual academy website. - Secure
administrative portal. - Student portal. - Parent portal. - Academic and
curriculum management. - Groups, enrollment, schedules, and classroom
sessions. - Learning materials and progress. - Attendance. -
Assignments, examinations, grading, and results. - Parent reporting. -
Notifications and audit logs.

The first release is a controlled pilot, but the architecture must
support future expansion without redesign.

## 2.2 Academic grades

Support all six grades from the beginning: 1. First Preparatory. 2.
Second Preparatory. 3. Third Preparatory. 4. First Secondary. 5. Second
Secondary. 6. Third Secondary.

The pilot may activate one grade and one group only. Never hard-code the
application to one grade.

## 2.3 Curriculum integrity

Official Egyptian school curriculum content may only come from approved
Ministry of Education textbooks or other sources explicitly approved by
the academy owner.

Rules: - Never invent official textbook chapters, lesson titles,
learning outcomes, textbook pages, or exam questions. - If official
source files are unavailable, create empty structures and import
templates, clearly marked as awaiting approved source material. - Keep
official curriculum separate from academy enrichment programs. -
Enrichment programs may include WordPress, Canva, AI literacy, ChatGPT
and prompting, AI website creation, programming basics, databases/SQL,
and server/cloud basics. These are independent programs, not official
school curriculum. - Store curriculum source metadata such as source
title, edition/year, page, source file reference, approval status, and
reviewer where applicable.

## 2.4 Initial delivery model

-   Face-to-face teaching is the primary initial model.
-   Architecture may support online learning later.
-   Admin creates student accounts and enrolls students.
-   Support individual students and groups.
-   The pilot may begin with one class/group.
-   All six grades remain supported in data structures and UI.

## 2.5 Initial active roles

Only these roles are active in the initial release: - Super Admin. -
Admin. - Student. - Parent.

Future-ready roles only; do not activate: - Teacher. - Content
Manager. - Branch Manager.

Do not grant future-role permissions implicitly.

## 2.6 Functional scope

### Public website

-   Home/landing page.
-   About academy.
-   Programs/courses listing.
-   Program/course detail pages.
-   Contact/inquiry area.
-   Login entry points.
-   Bilingual Arabic/English support.
-   Clear calls to action.
-   No invented testimonials, accreditation, results, pricing, or
    claims. Use clearly identified placeholders until owner-approved
    content is supplied.

### Authentication and account lifecycle

-   Login/logout.
-   Password reset.
-   Account status checks.
-   Secure password hashing.
-   Rate limiting and safe error messages.
-   Admin-created student and parent accounts.
-   Distinct Student and Parent identities.
-   Disabled/suspended accounts cannot access protected resources.
-   Secure admin bootstrap; never hard-code production credentials.

### Administration

-   Admin/Super Admin dashboard.
-   User management.
-   Academic year and grade management.
-   Subjects, curriculum versions, units, and lessons.
-   Student and parent profiles.
-   Parent-child linking.
-   Groups and enrollment.
-   Schedules and classroom sessions.
-   Learning materials.
-   Attendance and lesson progress.
-   Assignments, exams, grading, and result publication.
-   Notifications and reports.
-   Audit logs and account settings.

### Student portal

-   Student dashboard.
-   Current grade/group and schedule.
-   Lessons and authorized materials.
-   Lesson progress.
-   Upcoming and past classroom sessions.
-   Protected live meeting links.
-   Attendance history where appropriate.
-   Assignments and exams.
-   Published results only.
-   Notifications and account settings.

### Parent portal

-   Parent dashboard.
-   Child selector for multiple linked children.
-   Progress summary.
-   Attendance summary.
-   Published exam results.
-   Evidence-based strengths and areas needing attention.
-   Authorized parent-visible notes.
-   Downloadable PDF report where supported.
-   Notifications.
-   Never expose private internal observations or unpublished results.

### Learning materials

Support metadata and protected storage/retrieval for PDF, DOCX, PPTX,
XLSX, images, video references, and external URLs. Store file metadata
in MySQL and binary files in filesystem/object storage, not database
blobs. Validate MIME type, size, and access. Never expose private
storage paths.

### Live classroom

Initial release supports manually managed meeting links for: - Google
Meet. - Microsoft Teams. - Zoom.

Admin/authorized staff manually enters meeting URL, session details, and
optional recording URL after the session where sharing is authorized. No
paid API integrations or automated attendance imports in the initial
release.

Critical rule: only an eligible student actively enrolled in the
associated group may retrieve the meeting URL. Enforce this in Laravel
on every request. Never leak protected URLs in list responses, HTML,
logs, analytics, or client-side state for unauthorized users. Parent
access is not automatic.

### Attendance and lesson progress

These are distinct concepts: - Attendance: whether a student attended a
real classroom session. - Lesson progress: progress against a curriculum
lesson. - Assessment: evidence from an assignment or exam. Attendance,
opening a lesson, or time spent must never be presented as proof of
mastery.

### Assignments and exams

-   Assignments/assessments.
-   Question bank and question types.
-   Question choices and answer keys.
-   Exam creation and scheduling.
-   Exam attempts and answer submission.
-   Objective auto-grading.
-   Manual grading for essay/free-text responses.
-   Review/approval before result publication.
-   Result correction with reason and audit history.

Historical integrity: - Snapshot question text, choices, marks, and
relevant exam settings at attempt time. - Later question-bank edits must
not alter historical attempts. - Approved results must not be silently
modified. - Corrections require authorization, reason, audit event, and
traceable history. - Never expose answer keys to unauthorized users.

### Notifications and reports

-   In-app notifications and read/unread state.
-   Notification preferences where appropriate.
-   Admin operational reports for students, groups, attendance,
    progress, and exam results.
-   Parent reports using only authorized data.
-   PDF/print-friendly export where practical.
-   Filters by academic year, grade, group, and date.
-   No paid SMS, WhatsApp, or email delivery services in the initial
    release. SMTP may be configurable but requires owner-provided
    settings.

## 2.7 Deferred roadmap --- do not implement in initial release

Prepare clean extension points, but do not implement without explicit
approval: - Standalone Android/iOS apps. - Payment gateway. - AI answer
grading. - AI-powered recommendations and student-level analysis. -
Payroll. - Full branch accounting/finance. - Paid integrations. -
Automated external meeting APIs. - Active Teacher, Content Manager, or
Branch Manager workflows.

Do not silently expand scope.

------------------------------------------------------------------------

# PART 3 --- BUSINESS RULES & USER JOURNEYS

## 3.1 Identity and relationships

-   Student and Parent accounts are separate.
-   One parent may be linked to multiple students.
-   One student may have multiple authorized parents.
-   Parent-child links must have an explicit relationship status and
    audit trail.
-   A parent can access only children with an active authorized
    relationship.
-   A student can access only their own permitted data.
-   Never infer parent authorization from matching names, phone numbers,
    or email addresses alone.

## 3.2 Enrollment and groups

-   Enrollment is a separate record with lifecycle/status and history.
-   Prevent duplicate active enrollment for the same student/group where
    business rules disallow it.
-   Validate that group grade/program and student eligibility are
    compatible.
-   Withdrawal must preserve historical enrollment and attendance
    records.
-   Schedule conflicts should be validated where applicable.

## 3.3 Sessions and attendance

-   A classroom session is a scheduled real teaching event.
-   Attendance belongs to a student and a classroom session.
-   Prevent duplicate attendance records for the same student/session.
-   Attendance correction requires permission, reason, and audit
    history.
-   Supported statuses may include present, absent, late, and excused,
    subject to approved academy policy.

## 3.4 Lesson progress

-   Progress states may include not started, in progress, and completed.
-   Record timestamps/events as appropriate.
-   Completion is not mastery.
-   Assessment outcomes remain separate.

## 3.5 Exams and results

-   Enforce exam availability, enrollment eligibility, attempt limits,
    and timing on the backend.
-   Snapshot exam content/settings per attempt.
-   Separate draft, review, approved, and published states where
    appropriate.
-   Only published results are visible to students/parents according to
    authorization.
-   Result corrections must be traceable.

## 3.6 Parent visibility

Separate: - Internal administrative observations. - Parent-visible
notes. - Student-visible feedback.

Visibility must be explicit and enforced in API queries/resources, not
only hidden in the UI.

## 3.7 Core user journeys

### Admin

1.  Sign in.
2.  View operational dashboard.
3.  Configure academic year and activate required grades/subjects.
4.  Create or update curriculum structures using approved sources.
5.  Create student and parent accounts.
6.  Link parent(s) to student(s).
7.  Create groups and schedules.
8.  Enroll eligible students.
9.  Create sessions and learning materials.
10. Record attendance and monitor lesson progress.
11. Create assignments/exams.
12. Review and approve results.
13. Publish results.
14. Generate reports and manage notifications.

### Student

1.  Sign in.
2.  View own dashboard.
3.  View own grade/group/schedule.
4.  Access lessons and materials authorized for the student.
5.  View eligible meeting links.
6.  View own attendance and progress.
7.  Complete assignments/exams when available.
8.  View published results only.
9.  Manage own permitted account settings.

### Parent

1.  Sign in.
2.  View own parent dashboard.
3.  Select one of the linked children.
4.  View that child's permitted progress, attendance, and published
    results.
5.  View authorized parent-visible notes.
6.  Download permitted reports.
7.  Switch between linked children without crossing data boundaries.

------------------------------------------------------------------------

# PART 4 --- DATABASE ARCHITECTURE

The coding agent must translate this logical model into normalized MySQL
migrations, Eloquent models, relationships, factories, seeders, and
tests. Review the exact installed Laravel/MySQL versions before choosing
migration syntax.

## 4.1 Database design principles

-   Relational, normalized design.
-   Consistent singular/plural naming conventions.
-   InnoDB and utf8mb4.
-   Foreign keys and appropriate indexes.
-   Transactions for multi-step business operations.
-   UTC storage for timestamps; display in configured academy timezone.
-   Use decimal types for marks/quantities where appropriate; never
    floating point for exact marks or monetary values.
-   Use soft deletes only when justified.
-   Preserve academic, financial-independent, and audit history as
    needed.
-   Restrict destructive cascades on important academic records.
-   Avoid unnecessary sensitive personal data.
-   Use database constraints in addition to application validation.

## 4.2 Logical domain/table catalog

The following is a logical catalog, not a requirement to create every
optional table if an equivalent well-justified structure already exists.
Avoid duplicate concepts.

### Identity and authorization

-   `users`: authentication identity, status, email/phone identifiers as
    selected, password hash, timestamps.
-   `roles`: role definitions.
-   `permissions`: granular permission definitions.
-   `role_user` or equivalent role assignment pivot.
-   `permission_role` or equivalent role-permission pivot.
-   Optional direct user permissions only if justified.
-   Sanctum personal access tokens only if the chosen authentication
    design requires them; never expose token values.

### Profiles and relationships

-   `student_profiles`: student-specific profile linked uniquely to
    user.
-   `parent_profiles`: parent-specific profile linked uniquely to user.
-   `parent_student`: many-to-many relationship with relationship type,
    status, authorization metadata, and timestamps.
-   Avoid duplicating authentication fields into profile tables.

### Academic structure

-   `academic_years`.
-   `grades`.
-   `terms` or semesters, configurable.
-   `subjects`.
-   `curriculum_versions`.
-   `curriculum_units`.
-   `curriculum_lessons`.
-   `curriculum_sources` or equivalent source metadata.
-   `programs` or enrichment programs, distinct from official
    curriculum.

### Future-ready organization

-   `branches` may exist as an inactive/future-ready entity if it
    materially supports planned expansion.
-   `teacher_profiles` may exist only as a future-ready structure if
    justified.
-   Do not activate future roles or workflows.

### Groups, enrollment, and schedule

-   `groups`.
-   `group_subjects` or program/group association as needed.
-   `enrollments` with lifecycle/history.
-   `schedules`.
-   `classroom_sessions`.

### Materials and files

-   `learning_materials`.
-   `material_files` or file metadata relation if one lesson can have
    multiple files.
-   File binary content remains in private storage, not MySQL.

### Attendance and progress

-   `attendance_records`.
-   `attendance_corrections` or audit events for corrections.
-   `lesson_progress`.
-   Optional `lesson_progress_events` if event history is required.

### Assignments and examinations

-   `assignments`.
-   `assessments` if a common assessment abstraction is justified.
-   `question_banks` or question categorization if needed.
-   `questions`.
-   `question_options`.
-   `exams`.
-   `exam_questions`.
-   `exam_attempts`.
-   `exam_attempt_questions` containing immutable snapshots.
-   `exam_answers`.
-   `grading_records` or equivalent.
-   `exam_results`/result publication state as justified.
-   `result_corrections` or immutable audit history.

### Parent reporting and communication

-   `student_notes` with explicit visibility classification.
-   `student_reports` if persisted report snapshots are needed.
-   `notifications`.
-   Notification read-state table if required by framework/version and
    user model.
-   `notification_preferences` if approved.

### Audit and system

-   `audit_logs`.
-   Framework-required cache, jobs, sessions, migrations, password
    reset, and token tables according to the chosen Laravel setup.

## 4.3 Required relationships and constraints

At minimum: - User has one StudentProfile or ParentProfile as
appropriate; never both implicitly. - ParentProfile belongs to User. -
StudentProfile belongs to User. - Parent and Student are many-to-many
through an authorized relationship pivot. - AcademicYear has many Terms,
Groups, and related academic records as appropriate. - Grade has many
Students/Groups through explicit relationships. - Subject connects to
curriculum and groups. - CurriculumVersion has Units; Unit has
Lessons. - Group has many Enrollments and ClassroomSessions. -
Enrollment belongs to Student and Group. - ClassroomSession belongs to
Group and schedule/context. - AttendanceRecord belongs to Student and
ClassroomSession, with uniqueness on the pair. - LessonProgress belongs
to Student and CurriculumLesson, scoped to applicable academic context
as needed. - ExamAttempt belongs to Student and Exam. -
ExamAttemptQuestion snapshots must be independent of later question-bank
edits. - ExamAnswer belongs to an attempt snapshot question. - Parent
report queries must scope through active authorized parent-child links.

## 4.4 Data integrity rules

-   Foreign keys for all core relationships.
-   Unique constraints for identities and domain-specific duplicate
    prevention.
-   Unique attendance per student/session.
-   Enrollment constraints preventing invalid duplicate active
    enrollments.
-   Validate academic-year/grade/group consistency.
-   Prevent invalid state transitions at service/domain layer.
-   Protect published/approved result integrity.
-   Snapshot historical exam content.
-   Do not hard-delete important academic history through cascades.
-   Audit sensitive corrections and permission changes.

## 4.5 Indexing strategy

Add indexes based on query patterns, including: - Foreign keys. - User
email/phone identifiers where unique. - Parent-child pivot lookup in
both directions. - Student enrollment lookup by student/status and
group/status. - Sessions by group/date/status. - Attendance by
session/student/status. - Progress by student/lesson. - Exams by
availability/status. - Attempts by student/exam/status. - Notifications
by recipient/read/created time. - Audit logs by actor, target, action,
and timestamp.

Use composite indexes only when supported by expected query patterns.
Verify with representative queries; avoid speculative over-indexing.

## 4.6 Required database deliverables

Create and maintain: - `docs/database/erd.md` with Mermaid ERD. -
`docs/database/data-dictionary.md`. -
`docs/database/table-catalog.md`. - `docs/database/relationships.md`. -
`docs/database/indexing-strategy.md`. -
`docs/database/data-integrity-rules.md`. -
`docs/database/database-decisions.md`.

The database documents must match the actual migrations. Update them
when implementation decisions change.

------------------------------------------------------------------------

# PART 5 --- ROLES, PERMISSIONS & SECURITY

## 5.1 Permission design

Use granular permissions, not only broad role checks. Suggested
permission names: - `dashboard.view` - `users.view`, `users.create`,
`users.update`, `users.disable` - `roles.view`, `roles.manage` -
`permissions.view`, `permissions.manage` - `students.view`,
`students.create`, `students.update`, `students.archive` -
`parents.view`, `parents.create`, `parents.update` -
`parent_student_links.manage` - `academic_years.manage` -
`grades.manage` - `subjects.manage` - `curriculum.view`,
`curriculum.manage`, `curriculum.publish` - `groups.view`,
`groups.manage` - `enrollments.view`, `enrollments.manage`,
`enrollments.withdraw` - `schedules.manage` -
`classroom_sessions.manage` - `materials.view`, `materials.manage`,
`materials.publish` - `attendance.view`, `attendance.record`,
`attendance.correct` - `lesson_progress.view`,
`lesson_progress.manage` - `assignments.manage` - `questions.manage` -
`exams.view`, `exams.create`, `exams.update`, `exams.publish` -
`exam_attempts.view` - `grading.manage` - `results.view`,
`results.approve`, `results.publish`, `results.correct` -
`reports.view`, `reports.export` - `notifications.manage` -
`audit_logs.view` - `settings.manage`

Do not automatically grant all permissions to Admin. Define and seed an
explicit least-privilege baseline. Super Admin may manage roles and
permissions. Sensitive actions remain audited.

## 5.2 Role boundaries

### Super Admin

-   System-wide administrative authority.
-   Manage users, roles, and permissions.
-   Manage all approved operational modules.
-   Sensitive actions always audited.
-   Never view plaintext passwords, tokens, or secrets.

### Admin

-   Access only explicitly assigned permissions.
-   Manage permitted academic and student operations.
-   Cannot manage roles/permissions unless explicitly granted.
-   Cannot bypass result correction/audit rules.

### Student

-   View and update only explicitly allowed fields on own profile.
-   Access own enrollments, authorized lessons/materials, eligible group
    sessions, own attendance/progress, own assignments/exams, and
    published results.
-   Cannot access another student's records or answer keys.

### Parent

-   Access own parent profile.
-   Access only children connected through an active authorized
    relationship.
-   Switch among linked children.
-   View permitted progress, attendance, published results, reports, and
    parent-visible notes.
-   Cannot access private internal observations, unpublished results,
    unrelated students, or another parent's account.
-   Parent meeting-link access is not automatic.

## 5.3 Laravel enforcement

Use: - Middleware for authentication and broad access. - Policies/Gates
for resource-level authorization. - Form Request authorization and
validation. - Service/action-layer authorization for sensitive business
operations. - API Resources and query scopes to prevent data leakage. -
Transactions for multi-step sensitive changes.

Vue route guards and hidden buttons are usability only, never security
controls.

Prevent: - IDOR. - Privilege escalation. - Mass assignment. -
Cross-student data leakage. - Cross-parent data leakage. - Unauthorized
file download. - Unauthorized exports. - Unauthorized live meeting link
retrieval. - Unauthorized answer-key or unpublished-result access.

Use consistent 401, 403, and 404 behavior without revealing the
existence of protected records unnecessarily.

## 5.4 Audit logging

Audit at minimum: - User/account creation and status changes. - Role and
permission assignment/change. - Parent-child linking/unlinking. -
Enrollment changes. - Attendance corrections. - Curriculum publication
where relevant. - Exam publication. - Result
approval/publication/correction. - Sensitive exports. - Protected
meeting-link access where appropriate.

Audit event fields: - Actor ID. - Action. - Target type and ID. -
Timestamp. - Reason where required. - Relevant before/after values
excluding secrets. - Request context where appropriate.

Never log passwords, access tokens, secrets, or full protected file
contents.

## 5.5 Security test cases

Test: - Anonymous access to protected API. - Student accessing another
student by changing ID. - Parent accessing an unlinked child. - Parent
accessing another parent's account. - Admin missing required
permission. - Privilege escalation attempts. - Unpublished result
access. - Result correction without permission/reason. - Non-enrolled
student requesting meeting URL. - Suspended/withdrawn student requesting
meeting URL. - Unauthorized file download. - Unauthorized report
export. - API calls made directly without using Vue. - Mass assignment
of role/status/ownership fields.

Create: - `docs/security/roles-and-responsibilities.md` -
`docs/security/permissions-matrix.md` -
`docs/security/authorization-architecture.md` -
`docs/security/resource-access-rules.md` -
`docs/security/audit-log-policy.md` -
`docs/security/security-test-matrix.md` -
`docs/security/future-roles.md`

------------------------------------------------------------------------

# PART 6 --- VISUAL IDENTITY, DESIGN SYSTEM & UI/UX

The following color values are owner-supplied brand anchors and must be
preserved exactly. Do not substitute a generic template palette.

## 6.1 Design goals

Create a modern, calm, welcoming, trustworthy learning environment. It
should feel contemporary and technology-oriented without looking noisy,
childish, or overly corporate.

The three audiences must share one coherent design language while
retaining distinct themes: 1. Public website and academy/admin identity.
2. Student portal. 3. Parent portal.

## 6.2 Public website + academy + admin foundation palette

  -----------------------------------------------------------------------
  Token                   Hex                     Intended use
  ----------------------- ----------------------- -----------------------
  `--brand-navy`          `#0C2B4E`               Main brand,
                                                  hero/footer, strong
                                                  headings

  `--brand-blue`          `#1A3D64`               Navigation, section
                                                  headings, primary
                                                  surfaces

  `--brand-teal`          `#1D546C`               Secondary actions,
                                                  links, highlights

  `--brand-light`         `#F4F4F4`               Main light background

  `--surface`             `#FFFFFF`               Cards/content panels

  `--border`              `#E1E7EB`               Dividers and borders

  `--text-main`           `#203247`               Main body text

  `--text-muted`          `#647586`               Supporting text
  -----------------------------------------------------------------------

Public website should feel premium, modern, trustworthy, and
technology-focused. Use restrained gradients only when readability is
preserved.

## 6.3 Student portal palette

  -----------------------------------------------------------------------
  Token                   Hex                     Intended use
  ----------------------- ----------------------- -----------------------
  `--student-cream`       `#FEF3E2`               Main soft background

  `--student-amber`       `#F4AE52`               Progress highlights and
                                                  friendly actions

  `--student-orange`      `#D4621A`               Primary student actions

  `--student-brown`       `#2A1A0E`               Main text and strong
                                                  contrast

  `--student-surface`     `#FFFFFF`               Cards and learning
                                                  panels

  `--student-border`      `#EADBC8`               Borders/separators

  `--student-green`       `#4E8B68`               Supporting positive
                                                  state
  -----------------------------------------------------------------------

Student experience: encouraging, warm, playful-but-not-babyish,
appropriate for preparatory and secondary students. Optional achievement
cards, badges, stars, streaks, and progress visuals are acceptable. Do
not over-gamify grades or imply mastery from attendance/time spent.
Avoid cartoon overload.

## 6.4 Parent portal palette

  Token                Hex         Intended use
  -------------------- ----------- ----------------------------------------
  `--parent-navy`      `#1B365D`   Headings and navigation
  `--parent-blue`      `#005A9C`   Primary actions, links, chart emphasis
  `--parent-sky`       `#60C1E5`   Secondary highlights/progress
  `--parent-aqua`      `#A0E0EF`   Soft panels/chart backgrounds
  `--parent-surface`   `#FFFFFF`   Cards
  `--parent-bg`        `#F3F8FB`   Page background
  `--parent-text`      `#24384B`   Body text
  `--parent-muted`     `#64798A`   Supporting text

Parent experience: professional, calm, transparent, reassuring,
data-focused. Prioritize progress summaries, attendance, exam outcomes,
and child switching. Avoid childish decorations.

## 6.5 Accessibility and color usage

-   Preserve all supplied hex values as primary palette anchors.
-   Derived tints/shades may be added for hover, borders, disabled
    states, and charts; document derived tokens.
-   Validate WCAG 2.2 AA contrast for text and controls.
-   If a supplied combination fails contrast, use darker supplied colors
    for text and lighter colors as backgrounds.
-   Never communicate status by color alone; pair with labels/icons.
-   Avoid large saturated orange/blue surfaces; accents should be
    restrained.
-   Keep themes related through typography, spacing, iconography, radii,
    and component behavior.

## 6.6 Typography

-   Arabic: Cairo or Tajawal.
-   English: Inter.
-   Use readable body sizes, comfortable line-height, clear heading
    hierarchy, and sensible fallbacks.
-   Load fonts efficiently.

## 6.7 RTL/LTR and responsive layout

-   Arabic RTL by default.
-   Full English LTR support.
-   Mobile-first responsive design.
-   Support phone, tablet, laptop, and desktop widths.
-   Use logical CSS properties where possible.
-   Consistent spacing scale, moderate rounded corners, subtle shadows,
    visible focus states.
-   Admin: clarity and operational efficiency.
-   Student: focus, motivation, simple navigation.
-   Parent: trust and readable progress summaries.
-   Avoid excessive cards, clutter, and unnecessary charts.

## 6.8 Owner-provided visual reference images

The owner supplied four references. Treat them as inspiration, not
assets/templates to copy:

1.  `1000086936.jpg` --- desktop learning dashboard: three-column
    composition, left navigation, central course/progress area, right
    statistics/activity chart.
2.  `1000086935.jpg` --- Arabic student achievements screen: warm cream
    background, achievement banner, compact metric cards,
    stars/streak/progress visualization.
3.  `1000086934.jpg` --- minimal Arabic SaaS landing page: spacious
    hero, clear CTA, trusted-by/logo strip, feature sections,
    step-by-step explanation.
4.  `1000086928.jpg` --- modern agency landing page: centered hero,
    floating visual elements, clean navigation, whitespace,
    profile/feature sections.

Mapping: - Public website: use the spacious hero, clear navigation,
subtle floating elements, feature sections, and subtle motion inspired
by references 3 and 4, reinterpreted in academy colors. - Student
portal: use achievement/progress cards and dashboard organization
inspired by references 1 and 2, reinterpreted in student colors. -
Parent portal: use calm data-focused dashboard patterns inspired by
reference 1, with parent colors and restrained visuals.

Do not reproduce unrelated logos, names, photos, contact details, phone
numbers, URLs, IDs, proprietary artwork, sample metrics, or dates. Never
use reference screenshots as page backgrounds. Rebuild with native
components.

If reference images are not physically present in the workspace, do not
claim to have inspected them. Ask the owner to add them under
`docs/design/references/`, but continue implementing the design system
from the written specifications.

Create `docs/design/reference-analysis.md` and
`docs/design/reference-manifest.md`.

## 6.9 Animation

-   Modern, restrained animation mainly on public marketing pages.
-   Smooth reveals, subtle hover transitions, button feedback, gentle
    decorative motion.
-   Prefer CSS transitions/lightweight techniques.
-   No autoplay sound/video.
-   No large/parallax motion on small screens.
-   Respect `prefers-reduced-motion`.
-   Student: small feedback animations only; lessons/exams remain calm.
-   Parent/admin: professional subtle transitions.
-   Never animate exam timers or critical status distractingly.

## 6.10 Required design deliverables

Create: - `docs/design/design-system.md` -
`docs/design/color-tokens.md` - `docs/design/typography-and-layout.md` -
`docs/design/component-specifications.md` -
`docs/design/reference-analysis.md` -
`docs/design/reference-manifest.md` - Screenshots for key public, admin,
student, and parent pages at desktop and mobile sizes as implementation
progresses.

------------------------------------------------------------------------

# PART 7 --- TECHNICAL ARCHITECTURE

## 7.1 Application structure

Use a maintainable Laravel + Vue architecture. Choose the most
compatible supported integration approach after inspecting the
repository and installed versions. A Laravel-hosted Vue application or a
clearly separated Vue frontend consuming Laravel REST API is acceptable,
provided the required `/api/v1` contract remains consistent and the
architecture is documented.

Suggested logical structure:

``` text
samah-edris-academy/
├── app/
│   ├── Actions/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   ├── Policies/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
│   ├── requirements/
│   ├── database/
│   ├── security/
│   ├── design/
│   ├── api/
│   └── operations/
├── resources/ or web/
│   ├── src/
│   │   ├── api/
│   │   ├── assets/
│   │   ├── components/
│   │   ├── layouts/
│   │   ├── router/
│   │   ├── stores/
│   │   ├── types/
│   │   ├── utils/
│   │   └── views/
│   └── ...
├── routes/
├── storage/
├── tests/
├── .env.example
├── README.md
└── CHANGELOG.md
```

Adapt this to the actual Laravel/Vue starter structure; do not force
duplicate app roots.

## 7.2 Backend conventions

-   REST API version prefix `/api/v1`.
-   Controllers remain thin.
-   Business logic in services/actions/domain layer.
-   Form Requests for validation.
-   Policies/Gates for authorization.
-   API Resources for stable response contracts.
-   Eloquent relationships and explicit query scopes.
-   Transactions for multi-step operations.
-   Pagination, filtering, sorting with allowlists.
-   Consistent error format and status codes.
-   Avoid N+1 queries.
-   Avoid mass assignment vulnerabilities.
-   Validate file uploads by MIME, size, and allowed types.
-   Protect private files behind authorized endpoints.

## 7.3 Frontend conventions

-   Vue 3 Composition API.
-   TypeScript strictness where practical.
-   Reusable components and layouts.
-   Central API client with safe error handling.
-   Centralized authentication state.
-   Route guards for user experience only.
-   Permission-aware navigation, while server remains authoritative.
-   Reusable form validation and loading/error/empty states.
-   Semantic accessible HTML.
-   No hard-coded fake production metrics.
-   Demo fixtures must be clearly identified and isolated from
    production.

## 7.4 API documentation

Create: - `docs/api/api-overview.md` - `docs/api/authentication.md` -
`docs/api/endpoints.md` - `docs/api/error-format.md` -
`docs/api/mobile-contract.md`

Document request/response examples, validation, pagination,
authorization, and error responses. Keep API contracts ready for future
Flutter clients.

## 7.5 Configuration and local environment

The project owner uses Windows 11 and Laragon. Inspect actual installed
PHP, Composer, MySQL, Node, npm, and Git versions before selecting
dependency versions.

Do not assume MySQL is separately installed; Laragon may provide its own
MySQL/MariaDB service. Avoid port/service conflicts.

Create `.env.example` with placeholders only. Never commit `.env`,
passwords, API keys, tokens, or private student data.

Document: - Laragon virtual host/project setup. - Database creation and
migration commands. - Frontend dependency/build commands. -
Queue/storage requirements if used. - Mail setup only as optional
owner-configured settings. - Test database setup.

------------------------------------------------------------------------

# PART 8 --- IMPLEMENTATION ROADMAP (18 ORIGINAL STAGES)

Implement in this order. The project owner expects coding to begin now,
not another analysis-only stage. Each stage should deliver working code
and tests within its scope. The agent may split a stage into small
internal tasks, but must preserve the order and scope.

1.  **Foundation and repository setup:** inspect workspace, verify
    environment, establish Laravel/Vue/MySQL structure, configuration,
    Git safety, health endpoint, README, and baseline tests.
2.  **Database foundation:** implement approved migrations, models,
    relationships, factories, safe seeders, constraints, and ERD/data
    dictionary synchronization.
3.  **Authentication:** login/logout/password reset/account lifecycle
    and secure session/token strategy.
4.  **Design system and public website:** implement tokens, shared
    components, typography, RTL/LTR, responsive public pages, and
    reference-informed visual language.
5.  **Roles and permissions:** implement roles, permissions, middleware,
    policies, scopes, audit foundation, and authorization tests.
6.  **Admin shell/dashboard:** navigation, dashboard using real data,
    operational summaries, empty/loading/error states.
7.  **Academic structure and curriculum:** academic years, six grades,
    terms, subjects, curriculum versions, units, lessons, sources, and
    publication lifecycle.
8.  **Student and parent records:** profiles, account management,
    relationship linking, search, filters, pagination, and audit.
9.  **Groups, enrollment, schedules, sessions:** lifecycle, validation,
    conflict checks, and history.
10. **Lessons and learning materials:** lesson management, file
    metadata/storage, protected preview/download, and authorization.
11. **Live classroom:** manual Meet/Teams/Zoom link management with
    strict enrolled-student access control.
12. **Attendance and lesson progress:** separate workflows, corrections,
    history, and reporting data.
13. **Assignments, question bank, exams, grading:** snapshots,
    objective/manual grading, result approval/publication/correction.
14. **Student portal:** dedicated student theme, own-data scoping,
    lessons, schedules, sessions, progress, attendance, exams, results.
15. **Parent portal:** parent theme, multi-child switcher, authorized
    summaries, notes, and reports.
16. **Notifications and reporting:** in-app notifications, operational
    reports, secure PDF export where practical.
17. **Integration and hardening:** end-to-end workflows, performance,
    security, accessibility, RTL/LTR, regression testing.
18. **Release readiness and handover:** full QA, deployment guide,
    backup/restore guide, admin guide, security summary, known issues,
    final acceptance checklist.

Mobile applications and store release are deferred roadmap items, not
part of these 18 web-platform stages unless separately approved.

## 8.1 Stage control

-   Start implementing Stage 1 immediately after inspection.
-   Work stage by stage in the order above.
-   Do not ask the owner to approve the same analysis again.
-   Do not stop after producing a plan.
-   Do not silently skip a stage.
-   Do not claim a stage is complete if required tests were not run.
-   If a dependency blocks one feature, document the blocker and
    continue independent tasks safely.
-   Before any destructive database action, verify the database is
    disposable/test-only and obtain explicit approval if there is any
    risk to user data.
-   Create a Git checkpoint after each coherent stage when repository
    access and Git identity are configured. Never claim a push occurred
    unless verified.
-   At the end of each stage, provide a concise completion report and
    list the next stage. The owner may review and request changes, but
    the agent should not require repeated approval to perform analysis
    already completed in this document.

------------------------------------------------------------------------

# PART 9 --- QUALITY, TESTING & ACCEPTANCE

## 9.1 Testing expectations

Add tests with each feature, not only at the end.

Backend: - Unit tests for domain/service logic. - Feature/API tests for
routes, validation, authentication, authorization, and workflows. -
Model relationship tests. - Migration tests on a disposable test
database. - Factories/seeders tests. - Snapshot immutability tests. -
File authorization tests. - Report query correctness tests.

Frontend: - Component tests where practical. - API integration
behavior. - Form validation and error handling. - Route and role
navigation checks. - RTL/LTR tests. - Responsive browser tests. -
Accessibility and keyboard navigation.

End-to-end: - Admin creates student/parent and links accounts. - Admin
creates group and enrolls student. - Admin creates session and records
attendance. - Student accesses only own materials and eligible meeting
links. - Student completes exam and sees result only after
publication. - Parent sees only linked child's permitted records. -
Parent cannot access unlinked child or another parent. - Admin
correction actions require permission/reason and are audited.

## 9.2 Security baseline

Review: - Authentication and session handling. - Authorization on every
protected endpoint. - IDOR. - Privilege escalation. - CSRF/CORS as
applicable to deployment architecture. - XSS and output escaping. - SQL
injection via ORM/validated query construction. - Mass assignment. -
File upload/download security. - Rate limiting. - Sensitive data
exposure. - Secure headers and cookie settings appropriate to
environment. - Secrets handling. - Audit logs. - Parent/student
isolation. - Meeting-link protection. - Exam answer/result protection.

Do not claim a formal penetration test unless one was actually
performed.

## 9.3 Accessibility and UX

-   WCAG 2.2 AA target.
-   Keyboard navigation.
-   Visible focus.
-   Labels and accessible names.
-   Contrast.
-   Responsive behavior.
-   Reduced motion.
-   Empty/loading/error/success states.
-   RTL/LTR correctness.
-   Respectful, evidence-based language in student reports.

## 9.4 Final acceptance checklist

The platform is accepted only when the owner can verify:

-   [ ] Public website is polished, responsive, bilingual, and RTL/LTR
    capable.
-   [ ] Admin can manage academic structure and student/parent records.
-   [ ] Six grades are supported.
-   [ ] Pilot can run with one selected grade and group.
-   [ ] Parent/student accounts are separate and linked securely.
-   [ ] Group enrollment and schedules work.
-   [ ] Lessons and protected materials work.
-   [ ] Live links are visible only to eligible enrolled students.
-   [ ] Attendance and lesson progress are separate and correct.
-   [ ] Exams, grading, publication, and historical snapshots work.
-   [ ] Student portal shows only the student's own permitted data.
-   [ ] Parent portal shows only linked children's permitted data.
-   [ ] Internal notes are not leaked to parents.
-   [ ] Reports are accurate and securely exported.
-   [ ] Audit logs exist for sensitive operations.
-   [ ] Automated tests and security checks pass.
-   [ ] Deployment, backup, and restore procedures are documented.
-   [ ] Deferred features have not been silently implemented.
-   [ ] Setup works using the documented Laragon workflow.

------------------------------------------------------------------------

# PART 10 --- DIRECT CODING START PROMPT

## COPY THIS SECTION AS THE FIRST MESSAGE TO CLAUDE CODE OR GOOGLE ANTIGRAVITY

You are now the Senior Full-Stack Engineering Team for Samah Edris
Academy: Solution Architect, Laravel Lead, Vue/TypeScript Lead, MySQL
Database Engineer, UI/UX Engineer, QA Engineer, and Application Security
Engineer.

**Read this entire `SAMAH_EDRIS_ACADEMY_MASTER_HANDOFF.md` file and
treat it as the approved project specification. Start coding
immediately.**

### Mandatory first actions

1.  Inspect the current workspace, Git status/branch, existing files,
    and project structure. Do not overwrite or delete existing work
    blindly.
2.  Inspect the local environment: Windows version, Laragon
    installation/services, PHP, Composer, MySQL/MariaDB, Node.js, npm,
    and Git versions. Report exact detected versions.
3.  Determine whether a Laravel/Vue project already exists. Reuse and
    improve it if sound; do not create a duplicate nested application.
4.  Check compatibility of the chosen Laravel, PHP, Vue, TypeScript,
    Tailwind, and database versions. Use supported stable versions
    compatible with the actual environment.
5.  Identify missing reference images or owner-provided content. Do not
    pretend unavailable assets were inspected.
6.  Create or update `README.md`, `CHANGELOG.md`, `.gitignore`,
    `.env.example`, and the `docs/` structure. Ensure secrets and real
    personal data are excluded from Git.
7.  Provide a short inspection summary, then proceed directly to Stage 1
    implementation in Part 8.

### Implementation behavior

-   Do not repeat the business analysis or ask the owner to approve the
    analysis, database design, permissions matrix, or color palette
    already defined in this file.
-   Do not respond with a plan only.
-   Do not create a React/Node/Firebase production application.
-   Do not change the fixed stack without a real compatibility blocker;
    explain and seek approval before any major stack change.
-   Build working code, not static mockups presented as complete
    functionality.
-   Implement backend validation and authorization; frontend-only
    security is unacceptable.
-   Implement migrations, models, API, Vue pages, and tests in coherent
    increments.
-   Keep documentation synchronized with actual implementation.
-   Use real database-backed metrics. Never fabricate production
    statistics.
-   Use clearly marked demo data only in local development/test
    environments.
-   Never invent official curriculum content or owner-specific business
    facts.
-   Use placeholders for unknown academy address, phone, email, prices,
    policies, and public claims.
-   Do not connect paid services or external APIs without owner approval
    and credentials.
-   Do not deploy, publish, send messages, or push to remote
    repositories without explicit authorization and verified access.
-   Never expose `.env`, credentials, API keys, tokens, passwords, or
    private student information.
-   Do not run destructive database commands against a database unless
    it is verified as disposable/test-only.
-   Do not silently implement deferred roadmap items.

### Start now

Begin Stage 1: repository/environment foundation and working application
bootstrap. Continue through the 18 implementation stages in order,
testing each stage. Do not stop after the initial inspection report. If
an actual blocker prevents a specific task, explain it precisely and
continue with safe independent tasks.

At the end of each stage, report: - Delivered functionality. - Files
created/modified. - Migrations and database status. - Routes/API
endpoints and UI pages delivered. - Exact tests/commands executed and
pass/fail results. - Browser/responsive verification performed. -
Security checks performed. - Known issues and blockers. - Git
checkpoint/commit hash if genuinely created. - Next stage.

**The first coding deliverable is a runnable Laravel + Vue application
foundation configured for the owner's Laragon environment, with a
verified health check and baseline tests. Start implementing it now.**

------------------------------------------------------------------------

# END OF MASTER HANDOFF
