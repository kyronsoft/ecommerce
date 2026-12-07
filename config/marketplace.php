<?php

return [
    // Correo del superadministrador (ve todas las tiendas en el backoffice).
    'admin_email' => env('ADMIN_DEFAULT_EMAIL', 'admin@example.com'),

    // Logo de la marca. Rutas relativas a public/ o URL absolutas.
    // logo_url: cabecera (fondo claro). Las variantes de pie (fondo oscuro) y correo (PNG)
    // usan logo_url si se define BRAND_LOGO_URL y no tienen su propia variable.
    'logo_url' => env('BRAND_LOGO_URL') ?: 'brand/logo-header.svg',
    'logo_footer_url' => env('BRAND_LOGO_FOOTER_URL') ?: (env('BRAND_LOGO_URL') ?: 'brand/logo-footer.svg'),
    'logo_email_url' => env('BRAND_LOGO_EMAIL_URL') ?: (env('BRAND_LOGO_URL') ?: 'brand/logo-email.png'),

    'sales' => [
        'marketplace_commission_rate' => env('MARKETPLACE_COMMISSION_RATE', 5),
        'marketplace_commission_vat_rate' => env('MARKETPLACE_COMMISSION_VAT_RATE', 19),
    ],
];
