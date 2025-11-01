<?php

namespace App\Enums;

enum TaskPriority : string
{
    case Lite = 'lite';
    case Normal = 'normal';
    case Hard = 'hard';
}
