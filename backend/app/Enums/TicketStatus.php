<?php

namespace App\Enums;
use App\Traits\EnumToArray;

enum TicketStatus: string
{
    use EnumToArray;
    case OPEN = 'open';
    case IN_PROGRESS = 'in_progress';
    case RESOLVED = 'resolved';
} 