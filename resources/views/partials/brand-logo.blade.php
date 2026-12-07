@php
    $variant = $variant ?? 'header';
    $brandLogo = match ($variant) {
        'footer' => config('marketplace.logo_footer_url'),
        'email' => config('marketplace.logo_email_url'),
        default => config('marketplace.logo_url'),
    } ?: 'brand/logo-header.svg';
    $brandLogo = \Illuminate\Support\Str::startsWith($brandLogo, ['http://', 'https://', '//', 'data:']) ? $brandLogo : asset($brandLogo);
@endphp

<span class="brand-logo-shell brand-logo-shell--{{ $variant }}">
    <img
        src="{{ $brandLogo }}"
        alt="La Tienda de Mi Abue"
        class="brand-logo-image brand-logo-image--{{ $variant }}"
    >
</span>
