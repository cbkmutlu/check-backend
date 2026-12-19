<?php

declare(strict_types=1);

namespace App\Modules\Region;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class RegionRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'region'
   ) {
   }
}
