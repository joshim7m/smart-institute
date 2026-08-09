<?php

use App\Models\Institute;
use App\Models\InstituteLegalDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $institute = Institute::factory()->create();

    $this->get(route('app.institute.docs.index', $institute))
        ->assertRedirect(route('app.login'));
});

test('admin can view the docs index', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.docs.index', $institute))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Docs/Index'));
});

test('admin can view the docs create form', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.docs.create', $institute))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Docs/Create'));
});

test('admin can upload a legal document', function () {
    Storage::fake('public');
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.institute.docs.store', $institute), [
            'document_name' => 'Registration Certificate',
            'file' => UploadedFile::fake()->create('registration.pdf', 100),
        ])
        ->assertRedirect(route('app.institute.docs.index', $institute))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('institute_legal_documents', [
        'institute_id' => $institute->id,
        'document_name' => 'Registration Certificate',
    ]);
});

test('document name and file are required', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.institute.docs.store', $institute), [])
        ->assertSessionHasErrors(['document_name', 'file']);
});

test('admin can delete a legal document', function () {
    $institute = Institute::factory()->create();
    $doc = InstituteLegalDocument::factory()->create(['institute_id' => $institute->id]);

    $this->actingAs($this->admin)
        ->delete(route('app.institute.docs.destroy', [$institute, $doc]))
        ->assertRedirect(route('app.institute.docs.index', $institute))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('institute_legal_documents', ['id' => $doc->id]);
});
