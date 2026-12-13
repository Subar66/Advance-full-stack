<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses index renders navbar, footer, and empty state', function () {
    $this->get(route('courses.index'))
        ->assertOk()
        ->assertViewIs('course.list')
        ->assertSee('Training Institute')
        ->assertSee('Students')
        ->assertSee('Courses')
        ->assertSee('Training Institute Management System')
        ->assertSee('No courses found.');
});

test('courses index lists existing courses', function () {
    Course::factory()->create([
        'name' => 'Advanced Full Stack',
        'duration' => 12,
        'fee' => 1500.50,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Advanced Full Stack')
        ->assertSee('12 weeks')
        ->assertSee('1,500.50')
        ->assertSee('Medium')
        ->assertSee('Yes');
});

test('course create page renders shared form partial', function () {
    $this->get(route('courses.create'))
        ->assertOk()
        ->assertViewIs('course.create')
        ->assertSee('Create Course')
        ->assertSee('Duration (weeks)')
        ->assertSee('Difficulty');
});

test('course can be created with valid data', function () {
    $response = $this->post(route('courses.store'), [
        'name' => 'Laravel Fundamentals',
        'description' => 'Learn MVC and Blade.',
        'duration' => 8,
        'fee' => 500,
        'difficulty' => 'Easy',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('courses.index'))
        ->assertSessionHas('success', 'Course Laravel Fundamentals created successfully!');

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Fundamentals',
        'duration' => 8,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
});

test('course creation fails with validation errors for invalid input', function () {
    $response = $this->post(route('courses.store'), [
        'name' => '',
        'duration' => 0,
        'fee' => -10,
        'difficulty' => 'Expert',
    ]);

    $response->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);
    expect(Course::count())->toBe(0);
});

test('course detail page displays course details', function () {
    $course = Course::factory()->create([
        'name' => 'Database Systems',
        'duration' => 10,
        'fee' => 999.99,
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertViewIs('course.detail')
        ->assertSee('Database Systems')
        ->assertSee('10 weeks')
        ->assertSee('999.99')
        ->assertSee('Hard')
        ->assertSee('No');
});

test('course can be updated', function () {
    $course = Course::factory()->create([
        'name' => 'Old Course',
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $response = $this->put(route('courses.update', $course), [
        'name' => 'Updated Course',
        'description' => 'Updated description',
        'duration' => 16,
        'fee' => 1250.00,
        'difficulty' => 'Hard',
        'is_active' => '0',
    ]);

    $response->assertRedirect(route('courses.show', $course))
        ->assertSessionHas('success', 'Course updated successfully!');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course',
        'duration' => 16,
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);
});

test('course can be deleted', function () {
    $course = Course::factory()->create();

    $response = $this->delete(route('courses.destroy', $course));

    $response->assertRedirect(route('courses.index'))
        ->assertSessionHas('success', 'Course deleted successfully!');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('missing course returns 404', function () {
    $this->get('/courses/9999')->assertNotFound();
});
