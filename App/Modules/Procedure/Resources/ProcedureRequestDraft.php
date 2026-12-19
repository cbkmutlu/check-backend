<?php

declare(strict_types=1);

namespace App\Modules\Procedure\Resources;

use App\Core\Abstracts\Resource;

class ProcedureRequestDraft extends Resource {
   public int $facility_id;
   public string $unit;
   public ?string $no;
   public ?string $notes;
   public ?string $prepared_at;
   public int $prepared_by;

   protected function rules(): array {
      return [
         'facility_id' => ['required', 'numeric'],
         'unit'        => ['required'],
         'prepared_by' => ['required', 'numeric']
      ];
   }

   protected function labels(): array {
      return [
         'facility_id' => 'Tesis',
         'no'          => 'No',
         'unit'        => 'Ünite',
         'prepared_by' => 'Hazırlayan'
      ];
   }
}
