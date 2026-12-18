<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Ready = 'ready';
    case Fulfilled = 'fulfilled';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
}
