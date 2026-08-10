# 03 — Database Schema (Laravel / Eloquent / MySQL)

Engine: InnoDB, charset: `utf8mb4`, collation: `utf8mb4_unicode_ci`.

---

## Entity Relationship Summary

```
Modules ──→ Roles ──→ Permissions  (Spatie)

Users (admin|manager|trainer login) ──→ UserDetail

Trades ──→ TradeDetail
Trainers ──→ TrainerDetail, TrainerCertificate, TrainerBankInformation
           └── users (via user_id for login)

Students (standalone, no login)
  ──→ StudentDetail, StudentBankInformation

Employees (standalone, no login)
  ──→ EmployeeDetail, EmployeeBankInformation

Institutes ──→ InstituteDetail, InstituteBankInformation, InstituteLegalDocument

Settings (standalone, key-value: name → value)

Assets (standalone)
Expenses ──→ ExpenseCategory

Website ──→ Hero, About, Courses, GalleryCategory → Gallery,
            Events, Notice,
            StudentAdmissionForm, TrainerForm, StudentBankInformationForm,
            SocialLinkSettings
```

---

## Tables

### modules

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| slug | varchar(255) | NOT NULL, UNIQUE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### roles (Spatie)

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| guard_name | varchar(255) | NOT NULL |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### permissions (Spatie)

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| guard_name | varchar(255) | NOT NULL |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### model_has_roles (Spatie pivot)

| Column | Type | Constraints |
|--------|------|-------------|
| role_id | bigint unsigned | PK, FK → roles |
| model_type | varchar(255) | PK |
| model_id | bigint unsigned | PK |

### model_has_permissions (Spatie pivot)

| Column | Type | Constraints |
|--------|------|-------------|
| permission_id | bigint unsigned | PK, FK → permissions |
| model_type | varchar(255) | PK |
| model_id | bigint unsigned | PK |

### role_has_permissions (Spatie pivot)

| Column | Type | Constraints |
|--------|------|-------------|
| permission_id | bigint unsigned | PK, FK → permissions |
| role_id | bigint unsigned | PK, FK → roles |

