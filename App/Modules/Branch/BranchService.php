<?php

declare(strict_types=1);

namespace App\Modules\Branch;

use App\Core\Abstracts\Service;
use App\Modules\Branch\BranchRequest;
use System\Exception\SystemException;
use App\Modules\Branch\BranchRepository;

class BranchService extends Service {
   /** @var BranchRepository */
   protected mixed $repository;

   public function __construct(
      BranchRepository $repository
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
   public function createBranch(BranchRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         $create = $this->repository->create([
            'region_id' => $request->region_id,
            'name' => $request->name
         ]);

         return $this->repository->findOne($create->lastInsertId());
      });
   }

   /**
    * update
    */
   public function updateBranch(BranchRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         $update = $request->filterArray([
            'region_id' => $request->region_id,
            'name' => $request->name
         ]);
         $this->repository->update($update, ['id' => $request->id]);

         return $this->repository->findOne($request->id);
      });
   }

   /**
    * delete
    */
   public function deleteBranch(int $id): bool {
      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      return true;
   }

   /**
    * check
    */
   private function checkFields(BranchRequest $request, bool $create = true): void {
      $this->check([
         'region_id' => $request->region_id,
         'name' => $request->name
      ], $request, $create);
   }
}
