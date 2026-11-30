<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('students index renders navbar, footer, and empty state', function () {
    $this->get(route('students.index'))
        ->assertOk()
        ->assertViewIs('student.list')
        ->assertSee('Training Institute')
        ->assertSee('Students')
        ->assertSee('Courses')
        ->assertSee('Training Institute Management System')
        ->assertSee('No students found.');
});

test('students index lists existing students', function () {
    $student = Student::factory()->create(['name' => 'Aarav Shrestha']);

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('Aarav Shrestha')
        ->assertSee($student->email);
});

test('student create page renders form fields', function () {
    $this->get(route('students.create'))
        ->assertOk()
        ->assertViewIs('student.create')
        ->assertSee('Create Student')
        ->assertSee('Date of Birth');
});

test('student can be created with valid data', function () {
    $response = $this->post(route('students.store'), [
        'name' => 'Sita Gurung',
        'email' => 'sita@example.com',
        'phone' => '9800000001',
        'address' => 'Kathmandu, Nepal',
        'date_of_birth' => '2002-05-15',
    ]);

    $response->assertRedirect(route('students.index'))
        ->assertSessionHas('success', 'Student Sita Gurung created successfully!');

    $this->assertDatabaseHas('students', [
        'name' => 'Sita Gurung',
        'email' => 'sita@example.com',
        'phone' => '9800000001',
    ]);
});

test('student creation fails with validation errors on empty submission', function () {
    $response = $this->post(route('students.store'), []);

    $response->assertSessionHasErrors(['name', 'email', 'phone']);
    expect(Student::count())->toBe(0);
});

test('student creation rejects duplicate email', function () {
    Student::factory()->create(['email' => 'duplicate@example.com']);

    $response = $this->post(route('students.store'), [
        'name' => 'Another Student',
        'email' => 'duplicate@example.com',
        'phone' => '9800000002',
    ]);

    $response->assertSessionHasErrors(['email']);
    expect(Student::count())->toBe(1);
});

test('student detail page displays student info and calculated age', function () {
    $dob = now()->subYears(22)->startOfDay();
    $student = Student::factory()->create([
        'name' => 'Ramesh Thapa',
        'date_of_birth' => $dob->format('Y-m-d'),
    ]);

    $this->get(route('students.show', $student))
        ->assertOk()
        ->assertViewIs('student.detail')
        ->assertSee('Ramesh Thapa')
        ->assertSee($dob->format('d M Y'))
        ->assertSee('22');
});

test('student edit form displays formatted date of birth', function () {
    $student = Student::factory()->create([
        'date_of_birth' => '2001-09-20',
    ]);

    $this->get(route('students.edit', $student))
        ->assertOk()
        ->assertViewIs('student.edit')
        ->assertSee('value="2001-09-20"', false);
});

test('student can be updated while keeping the same email', function () {
    $student = Student::factory()->create([
        'name' => 'Old Name',
        'email' => 'same@example.com',
        'phone' => '9800000003',
    ]);

    $response = $this->put(route('students.update', $student), [
        'name' => 'Updated Name',
        'email' => 'same@example.com',
        'phone' => '9800000004',
        'address' => 'Pokhara',
        'date_of_birth' => '2000-01-10',
    ]);

    $response->assertRedirect(route('students.show', $student))
        ->assertSessionHas('success', 'Student updated successfully!');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Name',
        'email' => 'same@example.com',
        'phone' => '9800000004',
    ]);
});

test('student can be deleted', function () {
    $student = Student::factory()->create();

    $response = $this->delete(route('students.destroy', $student));

    $response->assertRedirect(route('students.index'))
        ->assertSessionHas('success', 'Student deleted successfully!');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('missing student returns 404', function () {
    $this->get('/students/9999')->assertNotFound();
});
