<?php

return [
    'guards' => [
        'api' => [
            'driver' => 'sanctum',
            'provider' => 'users',
        ],
    ],

    'passwords' => [
        // Same mechanism as a password reset, with its own tokens so that only invitations last a week.
        'invitations' => [
            'provider' => 'users',
            'table' => 'invitation_tokens',
            'expire' => 60 * 24 * 7,
            'throttle' => 60,
        ],
    ],
];
