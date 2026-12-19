<?php

declare(strict_types=1);

namespace App\Modules\Unit;

use App\Core\Abstracts\Service;
use App\Modules\Unit\UnitRequest;
use App\Modules\Unit\UnitRepository;
use System\Exception\SystemException;

class UnitService extends Service {
   /** @var UnitRepository */
   protected mixed $repository;

   public function __construct(
      UnitRepository $repository
   ) {
      $this->repository = $repository;
   }

   /**
    * getAll
    */
   public function getAll(): array {
      return $this->repository->findAll();
   }

   /**
    * getOne
    */
   public function getOne(int $id): array {
      $result = $this->repository->findOne($id);

      if (empty($result)) {
         throw new SystemException('Record not found', 404);
      }

      return $result;
   }

   /**
    * create
    */
   public function createUnit(UnitRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         $create = $this->repository->create([
            'facility_id' => $request->facility_id,
            'name' => $request->name
         ]);

         return $this->repository->findOne($create->lastInsertId());
      });
   }

   /**
    * update
    */
   public function updateUnit(UnitRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         $update = $request->filterArray([
            'facility_id' => $request->facility_id,
            'name' => $request->name
         ]);
         $this->repository->update($update, ['id' => $request->id]);

         return $this->repository->findOne($request->id);
      });
   }

   /**
    * delete
    */
   public function deleteUnit(int $id): bool {
      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      return true;
   }

   /**
    * check
    */
   private function checkFields(UnitRequest $request, bool $create = true): void {
      $this->check([
         'facility_id' => $request->facility_id,
         'name' => $request->name
      ], $request, $create);
   }
}