### users

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| phone | varchar(15) | NOT NULL, UNIQUE |
| password | varchar(255) | NOT NULL |
| user_type | enum('admin','manager','trainer') | NOT NULL, DEFAULT 'trainer' |
| is_active | boolean | NOT NULL, DEFAULT true |
| phone_verified_at | timestamp | NULLABLE |
| remember_token | varchar(100) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### user_details

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| user_id | bigint unsigned | NOT NULL, FK → users, UNIQUE |
| photo | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trades

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| slug | varchar(255) | NOT NULL, UNIQUE |
| code | varchar(50) | NULLABLE |
| duration | varchar(100) | NULLABLE |
| start_date | date | NULLABLE |
| end_date | date | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trade_details

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trade_id | bigint unsigned | NOT NULL, FK → trades, UNIQUE |
| trainer_id | bigint unsigned | NOT NULL, FK → trainers |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trainers

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| user_id | bigint unsigned | NOT NULL, FK → users, UNIQUE |
| trade_id | bigint unsigned | NOT NULL, FK → trades, UNIQUE |
| qualification | varchar(255) | NULLABLE |
| joining_date | date | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trainer_details

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trainer_id | bigint unsigned | NOT NULL, FK → trainers, UNIQUE |
| father_name | varchar(255) | NULLABLE |
| mother_name | varchar(255) | NULLABLE |
| present_address | text | NULLABLE |
| permanent_address | text | NULLABLE |
| date_of_birth | date | NULLABLE |
| religion | varchar(100) | NULLABLE |
| nationality | varchar(100) | NULLABLE |
| mobile | varchar(15) | NULLABLE |
| nid | varchar(50) | NULLABLE |
| photo | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trainer_certificates

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trainer_id | bigint unsigned | NOT NULL, FK → trainers |
| certificate_name | varchar(255) | NOT NULL |
| file_path | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trainer_bank_information

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trainer_id | bigint unsigned | NOT NULL, FK → trainers, UNIQUE |
| account_holder | varchar(255) | NOT NULL |
| bank_name | varchar(255) | NOT NULL |
| account_number | varchar(100) | NOT NULL |
| routing_number | varchar(50) | NULLABLE |
| branch_name | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### students

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NULLABLE |
| name_bn | varchar(255) | NULLABLE |
| mobile | varchar(15) | NULLABLE |
| trade_id | bigint unsigned | NULLABLE, FK → trades |
| joining_date | date | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### student_details

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| student_id | bigint unsigned | NOT NULL, FK → students, UNIQUE |
| father_name | varchar(255) | NULLABLE |
| father_bn | varchar(255) | NULLABLE |
| mother_name | varchar(255) | NULLABLE |
| mother_bn | varchar(255) | NULLABLE |
| address | text | NULLABLE |
| date_of_birth | date | NULLABLE |
| religion | varchar(100) | NULLABLE |
| nationality | varchar(100) | NULLABLE |
| guardian_mobile | varchar(15) | NULLABLE |
| nid | varchar(50) | NULLABLE |
| photo_path | varchar(255) | NULLABLE |
| nid_path | varchar(255) | NULLABLE |
| signature_path | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### student_bank_information

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| student_id | bigint unsigned | NOT NULL, FK → students, UNIQUE |
| bank_name | varchar(255) | NOT NULL |
| branch_name | varchar(255) | NULLABLE |
| account_holder | varchar(255) | NOT NULL |
| account_number | varchar(100) | NOT NULL |
| routing_number | varchar(50) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### employees

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NULLABLE |
| name_bn | varchar(255) | NULLABLE |
| employee_code | varchar(50) | NOT NULL, UNIQUE |
| designation | varchar(255) | NULLABLE |
| department | varchar(255) | NULLABLE |
| joining_date | date | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### employee_details

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| employee_id | bigint unsigned | NOT NULL, FK → employees, UNIQUE |
| father_name | varchar(255) | NULLABLE |
| mother_name | varchar(255) | NULLABLE |
| address | text | NULLABLE |
| date_of_birth | date | NULLABLE |
| religion | varchar(100) | NULLABLE |
| nationality | varchar(100) | NULLABLE |
| nid | varchar(50) | NULLABLE |
| photo | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### employee_bank_information

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| employee_id | bigint unsigned | NOT NULL, FK → employees, UNIQUE |
| bank_name | varchar(255) | NOT NULL |
| branch_name | varchar(255) | NULLABLE |
| account_holder | varchar(255) | NOT NULL |
| account_number | varchar(100) | NOT NULL |
| routing_number | varchar(50) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### institutes

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| slug | varchar(255) | NOT NULL, UNIQUE |
| phone | varchar(15) | NULLABLE |
| email | varchar(255) | NULLABLE |
| address | text | NULLABLE |
| logo | varchar(255) | NULLABLE |
| website | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### institute_details

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| institute_id | bigint unsigned | NOT NULL, FK → institutes, UNIQUE |
| description | text | NULLABLE |
| established_date | date | NULLABLE |
| registration_number | varchar(100) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### institute_bank_information

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| institute_id | bigint unsigned | NOT NULL, FK → institutes, UNIQUE |
| bank_name | varchar(255) | NOT NULL |
| branch_name | varchar(255) | NULLABLE |
| account_holder | varchar(255) | NOT NULL |
| account_number | varchar(100) | NOT NULL |
| routing_number | varchar(50) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### institute_legal_documents

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| institute_id | bigint unsigned | NOT NULL, FK → institutes |
| document_name | varchar(255) | NOT NULL |
| file_path | varchar(255) | NOT NULL |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### assets

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| type | varchar(100) | NULLABLE |
| purchase_date | date | NULLABLE |
| purchase_price | decimal(12,2) | NULLABLE |
| current_value | decimal(12,2) | NULLABLE |
| quantity | integer | NOT NULL, DEFAULT 1 |
| description | text | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### expense_categories

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| slug | varchar(255) | UNIQUE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### expenses

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL |
| category_id | bigint unsigned | NOT NULL, FK → expense_categories |
| amount | decimal(12,2) | NOT NULL |
| expense_date | date | NOT NULL |
| description | text | NULLABLE |
| paid_by | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### hero_sliders

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| title | varchar(255) | NULLABLE |
| subtitle | varchar(255) | NULLABLE |
| description | text | NULLABLE |
| image | varchar(255) | NOT NULL |
| button_text | varchar(100) | NULLABLE |
| button_url | varchar(255) | NULLABLE |
| sort_order | integer | NOT NULL, DEFAULT 0 |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### about

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| title | varchar(255) | NOT NULL |
| description | text | NOT NULL |
| image | varchar(255) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### courses (Website)

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| title | varchar(255) | NOT NULL |
| slug | varchar(255) | NOT NULL, UNIQUE |
| description | text | NULLABLE |
| duration | varchar(100) | NULLABLE |
| image | varchar(255) | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### gallery_categories

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NULLABLE |
| slug | varchar(255) | UNIQUE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### galleries

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| title | varchar(255) | NULLABLE |
| image | varchar(255) | NOT NULL |
| description | text | NULLABLE |
| category_id | bigint unsigned | NULLABLE, FK → gallery_categories |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### events

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| title | varchar(255) | NOT NULL |
| slug | varchar(255) | NOT NULL, UNIQUE |
| description | text | NULLABLE |
| date | datetime | NULLABLE |
| location | varchar(255) | NULLABLE |
| image | varchar(255) | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### notices

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| title | varchar(255) | NOT NULL |
| slug | varchar(255) | NOT NULL, UNIQUE |
| description | text | NULLABLE |
| published_date | date | NULLABLE |
| attachment | varchar(255) | NULLABLE |
| is_active | boolean | NOT NULL, DEFAULT true |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### student_admission_forms

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trade_id | bigint unsigned | NOT NULL, FK → trades, INDEXED |
| name | varchar(255) | NOT NULL |
| name_bn | varchar(255) | NOT NULL |
| father_name | varchar(255) | NULLABLE |
| father_bn | varchar(255) | NULLABLE |
| mother_name | varchar(255) | NULLABLE |
| mother_bn | varchar(255) | NULLABLE |
| address | text | NULLABLE |
| date_of_birth | date | NULLABLE |
| religion | varchar(100) | NULLABLE |
| nationality | varchar(100) | NULLABLE |
| guardian_mobile | varchar(15) | NULLABLE |
| nid | varchar(50) | NULLABLE |
| photo_path | varchar(255) | NULLABLE |
| nid_path | varchar(255) | NULLABLE |
| signature_path | varchar(255) | NULLABLE |
| status | enum('pending','approved','rejected') | NOT NULL, DEFAULT 'pending' |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### trainer_forms

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trade_id | bigint unsigned | NOT NULL, FK → trades, INDEXED |
| name | varchar(255) | NOT NULL |
| phone | varchar(15) | NOT NULL |
| email | varchar(255) | NULLABLE |
| address | text | NULLABLE |
| qualification | varchar(255) | NULLABLE |
| experience | text | NULLABLE |
| date_of_birth | date | NULLABLE |
| nid | varchar(50) | NULLABLE |
| photo_path | varchar(255) | NULLABLE |
| nid_path | varchar(255) | NULLABLE |
| signature_path | varchar(255) | NULLABLE |
| status | enum('pending','approved','rejected') | NOT NULL, DEFAULT 'pending' |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### student_bank_information_forms

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| trade_id | bigint unsigned | NOT NULL, FK → trades, INDEXED |
| student_name | varchar(255) | NOT NULL |
| phone | varchar(15) | NOT NULL |
| nid | varchar(15) | NOT NULL |
| bank_name | varchar(255) | NOT NULL |
| branch_name | varchar(255) | NULLABLE |
| account_holder | varchar(255) | NOT NULL |
| account_number | varchar(100) | NOT NULL |
| routing_number | varchar(50) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### social_link_settings

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| platform | varchar(100) | NOT NULL |
| url | varchar(255) | NOT NULL |
| icon | varchar(100) | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

