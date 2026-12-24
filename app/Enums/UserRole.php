<?php

namespace App\Enums;

enum UserRole: string
{
    case Student = 'student';
    case Business = 'business';
    case Admin = 'admin';
}
