<?php

namespace App\Enums;

enum QuizQuestionType: string
{
    case MULTIPLE_CHOICE = 'MULTIPLE_CHOICE';
    case TRUE_FALSE = 'TRUE_FALSE';
    case ESSAY = 'ESSAY';
}