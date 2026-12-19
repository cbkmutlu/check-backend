<?php

declare(strict_types=1);

namespace App\Modules\Pictogram;

use System\Database\Database;
use App\Core\Abstracts\Repository;

class PictogramRepository extends Repository {
   public function __construct(
      protected Database $database,
      protected string $table = 'pictogram'
   ) {
   }

   public function findAll(?array $where = [], ?array $orderBy = null): array {
      return $this->database
         ->table($this->table)
         ->select()
         ->where(array_merge([
            'deleted_at' => ['IS NULL']
         ], $where))
         ->orderBy($orderBy)
         ->prepare()
         ->execute($where)
         ->fetchAll();
   }
}
