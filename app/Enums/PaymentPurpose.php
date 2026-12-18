<?php

namespace App\Enums;

enum PaymentPurpose: string
{
    case Fine = 'fine';
    case Membership = 'membership';
}
