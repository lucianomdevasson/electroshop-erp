<?php

return [
    'company_name' => env('ELECTROSHOP_COMPANY_NAME', 'ElectroShop'),

    'currency' => [
        'code' => env('ELECTROSHOP_CURRENCY_CODE', 'ARS'),
        'symbol' => env('ELECTROSHOP_CURRENCY_SYMBOL', '$'),
        'label' => env('ELECTROSHOP_CURRENCY_LABEL', 'Pesos argentinos'),
    ],

    'tax' => [
        'default_vat' => env('ELECTROSHOP_DEFAULT_VAT', 21),
    ],

    'contact' => [
        'email' => env('ELECTROSHOP_CONTACT_EMAIL', 'ventas@electroshop.com'),
        'whatsapp' => env('ELECTROSHOP_WHATSAPP', ''),
    ],
];