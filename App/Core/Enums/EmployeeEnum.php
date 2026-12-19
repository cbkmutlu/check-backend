<?php

declare(strict_types=1);

namespace App\Core\Enums;

enum EmployeeEnum: int {
   case Approver = 100;
   case Preparer = 101;
   case Responsible = 102;
}
