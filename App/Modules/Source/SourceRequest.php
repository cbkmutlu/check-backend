<?php

declare(strict_types=1);

namespace App\Modules\Source;

use App\Core\Abstracts\Resource;

class SourceRequest extends Resource {
   public ?int $id;
   public string $name;
   public string $abbr;
   public ?string $image;
   public ?string $color;
   public int $order;

   public function rules(): array {
      return [
         'name'  => ['required'],
         'abbr'  => ['required'],
         'order' => ['required', 'numeric']
      ];
   }
}
