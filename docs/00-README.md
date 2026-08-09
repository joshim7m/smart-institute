# Smart Institute — (NSDA) Training Provider Management Platform

### Technical Documentation — Laravel + MySQL + Inertia.js + Vue 3

This `docs/` folder contains the full build documentation for an NSDA training provider management platform.

## Architecture Summary

Permission-based unified admin panel at `/app` with two layouts:

- **AdminLayout**: AdminHeader, AdminSidebar, MobileMenu — Admin Panel
- **FrontendLayout**: Header, Footer, MobileMenu — Public Website

Sidebar menus and page access are dynamically shown based on user permissions.

## URL Structure

| Section | URL Pattern | Layout | Description |
|---------|-------------|--------|-------------|
| **Public Website** | `/` | FrontendLayout | Landing page, course listings, admission forms |
| **Admin Login** | `/app/login` | GuestLayout | Authentication |
| **Admin Dashboard** | `/app/dashboard` | AdminLayout | Main admin panel |
| **Admin Logout** | `/app/logout` | — | Session termination |
| **Admin Pages** | `/app/*` | AdminLayout | All admin functionality |

## How to Read This Folder

| # | File | Contents |
|---|------|----------|
| 00 | `00-README.md` | This index |
| 01 | `01-application-overview.md` | Product overview, actors, layout architecture |
| 02 | `02-menu-structure.md` | Menu/navigation tree per user type |
| 03 | `03-database-schema.md` | **Complete MySQL schema** — every table, columns, relationships |
| 04 | `04-tech-architecture.md` | Project structure, Inertia + Vue 3 setup |
| 05 | `05-auth-roles-permissions.md` | Auth, Spatie roles/permissions, access control |
| 06 | `06-installation-setup.md` | Local & production setup |
| 07 | `07-routes-controllers.md` | Route map, controller structure |
| 08 | `08-modules-features.md` | Business logic per module |
| 09 | `09-frontend-vue-structure.md` | Vue 3 + Inertia pages/layouts |
| 10 | `10-deployment-checklist.md` | Production deployment, queues, backups |
| 11 | `11-design-system.md` | Color schema, typography, spacing, component patterns |
| 12 | `12-artisan-commands.md` | Artisan commands for model/migration/seeder generation |
| 13 | `13-Progress-Tracker.md` | Project tasks, current status, completed work |
