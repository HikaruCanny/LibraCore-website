<?php

namespace App\Enums;

enum EbookAccessRule: string
{
    case ReadOnline = 'read_online';
    case Download = 'download';
    case Restricted = 'restricted';
}
