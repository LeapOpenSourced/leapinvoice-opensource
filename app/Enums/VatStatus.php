<?php

namespace App\Enums;

enum VatStatus: string
{
    //
    case PAID = 'paid';

    case PARTIAL = 'partial';

    case PENDING = 'pending';
}
