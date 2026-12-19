<?php

declare(strict_types=1);

namespace App\Modules\Source;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;

class SourceResponse extends Resource {
   use AuditTrait;

   public int $id;
   public string $name;
   public string $abbr;
   public ?string $image;
   public ?string $color;
   public int $order;
}
