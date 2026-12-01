<?php

namespace App\Enums;

enum InvoiceStatus: int
{
    //
    case UNPAID = 1;
    case PAID = 2;

    case PARTIALLY_PAID = 3;
    case OVERDUE = 4;

    case CANCELLED = 5;

    case DRAFT = 6;

}
