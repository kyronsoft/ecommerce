@php
    $emailLogo = config('marketplace.logo_email_url') ?: 'brand/logo-email.png';
    $emailLogo = \Illuminate\Support\Str::startsWith($emailLogo, ['http://', 'https://']) ? $emailLogo : asset($emailLogo);
@endphp
<tr>
    <td bgcolor="#FFFFFF" style="padding:24px 32px 20px;background:#FFFFFF;border-bottom:1px solid #DCE4EE;">
        <a href="{{ url('/') }}" style="text-decoration:none;">
            <img src="{{ $emailLogo }}" width="289" height="64" alt="PlacitaMarket" style="display:block;width:289px;max-width:289px;height:auto;border:0;outline:none;">
        </a>
    </td>
</tr>
