<?php

declare(strict_types=1);

namespace App\Modules\Unit;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;

class UnitResponse extends Resource {
   use AuditTrait;

   public int $id;
   public int $facility_id;
   public string $name;
}
