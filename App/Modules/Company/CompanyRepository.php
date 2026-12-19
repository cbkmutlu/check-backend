<?php

declare(strict_types=1);

namespace App\Modules\Company;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class CompanyRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'company'
   ) {
   }
}
