<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('api students index returns student resource collection', function () {
    Student::factory()->create([
        'name' => 'Aarav Shrestha',
        'email' => 'aarav@example.com',
        'phone' => '9800000001',
        'date_of_birth' => '2002-01-15',
    ]);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age'],
            ],
        ])
        ->assertJsonFragment([
            'name' => 'Aarav Shrestha',
            'email' => 'aarav@example.com',
            'date_of_birth' => '2002-01-15',
        ]);
});

test('api students store creates a student and returns 201', function () {
    $response = $this->postJson('/api/students', [
        'name' => 'Sita Gurung',
        'email' => 'sita@example.com',
        'phone' => '9800000002',
        'address' => 'Kathmandu, Nepal',
        'date_of_birth' => '2003-04-10',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Sita Gurung')
        ->assertJsonPath('data.email', 'sita@example.com')
        ->assertJsonPath('data.date_of_birth', '2003-04-10');

    $this->assertDatabaseHas('students', [
        'email' => 'sita@example.com',
    ]);
});

test('api students store returns 422 on invalid or duplicate data', function () {
    Student::factory()->create(['email' => 'taken@example.com']);

    $this->postJson('/api/students', [
        'name' => '',
        'email' => 'taken@example.com',
        'phone' => '',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('api students show returns single student resource or 404', function () {
    $student = Student::factory()->create(['name' => 'Ramesh Thapa']);

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Ramesh Thapa');

    $this->getJson('/api/students/9999')
        ->assertNotFound();
});

test('api students update updates student and allows keeping same email', function () {
    $student = Student::factory()->create([
        'name' => 'Old Name',
        'email' => 'keep@example.com',
        'phone' => '9800000003',
    ]);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Updated Name',
        'email' => 'keep@example.com',
        'phone' => '9800000004',
        'address' => 'Pokhara',
        'date_of_birth' => '2000-02-20',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Name')
        ->assertJsonPath('data.phone', '9800000004');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Name',
        'email' => 'keep@example.com',
    ]);
});

test('api students destroy deletes student and returns 204', function () {
    $student = Student::factory()->create();

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
