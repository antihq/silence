<?php

use App\Haiku;

test('generate returns string in adjective-noun format', function () {
    $haiku = Haiku::generate();

    expect($haiku)
        ->toBeString()
        ->toMatch('/^[a-z]+-[a-z]+$/');
});

test('generate produces variety across multiple calls', function () {
    $results = collect(range(1, 100))
        ->map(fn () => Haiku::generate())
        ->unique();

    expect($results->count())->toBeGreaterThan(50);
});
