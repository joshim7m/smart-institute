# 12 — Artisan Commands

## Model / Migration / Seeder / Controller Generation

All commands run from the project root.

```bash
# ── MODELS + MIGRATIONS + SEEDERS ──

# Auth & Modules
php artisan make:model Module -msc
php artisan make:model User -msc
php artisan make:model UserDetail

# Academic
php artisan make:model Trade -msc
php artisan make:model TradeDetail
php artisan make:model Trainer -msc
php artisan make:model TrainerDetail
php artisan make:model TrainerCertificate
php artisan make:model TrainerBankInformation -msc
php artisan make:model Student -msc
php artisan make:model StudentDetail
php artisan make:model StudentBankInformation -msc
php artisan make:model Employee -msc
php artisan make:model EmployeeDetail
php artisan make:model EmployeeBankInformation

# Institute
php artisan make:model Institute -msc
php artisan make:model InstituteDetail 
php artisan make:model InstituteBankInformation -msc
php artisan make:model InstituteLegalDocument -msc

# Finance
php artisan make:model Asset -msc
php artisan make:model ExpenseCategory
php artisan make:model Expense -msc

# Website
php artisan make:model HeroSlider -msc
php artisan make:model About -msc
php artisan make:model WebCourse -msc
php artisan make:model GalleryCategory
php artisan make:model Gallery -msc
php artisan make:model Event -msc
php artisan make:model Notice -msc
php artisan make:model StudentAdmissionForm -msc
php artisan make:model TrainerForm -msc
php artisan make:model StudentBankInformationForm -msc
php artisan make:model SocialLinkSetting
