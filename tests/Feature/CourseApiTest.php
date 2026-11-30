<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('api courses index returns course resource collection', function () {
    Course::factory()->create([
        'name' => 'Advanced Full Stack',
        'duration' => 12,
        'fee' => 1500.50,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active'],
            ],
        ])
        ->assertJsonFragment([
            'name' => 'Advanced Full Stack',
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
});

test('api courses store creates a course and returns 201', function () {
    $response = $this->postJson('/api/courses', [
        'name' => 'Laravel API Development',
        'description' => 'Build REST APIs with Laravel.',
        'duration' => 6,
        'fee' => 750.00,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Laravel API Development')
        ->assertJsonPath('data.duration', 6)
        ->assertJsonPath('data.difficulty', 'Hard')
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel API Development',
        'difficulty' => 'Hard',
    ]);
});

test('api courses store returns 422 on invalid payload', function () {
    $this->postJson('/api/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Impossible',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
});

test('api courses show returns single course resource or 404', function () {
    $course = Course::factory()->create(['name' => 'Database Systems']);

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', 'Database Systems');

    $this->getJson('/api/courses/9999')
        ->assertNotFound();
});

test('api courses update updates course and returns resource', function () {
    $course = Course::factory()->create([
        'name' => 'Old Course',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Updated Course',
        'description' => 'Updated description',
        'duration' => 10,
        'fee' => 999.99,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Course')
        ->assertJsonPath('data.difficulty', 'Hard')
        ->assertJsonPath('data.is_active', false);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course',
        'is_active' => false,
    ]);
});

test('api courses destroy deletes course and returns 204', function () {
    $course = Course::factory()->create();

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
