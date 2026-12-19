<?php

declare(strict_types=1);

namespace App\Modules\Branch;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class BranchRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'branch'
   ) {
   }
}
