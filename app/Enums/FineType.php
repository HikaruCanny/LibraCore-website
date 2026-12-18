<?php

namespace App\Enums;

enum FineType: string
{
    case Overdue = 'overdue';
    case Membership = 'membership';
    case Damage = 'damage';
    case Lost = 'lost';
}
