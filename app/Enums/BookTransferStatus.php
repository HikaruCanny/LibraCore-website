<?php

namespace App\Enums;

enum BookTransferStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case InTransit = 'in_transit';
    case Completed = 'completed';
    case Rejected = 'rejected';
}
