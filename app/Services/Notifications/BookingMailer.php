<?php

namespace App\Services\Notifications;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\Settings\SettingsService;

/** Branded customer booking emails with an HTML layout and plain-text fallback. */
final class BookingMailer
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly MailSettingsService $mail,
    ) {}

    public function received(Booking $booking, string $accessToken, ?string $verificationToken): void
    {
        $manage = $this->url("/bookings/{$booking->reference}?token={$accessToken}");

        [$status, $actionUrl, $actionLabel, $actionNote] = match ($booking->status) {
            BookingStatus::PendingVerification => [
                ['label' => 'Action required', 'heading' => 'Confirm your booking', 'message' => 'Your booking is reserved, but it is not confirmed yet. Please verify your email address to secure the journey.', 'background' => '#fff4d6', 'color' => '#8a5a00'],
                $this->url("/bookings/verify?token={$verificationToken}"), 'Confirm booking',
                'This confirmation link expires in '.$this->settings->int('coa_verification_ttl_hours').' hours.',
            ],
            BookingStatus::PendingPayment => [
                ['label' => 'Payment required', 'heading' => 'Complete your payment', 'message' => 'Your booking is reserved. Complete payment to confirm your journey and keep this reservation active.', 'background' => '#fff4d6', 'color' => '#8a5a00'],
                $manage, 'Continue to payment',
                'Your reservation is held for '.$this->settings->int('hold_ttl_minutes').' minutes.',
            ],
            default => [
                ['label' => 'Confirmed', 'heading' => 'Your journey is confirmed', 'message' => 'Everything is ready. We look forward to welcoming you on board.', 'background' => '#e4f7ed', 'color' => '#17663b'],
                $manage, 'View booking details', null,
            ],
        };

        $this->send($booking, 'Booking '.$booking->reference, $status, $actionUrl, $actionLabel, $actionNote);
    }

    public function confirmed(Booking $booking): void
    {
        $status = ['label' => 'Confirmed', 'heading' => 'Payment received', 'message' => 'Your payment has been received and your journey is confirmed. We look forward to welcoming you on board.', 'background' => '#e4f7ed', 'color' => '#17663b'];
        $this->send($booking, 'Payment received: '.$booking->reference, $status, null, null, null);
    }

    /** @param array<string, string> $status */
    private function send(Booking $booking, string $subject, array $status, ?string $actionUrl, ?string $actionLabel, ?string $actionNote): void
    {
        $data = $this->templateData($booking, $subject, $status, $actionUrl, $actionLabel, $actionNote);
        $html = view('emails.booking', $data)->render();
        $text = $this->textVersion($data);
        $this->mail->send(
            $booking->customer_email,
            $subject,
            $html,
            $text,
            $this->settings->string('company_email') ?: null,
        );
    }

    /** @return array<string, mixed> */
    private function templateData(Booking $booking, string $subject, array $status, ?string $actionUrl, ?string $actionLabel, ?string $actionNote): array
    {
        $brandName = $this->settings->string('site_name') ?: $this->settings->string('company_legal_name') ?: 'Swiss Limousine';
        $legs = $booking->legs->map(fn ($leg) => [
            'direction' => ucfirst($leg->direction),
            'pickup' => $leg->pickup['address'] ?? '',
            'dropoff' => $leg->dropoff['address'] ?? '',
            'date' => $leg->starts_at->setTimezone('Europe/Zurich')->format('d.m.Y · H:i'),
        ])->all();

        return [
            'subject' => $subject, 'preheader' => $status['message'], 'brandName' => $brandName,
            'brandLogo' => $this->publicUrl($this->settings->string('site_logo_url')), 'status' => $status,
            'actionUrl' => $actionUrl, 'actionLabel' => $actionLabel, 'actionNote' => $actionNote,
            'customerName' => $booking->customer_name, 'reference' => $booking->reference,
            'legs' => $legs, 'vehicle' => $booking->vehicle?->name, 'passengers' => $booking->passengers,
            'luggage' => $booking->luggage, 'net' => $this->money($booking->taxable_amount),
            'vat' => $booking->vat_rate_bp > 0 ? $this->money($booking->vat_amount) : null,
            'vatRate' => $booking->vat_rate_bp > 0 ? number_format($booking->vat_rate_bp / 100, 2).'%' : null,
            'total' => $this->money($booking->total_amount), 'companyEmail' => $this->settings->string('company_email'),
            'companyLegalName' => $this->settings->string('company_legal_name'),
            'companyAddress' => $this->settings->string('company_address'), 'companyPhone' => $this->settings->string('company_phone'),
        ];
    }

    /** @param array<string, mixed> $data */
    private function textVersion(array $data): string
    {
        $lines = [$data['brandName'], '', $data['status']['heading'], $data['status']['message'], ''];
        if ($data['actionUrl']) $lines[] = $data['actionLabel'].': '.$data['actionUrl'];
        $lines[] = '';
        $lines[] = 'Booking reference: '.$data['reference'];
        foreach ($data['legs'] as $leg) $lines[] = $leg['direction'].': '.$leg['pickup'].' to '.$leg['dropoff'].' · '.$leg['date'];
        $lines[] = '';
        $lines[] = 'Total: '.$data['total'];
        if ($data['companyEmail']) $lines[] = 'Contact: '.$data['companyEmail'];
        return implode("\n", $lines);
    }

    private function money(int $rappen): string
    {
        return $this->settings->string('currency').' '.number_format($rappen / 100, 2, '.', "'");
    }

    private function url(string $path): string
    {
        return rtrim((string) config('limo.frontend_url'), '/').$path;
    }

    private function publicUrl(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        return str_starts_with($value, '/') ? rtrim((string) config('limo.frontend_url'), '/').$value : $value;
    }
}
