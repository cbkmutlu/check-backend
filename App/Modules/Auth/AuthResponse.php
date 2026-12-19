<?php

declare(strict_types=1);

namespace App\Modules\Auth;

use App\Core\Abstracts\Resource;
use App\Modules\Company\CompanyResponse;

class AuthResponse extends Resource {
   public int $id;
   public string $name;
   public string $surname;
   public string $email;
   public ?CompanyResponse $company;
}
