<?php

namespace App\Enums;

enum TaskAssignment: string
{
    case Person = 'person';
    case Rotation = 'rotation';
    case Anyone = 'anyone';
}
