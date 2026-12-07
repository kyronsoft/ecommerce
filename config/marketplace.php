<?php

return [
    // Correo del superadministrador (ve todas las tiendas en el backoffice).
    'admin_email' => env('ADMIN_DEFAULT_EMAIL', 'admin@example.com'),

    'sales' => [
        'marketplace_commission_rate' => env('MARKETPLACE_COMMISSION_RATE', 5),
        'marketplace_commission_vat_rate' => env('MARKETPLACE_COMMISSION_VAT_RATE', 19),
    ],
];
