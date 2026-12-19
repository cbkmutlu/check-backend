<?php

declare(strict_types=1);

namespace App\Modules\Branch;

use App\Core\Abstracts\Resource;

class BranchRequest extends Resource {
   public ?int $id;
   public int $region_id;
   public string $name;

   public function rules(): array {
      return [
         'region_id' => ['required', 'numeric'],
         'name'      => ['required']
      ];
   }
}
