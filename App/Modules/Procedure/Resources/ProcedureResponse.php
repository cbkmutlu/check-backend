<?php

declare(strict_types=1);

namespace App\Modules\Procedure\Resources;

use App\Core\Abstracts\{AuditTrait, Collection, Resource};
use App\Modules\Pictogram\PictogramResponse;

class ProcedureResponse extends Resource {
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

    public Employee $prepared_by;
    public Facility $facility;
    public Collection $image_list;
    public Collection $pictogram_list;
    public Collection $approver_list;
    public Collection $directive_list;

    public function __construct() {
        $this->image_list = new Collection(Image::class);
        $this->pictogram_list = new Collection(PictogramResponse::class);
        $this->approver_list = new Collection(Employee::class);
        $this->directive_list = new Collection(Directive::class);
    }
}

class Employee extends Resource {
    public int $id;
    public string $name;
    public ?string $surname;
    public ?string $title;
    public int $type;
}

class Facility extends Resource {
    public int $id;
    public string $name;
    public int $company_id;
}

class Image extends Resource {
    public int $id;
    public string $thumb;
    public string $image;
    public int $length;
    public int $order;
    public ?string $image_style;
    public ?int $image_rotate;
    public ?string $dimension_style;
    public ?int $dimension_portrait;
    public ?string $dimension_ratio;
    public ?array $source;
}

class Source extends Resource {
    public int $id;
    public string $name;
    public string $abbr;
    public string $image;
    public string $color;
    public int $order;
}

class Equipment extends Resource {
    public int $id;
    public string $name;
    public ?string $description;
    public string $image;
}

class Directive extends Resource {
    public int $id;
    public int $procedure_id;
    public int $no;
    public int $order;
    public string $application_method;
    public string $control_method;
    public Source $source;
    public Collection $responsible_list;
    public Collection $equipment_list;

    public function __construct() {
        $this->responsible_list = new Collection(Employee::class);
        $this->equipment_list = new Collection(Equipment::class);
    }
}
