<?php

namespace App\Enums;

enum AccountType: string
{
    case Staff = 'staff';
    case Student = 'student';
    case Parent = 'parent';
}
