<?php

namespace App\Enums;

enum HungarianNavStatus: string
{
    case STORNO = 'STORNO';

    case MODIFY = 'MODIFY';

    case CREATE = 'CREATE';
}
