<?php

return [
    'trial_days' => (int) env('OPTICLASS_TRIAL_DAYS', 30),
    'trial_max_apprenants' => (int) env('OPTICLASS_TRIAL_MAX_APPRENANTS', 150),
    'premium_price' => (int) env('OPTICLASS_PREMIUM_PRICE', 20000),
    'registration_otp_minutes' => (int) env('OPTICLASS_REGISTRATION_OTP_MINUTES', 15),
    'username_suffix_digits' => (int) env('OPTICLASS_USERNAME_SUFFIX_DIGITS', 4),
];
