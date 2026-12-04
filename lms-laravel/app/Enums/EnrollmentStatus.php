<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case ACTIVE = 'ACTIVE';
    case COMPLETED = 'COMPLETED';
    case DROPPED = 'DROPPED';
}