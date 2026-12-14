<?php

return [
    'enforcement' => env('SUBSCRIPTION_ENFORCEMENT', false),
    'warning_days' => (int) env('SUBSCRIPTION_WARNING_DAYS', 5),
];
