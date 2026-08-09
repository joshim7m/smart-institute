# 02 — Menu / Navigation Structure

Permission-based menu system. Sidebar menus are dynamically rendered based on user permissions. All admin routes use `app.*` prefix under `/app`.

---

## Menu Groups (Admin view)

```
DASHBOARD
  └─ Dashboard

ACADEMIC
  ├─ Trades
  ├─ Trainers
  ├─ Students
  ├─ Employees

FORMS
  ├─ Student Admission
  ├─ Trainer Form
  ├─ Student Bank Information

FINANCE
  ├─ Assets
  ├─ Expense
  ├─ Expenses

INSTITUTE
  ├─ Institute
  ├─ Institute Bank Information
  ├─ Institute Legal Documents

USER MANAGEMENT
  ├─ Users
  ├─ Roles

WEBSITE
  ├─ Hero Sliders
  ├─ About
  ├─ Courses
  ├─ Gallery
  ├─ Gallery
  ├─ Events
  ├─ Notice
  ├─ Social Links

FOOTER (always visible)
  ├─ Settings
  ├─ Profile
  └─ Logout
```

## Page → Route Name Mapping

### Public Website

| Menu Item | Route Name | Page |
|-----------|-----------|------|
| Home | `home` | `FrontEnd/Home/Index.vue` |
| Courses | `courses` | `FrontEnd/Courses/Index.vue` |
| About | `about` | `FrontEnd/About/Index.vue` |
| Gallery | `gallery` | `FrontEnd/Gallery/Index.vue` |
| Notice | `notice` | `FrontEnd/Notice/Index.vue` |
| Events | `events` | `FrontEnd/Events/Index.vue` |
| Contact | `contact` | `FrontEnd/Contact/Index.vue` |

### Admin Panel

| Menu Item | Route Name | Page |
|-----------|-----------|------|
| Dashboard | `app.dashboard` | `App/Dashboard/Index.vue` |
| Trades | `app.trades.index` | `App/Trades/Index.vue` |
| Add Trade | `app.trades.create` | `App/Trades/Create.vue` |
| Edit Trade | `app.trades.edit` | `App/Trades/Edit.vue` |
| Trade Detail | `app.trades.detail.index` | `App/Trades/Detail/Index.vue` |
| Trainers | `app.trainers.index` | `App/Trainers/Index.vue` |
| Add Trainer | `app.trainers.create` | `App/Trainers/Create.vue` |
| Edit Trainer | `app.trainers.edit` | `App/Trainers/Edit.vue` |
| Trainer Detail | `app.trainers.detail.index` | `App/Trainers/Detail/Index.vue` |
| Trainer Certificates | `app.trainers.certificates.index` | `App/Trainers/Certificates/Index.vue` |
| Trainer Bank | `app.trainers.bank.index` | `App/Trainers/Bank/Index.vue` |
| Students | `app.students.index` | `App/Students/Index.vue` |
| Add Student | `app.students.create` | `App/Students/Create.vue` |
| Edit Student | `app.students.edit` | `App/Students/Edit.vue` |
| Student Detail | `app.students.detail.index` | `App/Students/Detail/Index.vue` |
| Student Bank | `app.students.bank.index` | `App/Students/Bank/Index.vue` |
| Employees | `app.employees.index` | `App/Employees/Index.vue` |
| Add Employee | `app.employees.create` | `App/Employees/Create.vue` |
| Edit Employee | `app.employees.edit` | `App/Employees/Edit.vue` |
| Employee Detail | `app.employees.detail.index` | `App/Employees/Detail/Index.vue` |
| Employee Bank | `app.employees.bank.index` | `App/Employees/Bank/Index.vue` |
| Assets | `app.assets.index` | `App/Assets/Index.vue` |
| Add Asset | `app.assets.create` | `App/Assets/Create.vue` |
| Expenses | `app.expenses.index` | `App/Expenses/Index.vue` |
| Add Expense | `app.expenses.create` | `App/Expenses/Create.vue` |
| Institute | `app.institute.index` | `App/Institute/Index.vue` |
| Institute Details | `app.institute.detail.index` | `App/Institute/Detail/Index.vue` |
| Institute Bank | `app.institute.bank.index` | `App/Institute/Bank/Index.vue` |
| Institute Documents | `app.institute.docs.index` | `App/Institute/Docs/Index.vue` |
| Users | `app.users.index` | `App/Users/Index.vue` |
| Add User | `app.users.create` | `App/Users/Create.vue` |
| Roles | `app.roles.index` | `App/Roles/Index.vue` |
| Hero Sliders | `app.web.hero.index` | `App/Web/Hero/Index.vue` |
| About | `app.web.about.index` | `App/Web/About/Index.vue` |
| Courses (Web) | `app.web.courses.index` | `App/Web/Courses/Index.vue` |
| Gallery | `app.web.gallery.index` | `App/Web/Gallery/Index.vue` |
| Events | `app.web.events.index` | `App/Web/Events/Index.vue` |
| Notice | `app.web.notice.index` | `App/Web/Notice/Index.vue` |
| Social Links | `app.web.social-links.index` | `App/Web/SocialLinks/Index.vue` |

### Forms

| Menu Item | Route Name | Page |
|-----------|-----------|------|
| Student Admission | `app.forms.admissions.index` | `App/Forms/Admissions/Index.vue` |
| Trainer Form | `app.forms.trainers.index` | `App/Forms/Trainers/Index.vue` |
| Student Bank Form | `app.forms.bank.index` | `App/Forms/Bank/Index.vue` |

### Settings & Profile

| Menu Item | Route Name | Page |
|-----------|-----------|------|
| Settings | `app.settings.index` | `App/Settings/Index.vue` |
| Profile | `app.profile.edit` | `App/Profile/Edit.vue` |
