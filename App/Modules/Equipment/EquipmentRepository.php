<?php

declare(strict_types=1);

namespace App\Modules\Equipment;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class EquipmentRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'equipment'
   ) {
   }

   /**
    * Equipment'a ait source'ları getir
    */
   public function getSourcesByEquipment(int $equipment_id): array {
      return $this->database
         ->prepare('SELECT s.*
            FROM source s
            INNER JOIN equipment_source es ON s.id = es.source_id
            WHERE s.deleted_at IS NULL
               AND es.equipment_id = :equipment_id
         ')
         ->execute([
            'equipment_id' => $equipment_id
         ])
         ->fetchAll();
   }

   /**
    * Source'a ait equipment'ları getir
    */
   public function getBySource(int $source_id): array {
      return $this->database
         ->prepare('SELECT eq.*
            FROM equipment eq
            INNER JOIN equipment_source es ON eq.id = es.equipment_id
            WHERE eq.deleted_at IS NULL
               AND es.source_id = :source_id
         ')
         ->execute([
            'source_id' => $source_id
         ])
         ->fetchAll();
   }
}
