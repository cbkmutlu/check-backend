<?php

declare(strict_types=1);

namespace App\Modules\Branch;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;

class BranchResponse extends Resource {
   use AuditTrait;

   public int $id;
   public int $region_id;
   public string $name;
}
