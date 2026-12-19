<?php

declare(strict_types=1);

namespace App\Modules\Pictogram;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;

class PictogramResponse extends Resource {
   use AuditTrait;

   public int $id;
   public string $name;
   public ?string $description;
   public int $type;
   public ?string $image;
   public int $status;
   public int $order;
}
