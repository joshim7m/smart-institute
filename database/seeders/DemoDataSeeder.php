<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Employee;
use App\Models\EmployeeBankInformation;
use App\Models\EmployeeDetail;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Institute;
use App\Models\InstituteBankInformation;
use App\Models\InstituteDetail;
use App\Models\Student;
use App\Models\StudentBankInformation;
use App\Models\StudentDetail;
use App\Models\Trade;
use App\Models\Trainer;
use App\Models\TrainerBankInformation;
use App\Models\TrainerDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $institute = Institute::updateOrCreate(['slug' => 'smart-institute-of-technology'], [
            'name' => 'Smart Institute',
            'phone' => '01700000000',
            'email' => 'info@smartinstitutebd.online',
            'address' => 'House 12, Road 5, Dhanmondi, Dhaka 1205',
            'website' => 'https://smartinstitute.edu.bd',
        ]);

        InstituteDetail::updateOrCreate(['institute_id' => $institute->id], [
            'description' => 'An NSDA accredited training provider delivering skills development programs across Bangladesh.',
            'established_date' => '2018-01-01',
            'registration_number' => 'NSDA-TP-2021-0045',
        ]);

        InstituteBankInformation::updateOrCreate(['institute_id' => $institute->id], [
            'bank_name' => 'Dutch-Bangla Bank',
            'branch_name' => 'Dhanmondi Branch',
            'account_holder' => 'Smart Institute',
            'account_number' => '1501234567890',
            'routing_number' => '090260123',
        ]);

        $admin = User::updateOrCreate(['phone' => '01700000000'], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
            'is_active' => true,
            'phone_verified_at' => now(),
        ]);
        $admin->assignRole('Admin');

        $manager = User::updateOrCreate(['phone' => '01700000001'], [
            'name' => 'Rahim Manager',
            'password' => Hash::make('password'),
            'user_type' => 'manager',
            'is_active' => true,
            'phone_verified_at' => now(),
        ]);
        $manager->assignRole('Manager');

        $trades = [
            [
                'name' => 'Caregiving for Elderly Persons - Level 3',
                'code' => 'CEP-L3-101',
                'duration' => '3 months',
                'slug' => 'caregiving-for-elderly-persons-level-3',
            ],
            [
                'name' => 'Caregiving for Infants, Toddlers & Children - Level 3',
                'code' => 'CITC-L3-102',
                'duration' => '3 months',
                'slug' => 'caregiving-for-infants-toddlers-children-level-3',
            ],
            [
                'name' => 'Caregiving for Persons with Special Needs - Level 2',
                'code' => 'CPSN-L2-103',
                'duration' => '3 months',
                'slug' => 'caregiving-for-persons-with-special-needs-level-2',
            ],
            [
                'name' => 'Dementia Caregiving - Level 3',
                'code' => 'DC-L3-104',
                'duration' => '3 months',
                'slug' => 'dementia-caregiving-level-3',
            ],
            [
                'name' => 'Primary Healthcare Services - Level 2',
                'code' => 'PHS-L2-105',
                'duration' => '3 months',
                'slug' => 'primary-healthcare-services-level-2',
            ],
        ];

        $tradeModels = [];
        foreach ($trades as $i => $trade) {
            $tradeModels[] = Trade::updateOrCreate(['slug' => $trade['slug']], [
                ...$trade,
                'start_date' => now()->addDays(rand(5, 30))->toDateString(),
                'end_date' => now()->addMonths(4)->toDateString(),
                'is_active' => true,
            ]);
        }

        $trainerUser = User::updateOrCreate(['phone' => '01700000002'], [
            'name' => 'Karim Trainer',
            'password' => Hash::make('password'),
            'user_type' => 'trainer',
            'is_active' => true,
            'phone_verified_at' => now(),
        ]);

        $trainer = Trainer::updateOrCreate(['user_id' => $trainerUser->id], [
            'trade_id' => $tradeModels[0]->id,
            'qualification' => 'BSc in CSE, NSDA Master Trainer',
            'joining_date' => '2022-06-15',
            'is_active' => true,
        ]);

        TrainerDetail::updateOrCreate(['trainer_id' => $trainer->id], [
            'father_name' => 'Abdul Karim',
            'mother_name' => 'Fatema Begum',
            'present_address' => 'Mirpur 10, Dhaka',
            'permanent_address' => 'Comilla Sadar, Comilla',
            'date_of_birth' => '1990-04-12',
            'religion' => 'Islam',
            'nationality' => 'Bangladeshi',
            'mobile' => '01700000002',
            'nid' => '19901234567890',
        ]);

        TrainerBankInformation::updateOrCreate(['trainer_id' => $trainer->id], [
            'account_holder' => 'Karim Trainer',
            'bank_name' => 'bKash Merchant',
            'account_number' => '01700000002',
            'routing_number' => null,
            'branch_name' => 'Digital Wallet',
        ]);

        $tradeModels[0]->tradeDetail()->firstOrCreate(['trainer_id' => $trainer->id]);

        $students = [
            ['name' => 'Shakil Ahmed', 'name_bn' => 'শাকিল আহমেদ', 'mobile' => '01810000001'],
            ['name' => 'Nusrat Jahan', 'name_bn' => 'নুসরাত জাহান', 'mobile' => '01810000002'],
            ['name' => 'Milon Hossain', 'name_bn' => 'মিলন হোসেন', 'mobile' => '01810000003'],
            ['name' => 'Ruma Akter', 'name_bn' => 'রুমা আক্তার', 'mobile' => '01810000004'],
        ];

        foreach ($students as $i => $student) {
            $record = Student::updateOrCreate(['mobile' => $student['mobile']], [
                ...$student,
                'trade_id' => $tradeModels[$i % count($tradeModels)]->id,
                'joining_date' => now()->subMonths(rand(1, 5))->toDateString(),
                'is_active' => true,
            ]);

            StudentDetail::updateOrCreate(['student_id' => $record->id], [
                'father_name' => fake()->name('male'),
                'mother_name' => fake()->name('female'),
                'address' => 'Dhaka, Bangladesh',
                'date_of_birth' => fake()->date('Y-m-d', '2005-12-31'),
                'religion' => 'Islam',
                'nationality' => 'Bangladeshi',
                'guardian_mobile' => '019' . str_pad((string) rand(1, 99999999), 8, '0', STR_PAD_LEFT),
                'nid' => null,
            ]);

            StudentBankInformation::updateOrCreate(['student_id' => $record->id], [
                'bank_name' => 'bKash',
                'branch_name' => 'Digital Wallet',
                'account_holder' => $student['name'],
                'account_number' => $student['mobile'],
                'routing_number' => null,
            ]);
        }

        $employees = [
            ['name' => 'Sajib Khan', 'name_bn' => 'সাজিব খান', 'employee_code' => 'EMP-001', 'designation' => 'Accountant', 'department' => 'Finance'],
            ['name' => 'Tanvir Islam', 'name_bn' => 'তানভীর ইসলাম', 'employee_code' => 'EMP-002', 'designation' => 'Office Assistant', 'department' => 'Administration'],
            ['name' => 'Ripa Sultana', 'name_bn' => 'রিপা সুলতানা', 'employee_code' => 'EMP-003', 'designation' => 'Coordinator', 'department' => 'Training'],
        ];

        foreach ($employees as $i => $employee) {
            $record = Employee::updateOrCreate(['employee_code' => $employee['employee_code']], [
                ...$employee,
                'joining_date' => now()->subYears(rand(1, 4))->toDateString(),
                'is_active' => true,
            ]);

            EmployeeDetail::updateOrCreate(['employee_id' => $record->id], [
                'father_name' => fake()->name('male'),
                'mother_name' => fake()->name('female'),
                'address' => 'Dhaka, Bangladesh',
                'date_of_birth' => fake()->date('Y-m-d', '1995-12-31'),
                'religion' => 'Islam',
                'nationality' => 'Bangladeshi',
                'nid' => null,
            ]);

            EmployeeBankInformation::updateOrCreate(['employee_id' => $record->id], [
                'bank_name' => 'bKash',
                'branch_name' => 'Digital Wallet',
                'account_holder' => $employee['name'],
                'account_number' => '019' . str_pad((string) rand(1, 99999999), 8, '0', STR_PAD_LEFT),
                'routing_number' => null,
            ]);
        }

        $assets = [
            ['name' => 'Desktop Computer', 'type' => 'Equipment', 'purchase_price' => 45000, 'current_value' => 38000, 'quantity' => 10],
            ['name' => 'Multimedia Projector', 'type' => 'Equipment', 'purchase_price' => 60000, 'current_value' => 52000, 'quantity' => 4],
            ['name' => 'Office Desk', 'type' => 'Furniture', 'purchase_price' => 8000, 'current_value' => 6500, 'quantity' => 15],
            ['name' => 'Air Conditioner', 'type' => 'Appliances', 'purchase_price' => 55000, 'current_value' => 45000, 'quantity' => 3],
            ['name' => 'Training Whiteboard', 'type' => 'Furniture', 'purchase_price' => 3500, 'current_value' => 3000, 'quantity' => 6],
        ];

        foreach ($assets as $asset) {
            Asset::updateOrCreate(['name' => $asset['name']], [
                ...$asset,
                'purchase_date' => now()->subYears(rand(1, 3))->toDateString(),
                'description' => 'Institute asset for training operations.',
            ]);
        }

        $categories = ['Utilities', 'Maintenance', 'Stationery', 'Rent', 'Salaries', 'Training Materials'];
        $categoryModels = [];
        foreach ($categories as $category) {
            $categoryModels[] = ExpenseCategory::updateOrCreate(['slug' => str($category)->slug()], ['name' => $category]);
        }

        $expenseNames = ['Electricity bill', 'Generator fuel', 'Printer ink', 'Monthly rent', 'Staff salary', 'Practical kit', 'Office cleaning', 'Internet bill'];
        foreach ($expenseNames as $i => $name) {
            Expense::updateOrCreate(['name' => $name], [
                'category_id' => $categoryModels[$i % count($categoryModels)]->id,
                'amount' => rand(1500, 80000),
                'expense_date' => now()->subMonths(rand(0, 2))->toDateString(),
                'description' => 'Operational expense.',
                'paid_by' => 'Admin',
            ]);
        }
    }
}
