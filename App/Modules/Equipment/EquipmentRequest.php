<?php

declare(strict_types=1);

namespace App\Modules\Equipment;

use App\Core\Abstracts\Resource;

class EquipmentRequest extends Resource {
   public ?int $id;
   public string $name;
   public ?string $description;
   public ?string $image;

   // relation
   public ?array $equipment_source;

   public function rules(): array {
      return [
         'name' => ['required']
      ];
   }
}
