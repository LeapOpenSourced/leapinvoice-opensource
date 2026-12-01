<?php

namespace App\Enums;

enum InvitationType: string
{
    // For partner to user request.
    case ACCESS_REQUEST = 'access_request';

    // For user to partner request
    case PARTNER_REQUEST = 'partner_request';
}
