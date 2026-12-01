<?php

namespace App\Helpers;

use App\Models\InvoiceEmail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

trait EmailHelper
{
    //
    public function triggerEmail(
        array $fields,
        string $name,
        string $email,
        int $invoiceId
    ): array {
        $token = config('app.email_trigger.api_key');
        $baseUrl = config('app.email_trigger.api_url');
        if (blank($baseUrl)) {
            return $this->emailTriggerNotConfigured();
        }
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json',
        ])->post($baseUrl, [
            'fields' => $fields,
            'name' => $name,
            'email' => $email,
        ]);

        $slug = Session::get('tenant.slug');
        $invoiceEmail = InvoiceEmail::updateOrCreate(
            [
                'invoice_id' => $invoiceId,
                'recipient_email' => $email,
                'slug' => $slug,
            ],
            [
                'subject' => "Invoice #{$fields['invoice_number']}",
                'body' => "Dear {$name}, please find your invoice attached.",
                'fields' => $fields,
            ]
        );


        if ($response->getStatusCode() >= 400) {
            // REmove the record if the email failed to send
            $invoiceEmail->delete();
        }

        return $response->json();
    }

    public function triggerEmailAll(
        array $fields,
        string $name,
        string $email,
    ): array {
        $token = config('app.email_trigger.api_key');
        $baseUrl = config('app.email_trigger.api_url');
        if (blank($baseUrl)) {
            return $this->emailTriggerNotConfigured();
        }
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json',
        ])->post($baseUrl, [
            'fields' => $fields,
            'name' => $name,
            'email' => $email,
        ]);

        $response->throw();

        return $response->json();
    }

    public function triggerEmailOverdue(
        array $fields,
        string $name,
        string $email,
        int $invoiceId
    ): array {
        $token = config('app.email_trigger_overdue.api_key');
        $baseUrl = config('app.email_trigger_overdue.api_url');
        if (blank($baseUrl)) {
            return $this->emailTriggerNotConfigured();
        }
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json',
        ])->post($baseUrl, [
            'fields' => $fields,
            'name' => $name,
            'email' => $email,
        ]);

        $slug = Session::get('tenant.slug');
        $invoiceEmail = InvoiceEmail::updateOrCreate(
            [
                'invoice_id' => $invoiceId,
                'recipient_email' => $email,
                'slug' => $slug,
            ],
            [
                'subject' => "⚠️ Overdue Invoice #{$fields['invoice_number']}",
                'body' => "Dear {$name},\n\nInvoice #{$fields['invoice_number']} is overdue. Please pay the remaining balance as soon as possible.\n\nThank you.",
                'fields' => $fields,
            ]
        );

        // Throw exception on 4xx / 5xx
        // $response->throw();
        \Log::info('Email Event', [
            'status' => $response->getStatusCode(),
            'message' => $response->json()['message'] ?? null,
            'response' => $response->json(),
        ]);
        if ($response->getStatusCode() >= 400) {
            // REmove the record if the email failed to send
            $invoiceEmail->delete();
        }

        return $response->json();
    }

    public function triggerEmailPaid(
        array $fields,
        string $name,
        string $email,
        int $invoiceId
    ): array {
        $token = config('app.email_trigger_paid.api_key');
        $baseUrl = config('app.email_trigger_paid.api_url');
        if (blank($baseUrl)) {
            return $this->emailTriggerNotConfigured();
        }
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json',
        ])->post($baseUrl, [
            'fields' => $fields,
            'name' => $name,
            'email' => $email,
        ]);

        $slug = Session::get('tenant.slug');
        $invoiceEmail = InvoiceEmail::updateOrCreate(
            [
                'invoice_id' => $invoiceId,
                'recipient_email' => $email,
                'slug' => $slug,
            ],
            [
                'subject' => "Invoice #{$fields['invoice_number']}",
                'body' => "Dear {$name}, This invoice is marked as paid.",
                'fields' => $fields,
            ]
        );
        // Throw exception on 4xx / 5xx
        // $response->throw();
        if ($response->getStatusCode() >= 400) {
            // REmove the record if the email failed to send
            $invoiceEmail->delete();
        }

        return $response->json();
    }

    public function triggerEmailReminder(
        array $fields,
        string $name,
        string $email,
        int $invoiceId
    ): array {
        $token = config('app.email_trigger.api_key');
        $baseUrl = config('app.email_trigger.api_url');
        if (blank($baseUrl)) {
            return $this->emailTriggerNotConfigured();
        }
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json',
        ])->post($baseUrl, [
            'fields' => $fields,
            'name' => $name,
            'email' => $email,
        ]);

        $slug = Session::get('tenant.slug');
        $invoiceEmail = InvoiceEmail::updateOrCreate(
            [
                'invoice_id' => $invoiceId,
                'recipient_email' => $email,
                'slug' => $slug,
            ],
            [
                'subject' => "Payment Reminder for Invoice #{$fields['invoice_number']}",
                'body' => "Dear {$name}, please find your invoice attached.",
                'fields' => $fields,
            ]
        );
        // Throw exception on 4xx / 5xx
        \Log::info('Email Event', [
            'status' => $response->getStatusCode(),
            'response' => $response->json(),
        ]);
        // $response->throw();

        if ($response->getStatusCode() >= 400) {
            // REmove the record if the email failed to send
            $invoiceEmail->delete();
        }

        return $response->json();
    }

    /**
     * The email trigger API is optional; without it these emails are skipped.
     */
    private function emailTriggerNotConfigured(): array
    {
        \Log::warning('Email trigger API is not configured (EMAIL_TRIGGER_* env vars); email not sent.');

        return ['success' => false, 'message' => 'Email sending is not configured.'];
    }
}
