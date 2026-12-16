<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Studying = 'studying';
    case OnLeave = 'on_leave';
    case Dropped = 'dropped';
    case Graduated = 'graduated';
}
