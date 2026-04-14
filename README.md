# DocFlow — Document Approval Workflow

> **Domain Course 5 · Final Project** | Laravel 12 · Vue 3 · Inertia.js  
> Deadline: April 14, 2026

---

## 📋 Project Overview

**DocFlow** is a multi-level document approval workflow system. Users can submit documents (memos, reports, contracts, policies, requests) which then route through sequential approval levels. Each approver must act before the document advances to the next level.

### Core Features
- Multi-level approval chain (up to 3 levels)
- Role-based access control (Admin / Approver / Submitter)
- Full document CRUD via Inertia.js pages
- Real-time approval queue per approver
- Audit trail with remarks per approval action
- Public REST API consumed via Axios on the landing page
- SEO meta tags on every page using Inertia `<Head>`

---

## ✅ Rubric Coverage

| Category | Criteria | Implementation | Points |
|---|---|---|---|
| **Functional** | CRUD using Inertia Pages | `DocumentController` → `Documents/Index,Create,Show,Edit.vue` | 15 |
| | Middleware Implementation | `RoleMiddleware` on `/approvals` (approver,admin) and `/users` (admin) + `auth` on all app routes | 10 |
| | Data Passing Laravel → Vue | All controllers use `Inertia::render('Page', [...props])` | 10 |
| | Public API + Axios | `GET /api/documents/stats` & `/api/documents/recent` consumed by `Welcome.vue` via `axios.get()` | 5 |
| **Frontend** | Landing Page | `Welcome.vue` — dark hero, live API stats, features, workflow steps | 5 |
| | Application Pages | Dashboard, Documents (Index/Create/Show/Edit), Approvals, Users (Index/Create/Edit) | 5 |
| | Inertia Head | `<Head>` used in every Vue page with `<title>` | 5 |
| | SEO | `<meta name="description">` and `<meta name="keywords">` on every page | 5 |
| **Database** | Database Design | 4 tables: `users`, `documents`, `approval_assignments`, `approval_logs` | 5 |
| | Seeders | `DatabaseSeeder` with 5 users + 5 documents in various states | 5 |
| | API Endpoint | `Api\StatsController` with `/api/documents/stats` and `/api/documents/recent` | 5 |
| **Code Quality** | Laravel Practices | Form Requests, Policies, Service-style methods, proper MVC structure | 5 |
| | Vue + Inertia | `useForm`, `defineProps`, `usePage`, `<Link>`, `<Head>` throughout | 5 |
| | Clean Code | Consistent naming, inline comments, readable methods | 5 |
| **Deployment** | Repository Submission | Public GitHub repo with this README | 3 |
| | Completeness | All features implemented and functional | 2 |
| **Presentation** | Demo Clarity | See Demo Script below | 2 |
| | Functionality Showcase | Show full approval lifecycle during demo | 2 |
| | Time Management | Within 3 minutes | 1 |

---

## 🗃️ Database Schema

```
users
├── id, name, email, password
├── role (admin | approver | submitter)
├── department
└── timestamps

documents
├── id, title, document_number (auto-generated, e.g. REP-2025-0001)
├── description, type, priority, status
├── file_path, file_name
├── submitted_by (FK → users)
├── current_level, required_levels
├── submitted_at
└── timestamps, soft_deletes

approval_assignments
├── id, document_id (FK), approver_id (FK → users)
├── level (1, 2, or 3)
├── status (pending | approved | rejected)
└── timestamps

approval_logs
├── id, document_id (FK), approver_id (FK → users)
├── level, action (approved | rejected | recalled | requested_revision)
├── remarks
└── timestamps
```

---

## 🚀 Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8+ or SQLite

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/docflow.git
cd docflow

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file and configure
cp .env.example .env
php artisan key:generate

# 5. Configure your database in .env
#    For MySQL:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=docflow
#    DB_USERNAME=root
#    DB_PASSWORD=

#    For SQLite (quick start):
#    DB_CONNECTION=sqlite
#    touch database/database.sqlite

# 6. Run migrations and seed demo data
php artisan migrate --seed

# 7. Create storage symlink (for file uploads)
php artisan storage:link

# 8. Build frontend assets
npm run build

# 9. Start the dev server
php artisan serve
```

Visit `http://localhost:8000`

### Development (hot reload)

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

---

## 👥 Demo Accounts (from Seeder)

| Role | Email | Password | Access |
|---|---|---|---|
| **Admin** | admin@docflow.test | password | Everything + User Management |
| **Approver** | approver1@docflow.test | password | Approvals + Documents |
| **Approver** | approver2@docflow.test | password | Approvals + Documents |
| **Submitter** | submitter1@docflow.test | password | Submit Documents |
| **Submitter** | submitter2@docflow.test | password | Submit Documents |

---

## 🔌 Public API Endpoints

No authentication required. Consumed by the landing page via `axios`.

