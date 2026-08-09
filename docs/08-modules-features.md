# 08 — Modules & Business Logic

## 8.1 Trades
- Trades represent the courses/programs the institute offers (e.g., Computer Training, Electrical).
- Auto-generated `code` field for internal reference.
- `start_date` / `end_date` track batch/session duration.
- Each trade has one assigned trainer via `trade_details`.
- Trades appear on the public website under Courses listing.

## 8.2 Trainers
- Trainers are users with `user_type=trainer` — they can log in.
- Creating a trainer creates a `users` row + `trainers` profile in one transaction.
- Each trainer is assigned to one trade (`trade_id`) — scoping their access.
- Trainers hold certificates (qualifications, licenses) stored in `trainer_certificates`.
- Bank information stored in `trainer_bank_information` for payroll.
- Personal details in `trainer_details`.

## 8.3 Students
- Students are **standalone records** — no user account, no login.
- Each student is optionally linked to a trade.
- Personal details in `student_details` (including Bengali names, guardian info).
- Bank information stored in `student_bank_information` (for stipend/scholarship).

## 8.4 Employees
- Employees are **standalone records** — no user account, no login.
- Have auto-generated `employee_code`, `designation`, `department`.
- Personal details in `employee_details`.
- Bank information stored in `employee_bank_information` for payroll.

## 8.5 Institute
- Single-institute management (no multi-tenancy).
- Institute profile with contact info, description, registration details.
- Bank information for institute accounts.
- Legal documents (trade licenses, registration certificates) stored in `institute_legal_documents`.

## 8.6 Assets & Expenses
- **Assets**: Institute property tracking (purchase date, value, quantity, type).
- **Expense Categories**: Classification categories for expenses (e.g., Utilities, Maintenance).
- **Expenses**: Operational expense tracking with category, amount, date.

## 8.7 Public Website (CMS)
- **Hero Sliders**: Rotating banner images with CTAs on the homepage.
- **About**: Institute information page.
- **Courses**: Public listing of trades/courses offered.
- **Gallery Categories**: Album/collection grouping for gallery images.
- **Gallery**: Photo gallery organized by category.
- **Events**: Upcoming and past events with dates/locations.
- **Notice**: Published notices/announcements with attachments.

## 8.8 Public Forms
- **Student Admission Form**: Public registration form for prospective students (linked to a trade).
- **Trainer Form**: Public application form for prospective trainers (linked to a trade).
- **Student Bank Information Form**: Online bank information submission (linked to a trade).

## 8.9 Social Links
- Configurable social media links (Facebook, YouTube, LinkedIn, etc.) displayed on the website footer.
