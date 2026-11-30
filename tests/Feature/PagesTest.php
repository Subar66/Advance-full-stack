<?php

test('home page renders successfully with layout navigation and footer', function () {
    $response = $this->get(route('home'));

    $response->assertStatus(200)
        ->assertViewIs('home')
        ->assertSee('Welcome to Our Website')
        ->assertSee('Home')
        ->assertSee('About')
        ->assertSee('Contact')
        ->assertSee(config('app.name'))
        ->assertSee(date('Y'));
});

test('about page renders successfully', function () {
    $response = $this->get(route('about'));

    $response->assertStatus(200)
        ->assertViewIs('about')
        ->assertSee('About Us')
        ->assertSee('Herald College Kathmandu');
});

test('contact page renders successfully', function () {
    $response = $this->get(route('contact'));

    $response->assertStatus(200)
        ->assertViewIs('contact')
        ->assertSee('Contact Us')
        ->assertSee('info@example.com')
        ->assertSee('Kathmandu, Nepal');
});

test('hello route returns expected greeting string', function () {
    $response = $this->get(route('hello'));

    $response->assertStatus(200)
        ->assertSeeText('Hello, Laravel!');
});

test('greet route defaults to Guest when no name is provided', function () {
    $response = $this->get('/greet');

    $response->assertStatus(200)
        ->assertSeeText('Hello, Guest!');
});

test('greet route greets the provided name', function () {
    $response = $this->get('/greet/Ram');

    $response->assertStatus(200)
        ->assertSeeText('Hello, Ram!');
});

test('application timezone is configured to Asia/Kathmandu', function () {
    expect(config('app.timezone'))->toBe('Asia/Kathmandu');
});
