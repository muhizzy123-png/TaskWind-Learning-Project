# TaskWind: Laravel Task Manager (Learning Project)

A small team task manager whose flow runs smoothly, like the wind. It is built to be **studied and taken apart**. The goal is to show a Laravel request from end to end, not to offer a full feature set.

## Domain Concept
- A **User** can belong to several **Teams**
- A **Team** has many **Projects**
- A **Project** holds **Tasks**
- A **Task** has an assignee, status, priority, deadline and **Comments**

```
User ──< TeamUser >── Team ──< Project ──< Task ──< Comment
                                            │
                                            └── assignee (User)
```

## Main Features
| Feature | Laravel components covered |
|---|---|
| Register / login | Breeze, `auth` middleware |
| CRUD for Team, Project, Task | Resource Controller, Form Request, Route Model Binding |
| Access rights (owner/member) | Policy, Gate |
| Assign task → notification | Event, Listener, Notification (mail + database) |
| Background email | Queue, Job |
| Daily deadline reminder | Task Scheduler, Artisan Command |
| Task activity log | Model Observer |
| Task filter & search | Query Scope, Pagination |
| REST API | API Resource, Sanctum |
| Testing | Pest, Factory, Seeder |

## Example Flow to Trace
**"Assign a task to a user"**
```
Route → Middleware(auth) → TaskController@update
  → UpdateTaskRequest (validation)
  → TaskPolicy@update (authorization)
  → TaskService::assign()
  → event(TaskAssigned)
      → SendTaskAssignedNotification (listener, queued)
      → ActivityLog via TaskObserver
  → redirect / TaskResource (API)
```

## Folder Structure (beyond Laravel defaults)
```
app/
├── Events/          TaskAssigned
├── Listeners/       SendTaskAssignedNotification
├── Notifications/   TaskAssignedNotification, DeadlineReminder
├── Observers/       TaskObserver
├── Policies/        TeamPolicy, ProjectPolicy, TaskPolicy
├── Services/        TaskService
├── Http/Requests/   Store/Update*Request
├── Http/Resources/  TaskResource, ProjectResource
└── Console/Commands SendDeadlineReminders
```
