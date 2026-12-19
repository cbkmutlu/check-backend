<?php

declare(strict_types=1);

namespace App\Modules\Region;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;

class RegionResponse extends Resource {
   use AuditTrait;

   public int $id;
   public int $company_id;
   public string $name;
}
