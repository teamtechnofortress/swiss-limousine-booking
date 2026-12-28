<?php

namespace App\View\Components\Layouts;

use App\Models\Booking;
use App\Models\Enquiry;
use App\Services\Settings\SettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class Admin extends Component
{
    public function __construct(public readonly ?string $title = null) {}

    public function render(): View
    {
        $user = auth()->user();
        $settings = app(SettingsService::class);
        $brandName = $settings->string('site_name')
            ?: $settings->string('company_legal_name')
            ?: 'Swiss Limousine';
        $brandLogo = $settings->string('site_logo_url') ?: null;
        $navCounts = [
            'bookings' => $user?->can('bookings.view') ? Booking::query()->unseen()->count() : 0,
            'enquiries' => $user?->can('enquiries.view') ? Enquiry::query()->whereNull('read_at')->count() : 0,
        ];

        return view('layouts.admin', compact('navCounts', 'brandName', 'brandLogo'));
    }
}
