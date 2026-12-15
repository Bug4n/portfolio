<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactMessageController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'company' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $smtpUsername = config('mail.mailers.smtp.username');
        $smtpPassword = config('mail.mailers.smtp.password');
        $recipient = (string) config('mail.contact_to');

        if (
            config('mail.mailers.smtp.host') !== 'smtp.gmail.com'
            || ! is_string($smtpUsername)
            || $smtpUsername === ''
            || ! is_string($smtpPassword)
            || $smtpPassword === ''
            || strcasecmp((string) config('mail.from.address'), $smtpUsername) !== 0
            || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false
        ) {
            Log::error('Contact form email delivery is not configured for Gmail SMTP.');

            return redirect('/#contact')
                ->withInput()
                ->withErrors([
                    'contact' => 'Email delivery is not configured yet. Please try again later.',
                ]);
        }

        try {
            Mail::mailer('smtp')
                ->to($recipient)
                ->send(new ContactMessage(
                    name: $validated['name'],
                    email: $validated['email'],
                    company: $validated['company'] ?? null,
                    contactMessage: $validated['message'],
                ));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect('/#contact')
                ->withInput()
                ->withErrors([
                    'contact' => 'Your message could not be sent. Please try again later.',
                ]);
        }

        return redirect('/#contact')
            ->with('contact_sent', 'Thanks — your message has been sent.');
    }
}
