<?php

declare(strict_types=1);

namespace App\Modules\Region;

use App\Core\Abstracts\Resource;

class RegionRequest extends Resource {
   public ?int $id;
   public int $company_id;
   public string $name;

   public function rules(): array {
      return [
         'company_id' => ['required', 'numeric'],
         'name'       => ['required']
      ];
   }
}
