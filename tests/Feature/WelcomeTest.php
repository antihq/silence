<?php

use Livewire\Livewire;

test('page loads successfully', function () {
    $response = $this->get('/');

    $response->assertOk();
});

test('page displays haiku', function () {
    $response = $this->get('/');

    $response->assertSee('Your generated haiku name');
});

test('livewire component initializes with haiku', function () {
    $component = Livewire::test('pages::welcome');

    $component->assertOk();

    $haiku = $component->get('haiku');

    expect($haiku)->toMatch('/^[a-z]+-[a-z]+$/');
});

test('generate action creates new haiku', function () {
    $component = Livewire::test('pages::welcome');

    $component->call('generate');

    $newHaiku = $component->get('haiku');

    expect($newHaiku)->toMatch('/^[a-z]+-[a-z]+$/');
});

test('generate button visible in response', function () {
    $response = $this->get('/');

    $response->assertSee('Generate');
});
