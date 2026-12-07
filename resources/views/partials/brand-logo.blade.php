@php
    $variant = $variant ?? 'header';
    $brandLogo = config('marketplace.logo_url') ?: asset('wolmart/assets/images/la-tienda-de-mi-abue-logo.png');
@endphp

<span class="brand-logo-shell brand-logo-shell--{{ $variant }}">
    <img
        src="{{ $brandLogo }}"
        alt="La Tienda de Mi Abue"
        class="brand-logo-image brand-logo-image--{{ $variant }}"
    >
</span>
