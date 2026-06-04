<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Required Payment Amount
    |--------------------------------------------------------------------------
    |
    | This is the amount users are required to pay to activate their account.
    | In the admin panel, you will be able to override this dynamically via
    | a settings table in the database. For now, this config acts as the
    | default fallback value.
    |
    */
    'amount' => env('PAYMENT_AMOUNT', 2200),
];
