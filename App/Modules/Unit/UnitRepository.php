<?php

declare(strict_types=1);

namespace App\Modules\Unit;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class UnitRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'unit'
   ) {
   }
}
