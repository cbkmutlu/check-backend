<?php

declare(strict_types=1);

namespace App\Modules\Facility;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class FacilityRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'facility'
   ) {
   }
}
