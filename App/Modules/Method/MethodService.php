<?php

declare(strict_types=1);

namespace App\Modules\Method;

use App\Core\Enums\MethodEnum;
use App\Core\Abstracts\Service;
use System\Exception\SystemException;
use App\Modules\Method\MethodRequest;
use App\Modules\Method\MethodRepository;

class MethodService extends Service {
   /** @var MethodRepository */
   protected mixed $repository;

   public function __construct(
      MethodRepository $repository
   ) {
      $this->repository = $repository;
   }

   /**
    * getAll
    */
   public function getAll(): array {
      $methods = $this->repository->findAll();

      return array_map(function ($method) {
         $method = $this->getRelation($method);
         return $method;
      }, $methods);
   }

   /**
    * getOne
    */
   public function getOne(int $id): array {
      $result = $this->repository->findOne($id);

      if (empty($result)) {
         throw new SystemException('Record not found', 404);
      }

      return $this->getRelation($result);
   }

   /**
    * getBySource
    */
   public function getBySource(int $id): array {
      return $this->repository->getBySource($id);
   }

   /**
    * create
    */
   public function createMethod(MethodRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         $create = $this->repository->create([
            'content' => $request->content,
            'type' => $request->type
         ]);

         $method = $this->repository->findOne($create->lastInsertId());
         if (!empty($request->method_source)) {
            $this->createRelation($method, $request);
         }

         return $this->getRelation($method);
      });
   }

   /**
    * update
    */
   public function updateMethod(MethodRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         $update = $request->filterArray([
            'content' => $request->content,
            'type' => $request->type
         ]);
         $this->repository->update($update, ['id' => $request->id]);

         $method = $this->getOne($request->id);
         if (isset($request->method_source)) {
            $this->updateRelation($method, $request);
         }

         return $this->getOne($request->id);
      });
   }

   /**
    * delete
    */
   public function deleteMethod(int $id): bool {
      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      $this->repository->hardDelete([
         'method_id' => $id
      ], 'method_source');

      return true;
   }

   /**
    * get relation
    */
   private function getRelation(array $method): array {
      $methodId = $method['id'];
      $method['source_list'] = $this->repository->getSourcesByMethod($methodId);

      return $method;
   }

   /**
    * create relation
    */
   private function createRelation(array $method, MethodRequest $request): void {
      $diff = array_values(array_diff($request->method_source, array_column($method['source_list'] ?? [], 'id')));

      if (!empty($diff)) {
         $fields = array_map(function ($sourceId) use ($method) {
            return [
               'method_id' => $method['id'],
               'source_id' => $sourceId,
            ];
         }, $diff);
         $this->repository->create($fields, 'method_source');
      }
   }

   /**
    * update relation
    */
   private function updateRelation(array $method, MethodRequest $request): void {
      $this->deleteRelation($method, $request);
      $this->createRelation($method, $request);
   }

   /**
    * delete relation
    */
   private function deleteRelation(array $method, MethodRequest $request): void {
      $diff = array_values(array_diff(array_column($method['source_list'], 'id'), $request->method_source));

      if (!empty($diff)) {
         $this->repository->hardDelete([
            'method_id' => $method['id'],
            'source_id' => ['IN', $diff]
         ], 'method_source');
      }
   }

   /**
    * check
    */
   private function checkFields(MethodRequest $request, bool $create = true): void {
      if (MethodEnum::tryFrom($request->type) === null) {
         throw new SystemException('Invalid record type', 400);
      }

      $this->check([
         'id' => $request->id,
      ], $request, $create);
   }
}