| Method | URL | Description |
|---|---|---|
| GET | `/api/documents/stats` | Aggregate system stats (totals by status, type) |
| GET | `/api/documents/recent` | Last 5 approved documents |

**Example Response — `/api/documents/stats`:**
```json
{
  "success": true,
  "data": {
    "total_documents": 5,
    "approved": 1,
    "pending": 2,
    "rejected": 1,
    "total_users": 5,
    "approvers": 3,
    "documents_by_type": { "report": 1, "request": 1, "policy": 1, "contract": 1, "memo": 1 },
    "documents_by_status": { "approved": 1, "under_review": 1, "pending": 1, "rejected": 1, "draft": 1 }
  },
  "message": "DocFlow system statistics"
}
```

---

## 🔐 Middleware & Roles

```php
// web.php
Route::middleware(['auth', 'verified'])->group(function () {
    // All authenticated routes

    Route::middleware('role:approver,admin')->group(function () {
        // Approvals — only approvers and admins
    });

    Route::middleware('role:admin')->group(function () {
        // User management — admins only
    });
});
```

`RoleMiddleware` checks `auth()->user()->role` and aborts with 403 if unauthorized.

---

## 📄 Document Lifecycle

```
[Draft] → (Submit) → [Pending]
                          ↓
                    Level 1 Approver
                    ↙           ↘
              Approved          Rejected → [Rejected] ✗
                  ↓
            Level 2 Approver (if required)
                  ↓
            ... (up to 3 levels)
                  ↓
              [Approved] ✓

[Pending / Under Review] → (Recall by Submitter) → [Recalled]
```

---

## 📂 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/StatsController.php       ← Public API
│   │   ├── DashboardController.php
│   │   ├── DocumentController.php        ← Full CRUD
│   │   ├── ApprovalController.php        ← Approve/Reject
│   │   └── UserController.php            ← Admin CRUD
│   ├── Middleware/
│   │   ├── HandleInertiaRequests.php     ← Shares global props
│   │   └── RoleMiddleware.php            ← Route protection
│   └── Requests/
│       ├── StoreDocumentRequest.php
│       └── UpdateDocumentRequest.php
├── Models/
│   ├── User.php
│   ├── Document.php
│   ├── ApprovalAssignment.php
│   └── ApprovalLog.php
└── Policies/
    └── DocumentPolicy.php

database/
├── migrations/
│   ├── ..._add_role_to_users_table.php
│   ├── ..._create_documents_table.php
│   └── ..._create_approval_tables.php
└── seeders/
    └── DatabaseSeeder.php               ← 5 users + 5 documents

resources/js/
├── app.js                               ← Inertia + Vue 3 entry
├── Components/
│   └── Badge.vue                        ← Reusable status badge
├── Layouts/
│   └── AppLayout.vue                    ← Sidebar layout
└── Pages/
    ├── Welcome.vue                      ← Landing page (Axios API)
    ├── Dashboard.vue
    ├── Documents/
    │   ├── Index.vue                    ← List + filters + pagination
    │   ├── Create.vue                   ← useForm, file upload
    │   ├── Show.vue                     ← Approval trail, actions
    │   └── Edit.vue
    ├── Approvals/
    │   └── Index.vue                    ← Pending queue + history
    └── Users/
        ├── Index.vue                    ← Admin only
        ├── Create.vue
        └── Edit.vue

routes/
└── web.php                              ← All routes with middleware
```

---

## 🎬 3-Minute Demo Script

> Practice this to stay within time:

**0:00–0:30 — Landing Page**
- Show landing page at `/`
- Point out API stats loading via Axios (`/api/documents/stats`)
- Point out the workflow steps section

**0:30–1:00 — Login & Dashboard**
- Login as `admin@docflow.test`
- Show dashboard stats, recent documents, activity feed

**1:00–1:45 — Document CRUD**
- Click "New Document" → fill form → assign 2 approvers → Create
- Show the created document (Draft status)
- Click "Submit for Approval" → status → Pending

**1:45–2:30 — Approval Flow**
- Logout → Login as `approver1@docflow.test`
- Go to Approvals → document appears in queue
- Click "Review & Act" → Approve with remarks
- Document advances to Level 2
- Logout → Login as `approver2@docflow.test` → Approve → **Approved!**

**2:30–3:00 — Admin: User Management**
- Login as Admin → Go to Users
- Show the role-based table
- Briefly show Create User form (role, department fields)
- Close with: middleware protection demo — try visiting `/users` as a submitter → 403

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 |
| Frontend | Vue 3 (Composition API) |
| SPA Bridge | Inertia.js v2 |
| Styling | Tailwind CSS v3 |
| HTTP Client | Axios (API consumption) |
| Build Tool | Vite 5 |
| Database | MySQL / SQLite |
| Auth Scaffolding | Laravel Breeze (Inertia preset) |
