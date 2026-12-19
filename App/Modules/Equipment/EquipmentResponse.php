<?php

declare(strict_types=1);

namespace App\Modules\Equipment;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;
use App\Core\Abstracts\Collection;
use App\Modules\Source\SourceResponse;

class EquipmentResponse extends Resource {
   use AuditTrait;

   public int $id;
   public string $name;
   public ?string $description;
   public ?string $image;

   // relation
   public Collection $source_list;

   public function __construct() {
      $this->source_list = new Collection(SourceResponse::class);
   }
}
