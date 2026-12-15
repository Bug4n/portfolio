<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    public function test_homepage_displays_the_contact_form(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('What can I help you with?');
        $response->assertSee('name="message"', false);
        $response->assertSee('placeholder="Enter your name"', false);
        $response->assertSee('placeholder="you@example.com"', false);
        $response->assertSee('placeholder="Tell me about your project or opportunity..."', false);
        $response->assertSee('Send message');
        $response->assertSee('Contact me');
    }

    public function test_valid_contact_submission_sends_email_to_configured_gmail(): void
    {
        Mail::fake();

        config([
            'mail.mailers.smtp.host' => 'smtp.gmail.com',
            'mail.mailers.smtp.username' => 'voncedricmiranda@gmail.com',
            'mail.mailers.smtp.password' => 'test-app-password',
            'mail.from.address' => 'voncedricmiranda@gmail.com',
            'mail.contact_to' => 'voncedricmiranda@gmail.com',
        ]);

        $response = $this->post(route('contact.store'), [
            'name' => 'Alex Visitor',
            'email' => 'alex@example.com',
            'company' => 'Example Company',
            'message' => 'I need a portfolio website.',
        ]);

        $response->assertRedirect('/#contact');
        $response->assertSessionHas('contact_sent', 'Thanks — your message has been sent.');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo('voncedricmiranda@gmail.com')
                && $mail->hasReplyTo('alex@example.com')
                && $mail->name === 'Alex Visitor'
                && $mail->company === 'Example Company'
                && $mail->contactMessage === 'I need a portfolio website.';
        });
    }

    public function test_invalid_contact_submission_returns_errors_without_sending_email(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_submission_reports_missing_gmail_configuration_without_sending_email(): void
    {
        Mail::fake();

        config([
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.username' => null,
            'mail.mailers.smtp.password' => null,
        ]);

        $response = $this->post(route('contact.store'), [
            'name' => 'Alex Visitor',
            'email' => 'alex@example.com',
            'message' => 'I need a portfolio website.',
        ]);

        $response->assertSessionHasErrors('contact');
        $response->assertSessionMissing('contact_sent');

        Mail::assertNothingSent();
    }
}
