<?php

use Inertia\Testing\AssertableInertia as Assert;

dataset('pages', [
    ['home', 'Home'],
    ['about', 'About'],
    ['products', 'Products'],
    ['support', 'Support'],
    ['contact', 'Contact'],
    ['donate', 'Donate'],
]);

test('marketing pages render their React page with shared translations', function (string $route, string $component) {
    $this->get(route($route))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component($component, false)
            ->has('t.marketing')
            ->has('routes.home')
            ->where('contactInfo.email', config('rawasi.email')));
})->with('pages');

test('contact form validates and flashes a success message', function () {
    $this->from(route('contact'))
        ->post(route('contact.submit'), [])
        ->assertSessionHasErrors(['name', 'phone', 'email', 'message']);

    $this->from(route('contact'))
        ->post(route('contact.submit'), [
            'name' => 'Test User',
            'phone' => '0599000000',
            'email' => 'test@example.com',
            'subject' => 'partnership',
            'message' => 'Hello',
        ])
        ->assertRedirect(route('contact'))
        ->assertSessionHas('success');
});

test('donate form requires a custom amount when custom is selected', function () {
    $this->from(route('donate'))
        ->post(route('donate.submit'), [
            'amount' => 'custom',
            'name' => 'Test User',
            'email' => 'test@example.com',
        ])
        ->assertSessionHasErrors(['custom_amount']);

    $this->from(route('donate'))
        ->post(route('donate.submit'), [
            'amount' => '50',
            'name' => 'Test User',
            'email' => 'test@example.com',
        ])
        ->assertRedirect(route('donate'))
        ->assertSessionHas('success');
});
