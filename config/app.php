<?php

return [
    // Self-service sign up. The first account ever created becomes the admin.
    'allow_registration' => env('APP_ALLOW_REGISTER', true),

    // New accounts must confirm their address first. Needs a working mail setup.
    'verify_email' => env('APP_VERIFY_EMAIL', false),
];
