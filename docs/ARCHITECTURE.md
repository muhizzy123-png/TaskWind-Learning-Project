# TaskWind Architecture

This document takes TaskWind apart layer by layer. It separates what **exists now** (Laravel 12 + Breeze, milestone BE-1/FE-1) from what is **planned** in later milestones.

Diagrams: [`taskwind.drawio`](taskwind.drawio). Open it at <https://app.diagrams.net> or with the draw.io VS Code extension. It has two pages: **Architecture** and **User Flow**.

---

## 1. Big picture

TaskWind is a **server-rendered monolith**: one Laravel app renders HTML with Blade, keeps state in one SQLite database, and runs background work through a database-backed queue. A JSON API (Sanctum) is added at the end for other clients.

```
Browser ──HTTP──▶ public/index.php ──▶ Middleware ──▶ Router ──▶ Controller
                                                                │
          ┌──────────────── Form Request (validate) ◀───────────┤
          ├──────────────── Policy (authorize)     ◀───────────┤
          └──────────────── Service (business logic)◀──────────┘
                                   │
                         Eloquent Models ──▶ SQLite
                                   │
                    Events / Observers ──▶ Queue (jobs table) ──▶ Notifications
```

## 2. Layers

| # | Layer | Responsibility | Exists now | Planned |
|---|---|---|---|---|
| 1 | **Client** | Show pages, send forms | Blade views for auth, profile, dashboard; Tailwind; Alpine.js (Breeze dropdowns) | Team/Project/Task pages, Kanban (Alpine drag & drop), notification bell |
| 2 | **Entry point** | Boot the framework | `public/index.php`, `bootstrap/app.php` | Register `api.php` routes, Sanctum |
| 3 | **Middleware** | Filter every request | `web` group (session, cookies, CSRF), `auth`, `verified`, `guest`, `throttle` (login) | `can:` policy middleware, `auth:sanctum` |
| 4 | **Routing** | Map URL → controller | `routes/web.php`, `routes/auth.php`, `routes/console.php` | Resource routes for teams/projects/tasks/comments, `routes/api.php` |
| 5 | **Controllers** | Thin coordinators | `ProfileController`, 9 `Auth\*` controllers | `TeamController`, `ProjectController`, `TaskController`, `CommentController`, `Api\*` |
| 6 | **Form Requests** | Validate input | `LoginRequest` (incl. rate limit), `ProfileUpdateRequest` | `Store/Update{Team,Project,Task}Request`, `StoreCommentRequest` |
| 7 | **Policies** | Decide "may this user do this?" | — | `TeamPolicy`, `ProjectPolicy`, `TaskPolicy` |
| 8 | **Services** | Business rules that touch several models | — | `TaskService` (assign, change status) |
| 9 | **Models** | Data + relations | `User` | `Team`, `Project`, `Task`, `Comment`, `ActivityLog`; `team_user` pivot with role |
| 10 | **Side effects** | Work that reacts to changes | — | `TaskAssigned` event → listener; `TaskObserver` → activity log; `TaskAssignedNotification`, `DeadlineReminder` |
| 11 | **Background** | Work outside the request | `jobs` + `failed_jobs` tables, `QUEUE_CONNECTION=database` | `php artisan queue:work`, scheduler running `SendDeadlineReminders` daily |
| 12 | **Storage** | Persistence | SQLite (`database/database.sqlite`): users, sessions, cache, jobs | Domain tables (see §4) |

## 3. Request lifecycle (what really happens today)

Example: **`POST /login`**

1. `public/index.php` boots the app from `bootstrap/app.php`.
2. The `web` middleware group starts the session (stored in the `sessions` table) and checks the CSRF token.
3. `routes/auth.php` sends the request to `AuthenticatedSessionController@store`, inside the `guest` middleware.
4. Laravel resolves `LoginRequest`. It validates email/password, applies a **rate limit of 5 tries**, then calls `Auth::attempt()`.
5. On success the session ID is regenerated (protection against session fixation) and the user is redirected to `/dashboard`.
6. `/dashboard` passes `auth` and `verified`, then renders `dashboard.blade.php` inside `layouts/app.blade.php`.

> Note: `User` does **not** implement `MustVerifyEmail` yet, so `verified` always passes. Turning it on is a one-line change in `app/Models/User.php`.

## 4. Planned data model

```
users ──< team_user >── teams ──< projects ──< tasks ──< comments
                (role: owner|member)              │
                                                  ├── assignee_id → users
                                                  ├── creator_id  → users
                                                  └──< activity_logs
notifications (Laravel's polymorphic table, per user)
```

`tasks` fields: `title`, `description`, `status` (todo / in_progress / done), `priority` (low / medium / high), `due_date`, `position` (order on the Kanban board).

## 5. Target flow to trace: "assign a task"

```
PATCH /tasks/{task}
 → middleware: web, auth
 → TaskController@update
 → UpdateTaskRequest        validation
 → TaskPolicy@update        only team members may edit
 → TaskService::assign()    sets assignee_id, saves
     ├─ TaskObserver@updated   → ActivityLog row ("Budi assigned Sari")
     └─ event(TaskAssigned)
          → SendTaskAssignedNotification (ShouldQueue)
               → jobs table → queue:work
               → TaskAssignedNotification via mail + database
 → redirect back with flash message
```

## 6. Configuration that shapes the architecture

| Setting (`.env`) | Value | Why it matters |
|---|---|---|
| `DB_CONNECTION` | `sqlite` | Zero setup; one file. Switch to MySQL with no code change. |
| `SESSION_DRIVER` | `database` | Sessions live in the `sessions` table. |
| `QUEUE_CONNECTION` | `database` | Jobs wait in `jobs` until a worker runs. No Redis needed. |
| `CACHE_STORE` | `database` | Cache lives in the `cache` table. |
| `MAIL_MAILER` | `log` | Emails are written to `storage/logs/laravel.log` instead of being sent. |

## 7. Design decisions

- **Thin controllers, fat services.** Controllers only coordinate. Rules that span several models live in `TaskService`, so the same rule serves both web and API.
- **Authorization in Policies, not `if` blocks.** One place to read "who may do what".
- **Side effects through Events and Observers.** Assigning a task does not need to know about emails or logs. That keeps each piece small enough to study on its own.
- **Everything database-backed.** Sessions, cache and queue all use SQLite, so the whole system runs on a laptop with only PHP.
- **Monolith first, API last.** The API reuses the same Services and Policies and only adds API Resources and Sanctum.
