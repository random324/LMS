<?php

namespace App\Enums;

enum QuizAttemptStatus: string
{
    case IN_PROGRESS = 'IN_PROGRESS';
    case SUBMITTED = 'SUBMITTED';
    case GRADED = 'GRADED';
    case EXPIRED = 'EXPIRED';
}