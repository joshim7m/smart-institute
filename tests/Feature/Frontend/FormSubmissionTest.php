<?php

use App\Models\Trade;
use Illuminate\Http\UploadedFile;

test('public form submission routes are rate limited', function () {
    $routes = collect(['front.forms.admission.store', 'front.forms.trainer.store', 'front.forms.bank.store'])
        ->map(fn ($name) => app('router')->getRoutes()->getByName($name));

    $routes->each(function ($route) {
        expect($route)->not->toBeNull();
        expect(collect($route->gatherMiddleware()))->toContain('throttle:10,1');
    });
});

test('admission form rejects non-image uploads', function () {
    $trade = Trade::factory()->create();

    $this->post(route('front.forms.admission.store'), [
        'trade_id' => $trade->id,
        'name' => 'Rahim Uddin',
        'father_name' => 'Karim Uddin',
        'mother_name' => 'Salma Begum',
        'address' => 'Dhaka',
        'date_of_birth' => '2000-01-01',
        'guardian_mobile' => '01700000001',
        'photo' => UploadedFile::fake()->create('photo.txt', 100),
    ])->assertSessionHasErrors('photo');

    $this->assertDatabaseMissing('student_admission_forms', ['name' => 'Rahim Uddin']);
});

test('admission form page renders for guests', function () {
    $this->get(route('front.forms.admission'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Forms/Admission'));
});

test('a guest can submit an admission application', function () {
    $trade = Trade::factory()->create();

    $this->post(route('front.forms.admission.store'), [
        'trade_id' => $trade->id,
        'name' => 'Rahim Uddin',
        'name_bn' => 'রহিম উদ্দিন',
        'father_name' => 'Karim Uddin',
        'mother_name' => 'Salma Begum',
        'address' => 'Dhaka',
        'date_of_birth' => '2000-01-01',
        'religion' => 'Islam',
        'nationality' => 'Bangladeshi',
        'guardian_mobile' => '01700000001',
        'nid' => '1234567890',
    ])
        ->assertRedirect(route('front.forms.admission'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_admission_forms', [
        'trade_id' => $trade->id,
        'name' => 'Rahim Uddin',
        'status' => 'pending',
    ]);
});

test('admission application requires core fields', function () {
    $this->post(route('front.forms.admission.store'), [])
        ->assertSessionHasErrors(['trade_id', 'name', 'father_name', 'mother_name', 'address', 'date_of_birth', 'guardian_mobile']);
});

test('trainer form page renders for guests', function () {
    $this->get(route('front.forms.trainer'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Forms/Trainer'));
});

test('a guest can submit a trainer application', function () {
    $trade = Trade::factory()->create();

    $this->post(route('front.forms.trainer.store'), [
        'trade_id' => $trade->id,
        'name' => 'Rahim Uddin',
        'phone' => '01700000001',
        'email' => 'rahim@example.com',
        'address' => 'Dhaka',
        'qualification' => 'Diploma in Computer Science',
        'experience' => '5 years',
        'date_of_birth' => '1990-01-01',
    ])
        ->assertRedirect(route('front.forms.trainer'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trainer_forms', [
        'trade_id' => $trade->id,
        'name' => 'Rahim Uddin',
        'phone' => '01700000001',
        'status' => 'pending',
    ]);
});

test('trainer application requires core fields', function () {
    $this->post(route('front.forms.trainer.store'), [])
        ->assertSessionHasErrors(['trade_id', 'name', 'phone', 'address', 'qualification', 'date_of_birth']);
});

test('bank information form page renders for guests', function () {
    $this->get(route('front.forms.bank'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Forms/Bank'));
});

test('a guest can submit bank information', function () {
    $trade = Trade::factory()->create();

    $this->post(route('front.forms.bank.store'), [
        'trade_id' => $trade->id,
        'student_name' => 'Shakil Ahmed',
        'phone' => '01700000001',
        'nid' => '1234567890',
        'bank_name' => 'DBBL',
        'branch_name' => 'Gulshan',
        'account_holder' => 'Shakil Ahmed',
        'account_number' => '123456789012',
    ])
        ->assertRedirect(route('front.forms.bank'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_bank_information_forms', [
        'trade_id' => $trade->id,
        'student_name' => 'Shakil Ahmed',
        'bank_name' => 'DBBL',
    ]);
});

test('bank information requires core fields', function () {
    $this->post(route('front.forms.bank.store'), [])
        ->assertSessionHasErrors(['trade_id', 'student_name', 'phone', 'bank_name', 'branch_name', 'account_holder', 'account_number']);
});
