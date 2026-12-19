<?php

declare(strict_types=1);

namespace App\Modules\Facility;

use App\Core\Abstracts\Resource;

class FacilityRequest extends Resource {
    public ?int $id;
    public int $company_id;
    public string $name;

    public function rules(): array {
        return [
            'company_id' => ['required', 'numeric'],
            'name'      => ['required']
        ];
    }
}
