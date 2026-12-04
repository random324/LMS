<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case DRAFT = 'DRAFT';
    case SUBMITTED = 'SUBMITTED';
    case GRADED = 'GRADED';
    case RETURNED = 'RETURNED';
}