### settings

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint unsigned | PK, auto-increment |
| name | varchar(255) | NOT NULL, UNIQUE |
| value | text | NULLABLE |
| created_at | timestamp | NULLABLE |
| updated_at | timestamp | NULLABLE |

---

## Table Indexes

### Primary Keys (all tables)
`id` bigint unsigned — auto-increment, PK on every table.

### Unique Indexes

| Table | Index Name | Column(s) |
|-------|-----------|-----------|
| users | users_phone_unique | phone |
| modules | modules_slug_unique | slug |
| trades | trades_slug_unique | slug |
| trades_details | trades_details_trade_id_unique | trade_id |
| trainers | trainers_user_id_unique | user_id |
| trainers | trainers_trade_id_unique | trade_id |
| trainer_details | trainer_details_trainer_id_unique | trainer_id |
| trainer_bank_information | trainer_bank_information_trainer_id_unique | trainer_id |
| student_details | student_details_student_id_unique | student_id |
| student_bank_information | student_bank_information_student_id_unique | student_id |
| employees | employees_employee_code_unique | employee_code |
| employee_details | employee_details_employee_id_unique | employee_id |
| employee_bank_information | employee_bank_information_employee_id_unique | employee_id |
| institutes | institutes_slug_unique | slug |
| institute_details | institute_details_institute_id_unique | institute_id |
| institute_bank_information | institute_bank_information_institute_id_unique | institute_id |
| user_details | user_details_user_id_unique | user_id |
| courses | courses_slug_unique | slug |
| events | events_slug_unique | slug |
| notices | notices_slug_unique | slug |
| expense_categories | expense_categories_slug_unique | slug |
| gallery_categories | gallery_categories_slug_unique | slug |
| settings | settings_name_unique | name |

