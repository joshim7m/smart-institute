<?php

use App\Models\About;
use App\Models\Event;
use App\Models\HeroSlider;
use App\Models\Institute;
use App\Models\Notice;
use App\Models\Trade;
use App\Models\WebCourse;

test('home page renders for guests', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Home'));
});

test('home page shows active sliders, trades, courses and notices', function () {
    HeroSlider::factory()->active()->create();
    Trade::factory()->active()->create();
    WebCourse::factory()->active()->create();
    Notice::factory()->active()->create();
    About::factory()->create();
    Institute::factory()->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Home')
            ->has('sliders', 1)
            ->has('trades', 1)
            ->has('courses', 1)
            ->has('notices', 1));
});

test('home page only lists active upcoming events', function () {
    Event::factory()->active()->create(['date' => now()->addDay()]);
    Event::factory()->inactive()->create(['date' => now()->addDay()]);
    Event::factory()->active()->create(['date' => now()->subDay()]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('events', 1));
});
