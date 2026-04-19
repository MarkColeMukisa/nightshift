<?php

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('guests can visit the night shift page', function () {
    $this->get('/nightshift')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('NightShift')
            ->has('projects')
        );
});

test('project save endpoint does not accept get requests', function () {
    $this->get('/projectsave')->assertMethodNotAllowed();
});

test('guests can submit a project successfully', function () {
    $payload = [
        'project_description' => 'Build an order dashboard',
        'contact_information' => 'mark@example.com',
        'offer' => '2500 USD',
    ];

    $this->post('/projectsave', $payload)->assertRedirect('/nightshift');

    $this->assertDatabaseHas('projects', $payload);

    $this->get('/nightshift')->assertInertia(fn (Assert $page) => $page
        ->component('NightShift')
        ->where('projects.0.projectDescription', 'Build an order dashboard')
        ->where('projects.0.contactInformation', 'mark@example.com')
        ->where('projects.0.contactHref', 'mailto:mark@example.com')
        ->where('projects.0.contactLabel', 'Email')
        ->where('projects.0.offer', '2500 USD')
    );

    expect(Project::query()->count())->toBe(1);
});

test('project submission validates required attributes', function () {
    $this->post('/projectsave', [])->assertSessionHasErrors([
        'project_description',
        'contact_information',
        'offer',
    ]);

    expect(Project::query()->count())->toBe(0);
});