### Foreign Key Indexes

| Table | Column | References | ON DELETE |
|-------|--------|-----------|-----------|
| user_details | user_id | users.id | CASCADE |
| trainers | user_id | users.id | CASCADE |
| trainers | trade_id | trades.id | RESTRICT |
| trade_details | trade_id | trades.id | CASCADE |
| trade_details | trainer_id | trainers.id | RESTRICT |
| trainer_details | trainer_id | trainers.id | CASCADE |
| trainer_certificates | trainer_id | trainers.id | CASCADE |
| trainer_bank_information | trainer_id | trainers.id | CASCADE |
| students | trade_id | trades.id | SET NULL |
| student_details | student_id | students.id | CASCADE |
| student_bank_information | student_id | students.id | CASCADE |
| employee_details | employee_id | employees.id | CASCADE |
| employee_bank_information | employee_id | employees.id | CASCADE |
| institute_details | institute_id | institutes.id | CASCADE |
| institute_bank_information | institute_id | institutes.id | CASCADE |
| institute_legal_documents | institute_id | institutes.id | CASCADE |
| expenses | category_id | expense_categories.id | RESTRICT |
| galleries | category_id | gallery_categories.id | SET NULL |
| student_admission_forms | trade_id | trades.id | RESTRICT |
| trainer_forms | trade_id | trades.id | RESTRICT |
| student_bank_information_forms | trade_id | trades.id | RESTRICT |

### Performance Indexes (for frequent queries)

| Table | Index Name | Column(s) | Rationale |
|-------|-----------|-----------|-----------|
| users | users_user_type_index | user_type | Filter users by role |
| users | users_phone_index | phone | Login lookup |
| users | users_is_active_index | is_active | Active user filtering |
| trainers | trainers_trade_id_index | trade_id | List trainers by trade |
| trainers | trainers_is_active_index | is_active | Active trainer filtering |
| students | students_trade_id_index | trade_id | List students by trade |
| students | students_is_active_index | is_active | Active student filtering |
| students | students_mobile_index | mobile | Student search by phone |
| employees | employees_department_index | department | Department-wise listing |
| employees | employees_designation_index | designation | Designation-wise listing |
| expenses | expenses_expense_date_index | expense_date | Date-range queries |
| expenses | expenses_category_id_index | category_id | Category-wise aggregation |
| assets | assets_type_index | type | Asset type filtering |
| hero_sliders | hero_sliders_sort_order_index | sort_order | Ordered display |
| hero_sliders | hero_sliders_is_active_index | is_active | Active sliders |
| student_admission_forms | student_admission_forms_trade_id_index | trade_id | Filter forms by trade |
| student_admission_forms | student_admission_forms_status_index | status | Filter forms by status |
| trainer_forms | trainer_forms_trade_id_index | trade_id | Filter forms by trade |
| trainer_forms | trainer_forms_status_index | status | Filter forms by status |
| student_bank_information_forms | student_bank_information_forms_trade_id_index | trade_id | Filter forms by trade |
| student_admission_forms | admission_forms_status_index | status | Filter by pending/approved |
| trainer_forms | trainer_forms_trade_id_index | trade_id | Filter forms by trade |
| trainer_forms | trainer_forms_status_index | status | Filter by pending/approved |
| student_bank_information_forms | bank_forms_trade_id_index | trade_id | Filter forms by trade |
| trainer_certificates | trainer_certificates_trainer_id_index | trainer_id | Certificate lookup |
| institute_legal_documents | legal_docs_institute_id_index | institute_id | Documents by institute |
| galleries | galleries_category_id_index | category_id | Category-wise gallery |
| notices | notices_is_active_index | is_active | Active notices |
| events | events_is_active_index | is_active | Upcoming events filter |
| courses | courses_is_active_index | is_active | Active course listing |
