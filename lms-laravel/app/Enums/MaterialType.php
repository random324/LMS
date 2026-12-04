<?php

namespace App\Enums;

enum MaterialType: string
{
    case TEXT = 'TEXT';
    case FILE = 'FILE';
    case VIDEO = 'VIDEO';
    case LINK = 'LINK';
}