<?php

declare(strict_types=1);

namespace App\Modules\Procedure\Resources;

use App\Core\Abstracts\{AuditTrait, Resource};

class ProcedureResponseAll extends Resource {
    use AuditTrait;

    public int $id;
    public int $procedure_id;
    public int $facility_id;
    public string $unit;
    public ?string $no;
    public string $reference;
    public int $status;
    public ?string $notes;
    public ?string $steps;
    public ?string $removes;
    public int $version;
    public ?string $revised_at;
    public int $revised_by;
    public ?string $prepared_at;
    public int $prepared_by;

    public array $facility;
}
