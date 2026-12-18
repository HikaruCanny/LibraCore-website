<?php

namespace App\Enums;

enum BookCopyCondition: string
{
    case New = 'new';
    case Good = 'good';
    case Fair = 'fair';
    case Poor = 'poor';
}
