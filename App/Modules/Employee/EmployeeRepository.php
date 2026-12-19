<?php

declare(strict_types=1);

namespace App\Modules\Employee;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class EmployeeRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'employee'
   ) {
   }

   /**
    * Employee'a ait source'ları getir
    */
   public function getSourcesByEmployee(int $employee_id): array {
      return $this->database
         ->prepare('SELECT s.*
            FROM source s
            INNER JOIN employee_source es ON s.id = es.source_id
            WHERE s.deleted_at IS NULL
               AND es.employee_id = :employee_id
         ')
         ->execute([
            'employee_id' => $employee_id
         ])
         ->fetchAll();
   }

   /**
    * Source'a ait employee'ları getir
    */
   public function getBySource(int $source_id): array {
      return $this->database
         ->prepare('SELECT e.*
            FROM employee e
            INNER JOIN employee_source es ON e.id = es.employee_id
            WHERE e.deleted_at IS NULL
               AND es.source_id = :source_id
         ')
         ->execute([
            'source_id' => $source_id
         ])
         ->fetchAll();
   }
}
