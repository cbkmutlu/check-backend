<?php

declare(strict_types=1);

namespace App\Modules\Method;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class MethodRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'method'
   ) {
   }

   /**
    * Method'a ait source'ları getir
    */
   public function getSourcesByMethod(int $method_id): array {
      return $this->database
         ->prepare('SELECT s.*
            FROM source s
            INNER JOIN method_source ms ON s.id = ms.source_id
            WHERE s.deleted_at IS NULL
               AND ms.method_id = :method_id
         ')
         ->execute([
            'method_id' => $method_id
         ])
         ->fetchAll();
   }

   /**
    * Source'a ait method'ları getir
    */
   public function getBySource(int $source_id): array {
      return $this->database
         ->prepare('SELECT m.*
            FROM method m
            INNER JOIN method_source ms ON m.id = ms.method_id
            WHERE m.deleted_at IS NULL
               AND ms.source_id = :source_id
         ')
         ->execute([
            'source_id' => $source_id
         ])
         ->fetchAll();
   }
}
