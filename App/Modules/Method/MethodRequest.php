<?php

declare(strict_types=1);

namespace App\Modules\Method;

use App\Core\Abstracts\Resource;

class MethodRequest extends Resource {
   public ?int $id;
   public ?string $content;
   public int $type;

   // relation
   public ?array $method_source;

   public function rules(): array {
      return [
         'content' => ['required'],
         'type'    => ['required', 'numeric']
      ];
   }
}
