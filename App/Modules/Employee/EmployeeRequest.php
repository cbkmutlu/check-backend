<?php

declare(strict_types=1);

namespace App\Modules\Employee;

use App\Core\Abstracts\Resource;

class EmployeeRequest extends Resource {
   public ?int $id;
   public int $company_id;
   public string $name;
   public string $surname;
   public ?string $title;
   public int $type;

   // relation
   public ?array $employee_source;

   public function rules(): array {
      return [
         'company_id' => ['required', 'numeric'],
         'name'       => ['required'],
         'surname'    => ['required'],
         'title'      => ['nullable'],
         'type'       => ['required', 'numeric'],
      ];
   }
}
