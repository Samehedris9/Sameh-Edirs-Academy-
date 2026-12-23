# Authentication Architecture (`/api/v1`)

## Overview
Samah Edris Academy uses **username-based authentication** (`email` is optional) backed by **Laravel Sanctum** and the existing Stage 2 identity tables (`users`, `roles`, `permissions`, `student_profiles`, `parent_profiles`, `parent_student`, `audit_logs`).

## Active Roles
Only four roles are active:
- `super_admin` (Staff)
- `admin` (Staff, least-privilege baseline from `RolePermissionSeeder`)
- `student` (Student, ownership-scoped)
- `parent` (Parent, active-link ownership-scoped)

## Dual Sanctum Transport
1. **First-party Vue SPA (default):**
   - Calls `GET /sanctum/csrf-cookie` to receive the `XSRF-TOKEN` cookie.
   - Calls `POST /api/v1/auth/login` with `credentials: 'same-origin'`.
   - Authenticates via the `web` session guard (`HttpOnly`, `SameSite=Lax`), regenerates the session ID on login, and invalidates the session on logout.
   - Never returns or stores a raw Bearer token in `localStorage` or `sessionStorage`.
2. **API / Mobile Clients:**
   - Non-stateful clients may pass `token: true` and `device_name` to `POST /api/v1/auth/login` to receive a prefixed (`sea_`), expiring Sanctum personal access token (`SANCTUM_TOKEN_EXPIRATION`, default 7 days).
   - Logout revokes the current token; password change revokes other tokens; disabling an account revokes all tokens and active sessions.

## Email-Free Password Recovery
Because students and parents may not have email addresses and no paid SMS/WhatsApp services are enabled:
1. Authenticated users change their own password via `POST /api/v1/auth/password/change` (`current_password` required).
2. Unauthenticated users may submit `POST /api/v1/auth/password/recovery-request` with their `username`. The endpoint always returns `202` with a generic message to prevent account enumeration.
3. An authorized administrator (`users.update` permission; Admins cannot recover Super Admins) issues a short-lived one-time recovery code via `POST /api/v1/admin/users/{user}/recovery-code`. Only the SHA-256 hash (`token_hash`) is stored.
4. The user completes recovery via `POST /api/v1/auth/password/recover` with `username`, `recovery_code`, and `password` (`confirmed`). Failed attempts are rate-limited and locked after 5 wrong tries.
