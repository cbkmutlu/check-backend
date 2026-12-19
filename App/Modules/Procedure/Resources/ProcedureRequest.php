<?php

declare(strict_types=1);

namespace App\Modules\Procedure\Resources;

use App\Core\Abstracts\Resource;

class ProcedureRequest extends Resource {
   public ?int $id;
   public ?int $procedure_id;
   public int $facility_id;
   public string $unit;
   public string $no;
   public ?string $reference;
   public ?int $status;
   public ?string $notes;
   public ?string $steps;
   public ?string $removes;
   public ?int $version;
   public ?string $revised_at;
   public ?int $revised_by;
   public ?string $prepared_at;
   public int $prepared_by;

   // relation
   public ?array $procedure_image;
   public ?array $procedure_pictogram;
   public ?array $procedure_approver;
   public ?array $procedure_directive;

   protected function rules(): array {
      return [
         'facility_id'                                     => ['required', 'numeric'],
         'no'                                              => ['required'],
         'unit'                                            => ['required'],
         'prepared_by'                                     => ['required', 'numeric'],
         'procedure_directive.*.procedure_id'              => ['nullable', 'numeric'],
         'procedure_directive.*.source_id'                 => ['required', 'numeric'],
         'procedure_directive.*.no'                        => ['required', 'numeric'],
         'procedure_directive.*.order'                     => ['required', 'numeric'],
         'procedure_directive.*.application_method'        => ['nullable'],
         'procedure_directive.*.control_method'            => ['nullable'],
         'procedure_directive.*.directive_responsible'     => ['nullable', 'array'],
         'procedure_directive.*.directive_equipment'       => ['nullable', 'array'],
      ];
   }

   protected function labels(): array {
      return [
         'facility_id'                                     => 'Tesis',
         'no'                                              => 'No',
         'unit'                                            => 'Ünite',
         'prepared_by'                                     => 'Hazırlayan',
         'procedure_directive.*.procedure_id'              => 'Talimat ID',
         'procedure_directive.*.source_id'                 => 'Enereji Kaynağı',
         'procedure_directive.*.no'                        => 'Yönerge No',
         'procedure_directive.*.order'                     => 'Yönerge Sırası',
         'procedure_directive.*.application_method'        => 'Uygulama Yöntemi',
         'procedure_directive.*.control_method'            => 'Kontrol Yöntemi',
         'procedure_directive.*.directive_responsible'     => 'Yönerge Sorumlusu',
         'procedure_directive.*.directive_equipment'       => 'Yönerge Ekipman',
      ];
   }
}
