<?php

declare(strict_types=1);

namespace App\Modules\Equipment;

use System\Upload\Upload;
use App\Core\Abstracts\Service;
use System\Exception\SystemException;
use App\Modules\Equipment\EquipmentRequest;
use App\Modules\Equipment\EquipmentRepository;

class EquipmentService extends Service {
   /** @var EquipmentRepository */
   protected mixed $repository;

   public function __construct(
      protected Upload $upload,
      EquipmentRepository $repository
   ) {
      $this->repository = $repository;
   }

   /**
    * getAll
    */
   public function getAll(): array {
      $equipments = $this->repository->findAll();

      return array_map(function ($equipment) {
         $equipment = $this->getRelation($equipment);
         return $equipment;
      }, $equipments);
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
   public function createEquipment(EquipmentRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $create = $this->repository->create([
               'name' => $request->name,
               'description' => $request->description,
               'image' => $request->image,
            ]);

            $equipment = $this->repository->findOne($create->lastInsertId());
            if (!empty($request->equipment_source)) {
               $this->createRelation($equipment, $request);
            }

            return $this->getRelation($equipment);
         } catch (SystemException $e) {
            $this->unlink($request->image);
            throw $e;
         }
      });
   }

   /**
    * update
    */
   public function updateEquipment(EquipmentRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $equipment = $this->getOne($request->id);
            $image = $equipment['image'] ?? null;
            $update = $request->filterArray([
               'name' => $request->name,
               'description' => $request->description,
               'image' => $request->image,
            ]);
            $this->repository->update($update, ['id' => $request->id]);

            if (isset($request->equipment_source)) {
               $this->updateRelation($equipment, $request);
            }
            if (isset($request->image)) {
               $this->unlink($image);
            }

            return $this->getOne($request->id);
         } catch (SystemException $e) {
            $this->unlink($request->image);
            throw $e;
         }
      });
   }

   /**
    * delete
    */
   public function deleteEquipment(int $id): bool {
      $image = $this->repository->findOne($id)['image'] ?? null;

      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      $this->repository->hardDelete([
         'equipment_id' => $id
      ], 'equipment_source');

      $this->unlink($image);

      return true;
   }

   /**
    * upload image
    */
   public function uploadImage(array $files): array {
      return $this->upload($files, 'equipment');
   }

   /**
    * delete image
    */
   public function deleteImage(int $id): void {
      $image = $this->repository->findOne($id)['image'] ?? null;

      $this->repository->update([
         'image' => null
      ], ['id' => $id]);

      $this->unlink($image);
   }

   /**
    * get relation
    */
   private function getRelation(array $equipment): array {
      $equipmentId = $equipment['id'];
      $equipment['source_list'] = $this->repository->getSourcesByEquipment($equipmentId);

      return $equipment;
   }

   /**
    * create relation
    */
   private function createRelation(array $equipment, EquipmentRequest $request): void {
      $diff = array_values(array_diff($request->equipment_source, array_column($equipment['source_list'] ?? [], 'id')));

      if (!empty($diff)) {
         $fields = array_map(function ($sourceId) use ($equipment) {
            return [
               'equipment_id' => $equipment['id'],
               'source_id' => $sourceId,
            ];
         }, $diff);
         $this->repository->create($fields, 'equipment_source');
      }
   }

   /**
    * update relation
    */
   private function updateRelation(array $equipment, EquipmentRequest $request): void {
      $this->deleteRelation($equipment, $request);
      $this->createRelation($equipment, $request);
   }

   /**
    * delete relation
    */
   private function deleteRelation(array $equipment, EquipmentRequest $request): void {
      $diff = array_values(array_diff(array_column($equipment['source_list'] ?? [], 'id'), $request->equipment_source));

      if (!empty($diff)) {
         $this->repository->hardDelete([
            'equipment_id' => $equipment['id'],
            'source_id' => ['IN', $diff]
         ], 'equipment_source');
      }
   }

   /**
    * check
    */
   private function checkFields(EquipmentRequest $request, bool $create = true): void {
      try {
         $this->check([
            'id' => $request->id
         ], $request, $create);
      } catch (SystemException $e) {
         $this->unlink($request->image);
         throw $e;
      }
   }
}
