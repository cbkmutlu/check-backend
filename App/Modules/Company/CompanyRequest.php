<?php

declare(strict_types=1);

namespace App\Modules\Company;

use App\Core\Abstracts\Resource;

class CompanyRequest extends Resource {
   public ?int $id;
   public string $name;
   public ?string $description;
   public ?string $image;

   public function rules(): array {
      return [
         'name' => ['required']
      ];
   }
}
