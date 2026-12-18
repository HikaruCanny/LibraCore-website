<?php

namespace App\Enums;

enum BookCopyStatus: string
{
    case Available = 'available';
    case Issued = 'issued';
    case Reserved = 'reserved';
    case InTransit = 'in_transit';
    case Lost = 'lost';
    case Damaged = 'damaged';
}
