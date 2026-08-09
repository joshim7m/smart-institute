<?php

use App\Models\Trainer;
use App\Models\TrainerCertificate;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $trainer = Trainer::factory()->create();

    $this->get(route('app.trainers.certificates.index', $trainer))
        ->assertRedirect(route('app.login'));
});

test('admin can view the certificate index', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.certificates.index', $trainer))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Certificates/Index'));
});

test('admin can view the certificate create form', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.certificates.create', $trainer))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Certificates/Create'));
});

test('admin can store a certificate', function () {
    Storage::fake('public');
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.trainers.certificates.store', $trainer), [
            'certificate_name' => 'Trade Certificate',
            'file_path' => UploadedFile::fake()->create('certificate.pdf', 100),
        ])
        ->assertRedirect(route('app.trainers.certificates.index', $trainer))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trainer_certificates', [
        'trainer_id' => $trainer->id,
        'certificate_name' => 'Trade Certificate',
    ]);
});

test('certificate name is required for storage', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.trainers.certificates.store', $trainer), [])
        ->assertSessionHasErrors('certificate_name');
});

test('admin can delete a certificate', function () {
    $trainer = Trainer::factory()->create();
    $certificate = TrainerCertificate::factory()->create(['trainer_id' => $trainer->id]);

    $this->actingAs($this->admin)
        ->delete(route('app.trainers.certificates.destroy', [$trainer, $certificate]))
        ->assertRedirect(route('app.trainers.certificates.index', $trainer))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('trainer_certificates', ['id' => $certificate->id]);
});
