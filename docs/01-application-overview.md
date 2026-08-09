# 01 — Application Overview

## 1.1 What this application is

An **NSDA Training Provider Management Platform** that lets an institute run its entire operation online:

- Trade (course/program) management with trainer assignment
- Student admission, records, and bank information
- Trainer & employee management with certificates and bank details
- Institute profile with legal documents and bank accounts
- Asset and expense tracking with categories
- A branded public website with CMS (Hero, About, Courses, Gallery, Events, Notice)
- Public admission & trainer application forms
- Permission-based menu visibility

## 1.2 Actors / User Types

Only users with login access:

| User Type | Primary User | Purpose |
|-----------|-------------|---------|
| **Admin** | Center owner | Full control on all modules |
| **Manager** | Admin staff | Limited modules via Spatie permissions |
| **Trainer** | Trainer | Scoped access to assigned trade |

Students and Employees are **standalone data records** — they do not have user accounts or login access.

## 1.3 Layout Architecture

The application uses two layouts — see `04-tech-architecture.md` for details and `11-design-system.md` for visual design tokens.

## 1.4 Module-Based/Permission-Based Menu Visibility
