<?php

declare(strict_types=1);

namespace App\Modules\Unit;

use App\Core\Abstracts\Resource;

class UnitRequest extends Resource {
   public ?int $id;
   public int $facility_id;
   public string $name;

   public function rules(): array {
      return [
         'facility_id' => ['required', 'numeric'],
         'name'        => ['required']
      ];
   }
}
