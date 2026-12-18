<?php

namespace App\Enums;

enum MemberStatus: string
{
    case Active = 'active';
    case Expired = 'expired';
    case Suspended = 'suspended';
}
