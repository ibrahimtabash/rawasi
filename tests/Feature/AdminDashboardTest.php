<?php

use App\Enums\MessageStatus;
use App\Models\ContactMessage;
use App\Models\DonationPledge;
use App\Models\User;
use App\Notifications\NewSubmissionReceived;
use Illuminate\Support\Facades\Notification;

test('non-admin users cannot open the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertForbidden();

    $this->actingAs(User::factory()->create())
        ->get(route('admin.messages.index'))
        ->assertForbidden();
});

test('contact submissions are stored and admins are notified', function () {
    Notification::fake();
    $admin = User::factory()->admin()->create();

    $this->post(route('contact.submit'), [
        'name' => 'Sara',
        'phone' => '0599000000',
        'email' => 'sara@example.com',
        'subject' => 'partnership',
        'message' => 'We want to partner.',
    ])->assertSessionHas('success');

    $message = ContactMessage::sole();
    expect($message->name)->toBe('Sara')
        ->and($message->status)->toBe(MessageStatus::New)
        ->and($message->read_at)->toBeNull();

    Notification::assertSentTo($admin, NewSubmissionReceived::class);
});

test('donation pledges store the custom amount', function () {
    Notification::fake();

    $this->post(route('donate.submit'), [
        'amount' => 'custom',
        'custom_amount' => '320',
        'name' => 'Omar',
        'email' => 'omar@example.com',
    ])->assertSessionHas('success');

    expect((float) DonationPledge::sole()->amount)->toBe(320.0);
});

test('admin dashboard shows real submissions', function () {
    ContactMessage::factory()->create(['name' => 'Real Visitor']);
    DonationPledge::factory()->create(['name' => 'Generous Donor', 'amount' => 75]);

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Real Visitor')
        ->assertSee('Generous Donor')
        ->assertSee('$75');
});

test('admin can view, update and delete a message', function () {
    $admin = User::factory()->admin()->create();
    $message = ContactMessage::factory()->create(['message' => 'Hello Rawasi team']);

    $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk()->assertSee($message->name);

    $this->actingAs($admin)->get(route('admin.messages.show', $message))
        ->assertOk()
        ->assertSee('Hello Rawasi team');
    expect($message->fresh()->read_at)->not->toBeNull();

    $this->actingAs($admin)
        ->patch(route('admin.messages.update', $message), ['status' => 'replied', 'notes' => 'Called back'])
        ->assertSessionHas('status');
    expect($message->fresh())
        ->status->toBe(MessageStatus::Replied)
        ->notes->toBe('Called back');

    $this->actingAs($admin)->delete(route('admin.messages.destroy', $message))
        ->assertRedirect(route('admin.messages.index'));
    expect(ContactMessage::count())->toBe(0);
});

test('admin can filter and export messages', function () {
    $admin = User::factory()->admin()->create();
    ContactMessage::factory()->create(['name' => 'Partner Person', 'subject' => 'partnership']);
    ContactMessage::factory()->create(['name' => 'General Person', 'subject' => 'general']);

    $this->actingAs($admin)->get(route('admin.messages.index', ['subject' => 'partnership']))
        ->assertSee('Partner Person')
        ->assertDontSee('General Person');

    $csv = $this->actingAs($admin)->get(route('admin.messages.export'))->assertOk()->streamedContent();
    expect($csv)->toContain('Partner Person')->toContain('General Person');
});

test('admin can view and update a donation pledge', function () {
    $admin = User::factory()->admin()->create();
    $pledge = DonationPledge::factory()->create();

    $this->actingAs($admin)->get(route('admin.donations.index'))->assertOk()->assertSee($pledge->name);
    $this->actingAs($admin)->get(route('admin.donations.show', $pledge))->assertOk();
    $this->actingAs($admin)->patch(route('admin.donations.update', $pledge), ['status' => 'received']);

    expect($pledge->fresh()->status->value)->toBe('received');
});

test('rawasi:admin command grants dashboard access', function () {
    $user = User::factory()->create(['email' => 'owner@example.com']);

    $this->artisan('rawasi:admin', ['email' => 'owner@example.com'])->assertSuccessful();

    expect($user->fresh()->isAdmin())->toBeTrue();
});
