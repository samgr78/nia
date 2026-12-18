<?php

namespace App\Enums;

enum AnswerStatus: string
{
    case Pending = 'pending';
    case Validated = 'validated';
    case Rejected = 'rejected';
}
