<?php

declare(strict_types=1);

namespace App\Modules\Company;

use App\Core\Abstracts\Resource;
use App\Core\Abstracts\AuditTrait;

class CompanyResponse extends Resource {
   use AuditTrait;

   public int $id;
   public string $name;
   public ?string $description;
   public ?string $image;
}
