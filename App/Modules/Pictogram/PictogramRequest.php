<?php

declare(strict_types=1);

namespace App\Modules\Pictogram;

use App\Core\Abstracts\Resource;

class PictogramRequest extends Resource {
   public ?int $id;
   public string $name;
   public ?string $description;
   public int $type;
   public ?string $image;
   public int $status;
   public int $order;

   public function rules(): array {
      return [
         'name'   => ['required'],
         'type'   => ['required', 'numeric'],
         'status' => ['required', 'numeric'],
         'order'  => ['required', 'numeric'],
      ];
   }
}
