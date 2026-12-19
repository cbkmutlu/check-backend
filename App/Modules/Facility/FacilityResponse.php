<?php

declare(strict_types=1);

namespace App\Modules\Facility;

use App\Core\Abstracts\{AuditTrait, Resource};

class FacilityResponse extends Resource {
    use AuditTrait;

    public int $id;
    public int $company_id;
    public string $name;
}
