<?php

declare(strict_types=1);

namespace App\Modules\Employee;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;
use App\Core\Abstracts\Collection;
use App\Modules\Source\SourceResponse;

class EmployeeResponse extends Resource {
   use AuditTrait;

   public int $id;
   public int $company_id;
   public string $name;
   public string $surname;
   public ?string $title;
   public int $type;

   // relation
   public Collection $source_list;

   public function __construct() {
      $this->source_list = new Collection(SourceResponse::class);
   }
}
