# API endpoints (`/api/v1`)

## Health
- `GET /api/v1/health` — Public, 60 req/min. Returns `200` (`status: ok`) or `503` (`status: degraded`).

## Authentication
- `GET /sanctum/csrf-cookie` — Sets `XSRF-TOKEN` cookie for SPA requests.
- `POST /api/v1/auth/login` — Username + password login (rate-limited: 5/min per username+IP, 25/min per IP).
- `POST /api/v1/auth/password/recovery-request` — Public, anti-enumeration `202` response.
- `POST /api/v1/auth/password/recover` — Completes email-free recovery using an admin-issued one-time code.
- `GET /api/v1/auth/me` — Authenticated active user context (`auth:sanctum`, `active`).
- `POST /api/v1/auth/logout` — Revokes session or current Bearer token (`auth:sanctum`, `active`).
- `POST /api/v1/auth/password/change` — Authenticated self-service password change (`auth:sanctum`, `active`).

## Student & Parent Isolation
- `GET /api/v1/student/profile` — Student-only (`account_type:student`).
- `GET /api/v1/students/{student}` — Governed by `StudentProfilePolicy` (owner student, active linked parent, or staff with `students.view`).
- `GET /api/v1/parent/children` — Parent-only (`account_type:parent`), lists active linked children only.
- `GET /api/v1/parent/children/{student}` — Parent-only, enforces active `parent_student` link via `StudentProfilePolicy`.

## Administration
- `GET /api/v1/admin/users` — Staff with `users.view`.
- `POST /api/v1/admin/users/{user}/disable` — Staff with `users.disable` (withheld from Admin baseline).
- `GET /api/v1/admin/recovery-requests` — Staff with `users.view`.
- `POST /api/v1/admin/users/{user}/recovery-code` — Staff with `users.update`.
