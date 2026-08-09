# 09 — Frontend: Vue 3 + Inertia Structure

Permission-based unified admin panel with two layouts: AdminLayout for `/app/*` routes and FrontendLayout for `/` routes.

## 9.1 Layout Structure

### Admin Layout (Authenticated Panel)
```
Layouts/Admin/
  AdminLayout.vue           — Main admin layout wrapper
  AdminHeader.vue           — Top navigation bar
  AdminSidebar.vue          — Dynamic sidebar with permission-based menus
  MobileMenu.vue            — Responsive mobile navigation
```

### Frontend Layout (Public Website)
```
Layouts/Frontend/
  FrontendLayout.vue        — Main frontend layout wrapper
  Header.vue                — Public website navigation (extracted, uses MobileMenu)
  Footer.vue                — Public website footer
  MobileMenu.vue            — Slide-in responsive mobile navigation panel

Components/Frontend/
  PageHero.vue              — Inner-page header band (eyebrow + title + subtitle)
  SectionHeading.vue        — Eyebrow + heading + sub (centered / left aligned)
  StatCard.vue              — Home hero stats strip items
  CTABand.vue               — Pre-footer admissions call-to-action band
```

### Auth Layout
```
Layouts/
  GuestLayout.vue           — login/register pages
```

## 9.2 Page Structure

### Frontend Pages (`Pages/`)
```
Home.vue                  — Landing page: hero sliders, stats strip, trades, about preview,
                             featured courses, upcoming events, notices
About.vue                 — Institute about page
Courses/Index.vue         — Course listings (was Courses.vue — see note)
Courses/Show.vue          — Course details
Gallery.vue               — Photo gallery
Events.vue                — Events listing
Notice.vue                — Notices listing
Contact.vue               — Contact page
Forms/Admission.vue       — Public admission form
Forms/Trainer.vue         — Public trainer application form
Forms/Bank.vue            — Public bank information form
```

> **Note:** `09` documents a `Pages/FrontEnd/` folder and a `Courses/Index.vue`
> naming; the implemented tree keeps listing pages flat (`Pages/Courses.vue`,
> `Pages/Home.vue`, …) with only the detail page nested (`Pages/Courses/Show.vue`).
> The tree below reflects the **actual** layout as of the 2026-08-03 redesign.

### Admin Pages (`Pages/App/`)

#### DASHBOARD
```
Dashboard/Index.vue
```

#### ACADEMIC
```
Trades/Index.vue
Trades/Create.vue
Trades/Edit.vue
Trades/Show.vue
Trades/Detail/Index.vue

Trainers/Index.vue
Trainers/Create.vue
Trainers/Edit.vue
Trainers/Show.vue
Trainers/Detail/Index.vue
Trainers/Certificates/Index.vue
Trainers/Certificates/Create.vue
Trainers/Bank/Index.vue
Trainers/Bank/Create.vue

Students/Index.vue
Students/Create.vue
Students/Edit.vue
Students/Show.vue
Students/Detail/Index.vue
Students/Bank/Index.vue
Students/Bank/Create.vue

Employees/Index.vue
Employees/Create.vue
Employees/Edit.vue
Employees/Show.vue
Employees/Detail/Index.vue
Employees/Bank/Index.vue
Employees/Bank/Create.vue
```

#### FINANCE
```
Assets/Index.vue
Assets/Create.vue
Assets/Edit.vue
ExpenseCategories/Index.vue
ExpenseCategories/Create.vue
ExpenseCategories/Edit.vue
Expenses/Index.vue
Expenses/Create.vue
Expenses/Edit.vue
```

#### INSTITUTE
```
Institute/Index.vue
Institute/Detail/Index.vue
Institute/Bank/Index.vue
Institute/Docs/Index.vue
Institute/Docs/Create.vue
```

#### USER MANAGEMENT
```
Users/Index.vue
Users/Create.vue
Users/Edit.vue
Roles/Index.vue
Roles/Edit.vue
```

#### WEBSITE CMS
```
Web/Hero/Index.vue
Web/Hero/Create.vue
Web/Hero/Edit.vue
Web/About/Index.vue
Web/About/Edit.vue
Web/Courses/Index.vue
Web/Courses/Create.vue
Web/Courses/Edit.vue
Web/GalleryCategories/Index.vue
Web/GalleryCategories/Create.vue
Web/Gallery/Index.vue
Web/Gallery/Create.vue
Web/Events/Index.vue
Web/Events/Create.vue
Web/Events/Edit.vue
Web/Notice/Index.vue
Web/Notice/Create.vue
Web/Notice/Edit.vue
Web/SocialLinks/Index.vue
Web/SocialLinks/Create.vue
```

#### FORMS
```
Forms/Admissions/Index.vue
Forms/Admissions/Show.vue
Forms/Trainers/Index.vue
Forms/Trainers/Show.vue
Forms/Bank/Index.vue
Forms/Bank/Show.vue
```

#### SETTINGS & PROFILE
```
Settings/Index.vue
Profile/Edit.vue
```

### Auth Pages (`Pages/Auth/`)
```
Login.vue                  — phone + password login
ForgotPassword.vue         — enter phone, receive OTP
ResetPassword.vue          — enter OTP + new password
```

## 9.3 Total Page Count

| Section | Pages |
|---------|-------|
| Frontend (public pages + course detail) | 8 |
| Public forms | 3 |
| Dashboard | 1 |
| Academic (Trades, Trainers, Students, Employees) | 27 |
| Finance | 9 |
| Institute | 5 |
| User Management | 5 |
| Website CMS | 20 |
| Forms | 6 |
| Settings & Profile | 2 |
| Auth | 3 |
| **Total** | **~89** |

## 9.4 Forms & Validation

- `useForm()` for every create/edit page
- Server-side validation via Form Requests auto-populates `form.errors.*`
- Phone input masked to `01XXXXXXXXX` (11 digits, BD format)
- Phone validation regex: `/^(013|014|015|016|017|018|019)\d{8}$/`
