<?php

declare(strict_types=1);

use App\Mail\ContactForm;
use App\Models\Message;
use Illuminate\Support\Facades\Mail;

beforeEach(function (): void {
    config([
        'services.contact_form.email' => 'owner@example.com',
        'services.contact_form.name' => 'Michael',
    ]);

    Mail::fake();
});

it('stores a contact message and ignores a spoofed ip address', function (): void {
    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'subject' => 'Project enquiry',
        'message' => "Hello,\nI would like to talk.",
        'ip_address' => '203.0.113.10',
        'website' => '',
    ])->assertRedirect(route('contact.index'));

    $message = Message::query()->first();

    expect($message)->not->toBeNull()
        ->and($message->name)->toBe('Ada Lovelace')
        ->and($message->email)->toBe('ada@example.com')
        ->and($message->ip_address)->not->toBe('203.0.113.10');

    Mail::assertSent(ContactForm::class);
});

it('strips html from contact fields', function (): void {
    $this->post(route('contact.store'), [
        'name' => 'Ada <script>alert(1)</script>',
        'email' => 'ada@example.com',
        'subject' => 'Hello <b>there</b>',
        'message' => '<p>Hi</p><img src=x onerror=alert(1)>',
    ])->assertRedirect(route('contact.index'));

    $this->assertDatabaseHas('messages', [
        'name' => 'Ada alert(1)',
        'subject' => 'Hello there',
        'message' => 'Hi',
    ]);
});

it('rejects oversized and header-breaking contact fields', function (): void {
    $this->post(route('contact.store'), [
        'name' => "Ada\nBcc: evil@example.com",
        'email' => 'ada@example.com',
        'subject' => str_repeat('a', 256),
        'message' => str_repeat('b', 5001),
    ])->assertSessionHasErrors(['name', 'subject', 'message']);

    expect(Message::query()->count())->toBe(0);
    Mail::assertNothingSent();
});

it('drops submissions that fill the honeypot', function (): void {
    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'subject' => 'Project enquiry',
        'message' => 'Hello',
        'website' => 'https://spam.example',
    ])->assertRedirect(route('contact.index'));

    expect(Message::query()->count())->toBe(0);
    Mail::assertNothingSent();
});

it('does not follow an external referer after a successful submission', function (): void {
    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'subject' => 'Project enquiry',
        'message' => 'Hello',
    ], [
        'Referer' => 'https://evil.example/phish',
    ])->assertRedirect(route('contact.index'));
});

it('throttles repeated contact submissions', function (): void {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('contact.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'subject' => 'Project enquiry '.$attempt,
            'message' => 'Hello',
        ])->assertRedirect(route('contact.index'));
    }

    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'subject' => 'Project enquiry',
        'message' => 'Hello',
    ])->assertTooManyRequests();
});
