<?php

declare(strict_types=1);

namespace App\Modules\Pictogram;

use System\Upload\Upload;
use App\Core\Abstracts\Service;
use App\Core\Enums\PictogramEnum;
use System\Exception\SystemException;
use App\Modules\Pictogram\PictogramRequest;
use App\Modules\Pictogram\PictogramRepository;

class PictogramService extends Service {
   /** @var PictogramRepository */
   protected mixed $repository;

   public function __construct(
      protected Upload $upload,
      PictogramRepository $repository
   ) {
      $this->repository = $repository;
   }

   /**
    * getAll
    */
   public function getAll(?string $type = null): array {
      $where = [];
      $orderBy = [
         '(order = 0)' => 'ASC',
         'order'       => 'ASC',
         'id'          => 'ASC'
      ];
      if (is_numeric($type) && PictogramEnum::tryFrom((int) $type) !== null) {
         $where = ['type' => (int) $type];
      }

      return $this->repository->findAll($where, $orderBy);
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
   public function createPictogram(PictogramRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $create = $this->repository->create([
               'name' => $request->name,
               'description' => $request->description,
               'type' => $request->type,
               'image' => $request->image,
               'status' => $request->status,
               'order' => $request->order,
            ]);

            return $this->repository->findOne($create->lastInsertId());
         } catch (SystemException $e) {
            $this->unlink($request->image);
            throw $e;
         }
      });
   }

   /**
    * update
    */
   public function updatePictogram(PictogramRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $image = $this->repository->findOne($request->id)['image'] ?? null;
            $update = $request->filterArray([
               'name' => $request->name,
               'description' => $request->description,
               'type' => $request->type,
               'image' => $request->image,
               'status' => $request->status,
               'order' => $request->order,
            ]);
            $this->repository->update($update, ['id' => $request->id]);

            $pictogram = $this->repository->findOne($request->id);
            if (isset($request->image)) {
               $this->unlink($image);
            }

            return $pictogram;
         } catch (SystemException $e) {
            $this->unlink($request->image);
            throw $e;
         }
      });
   }

   /**
    * delete
    */
   public function deletePictogram(int $id): bool {
      $image = $this->repository->findOne($id)['image'] ?? null;

      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      $this->unlink($image);

      return true;
   }

   /**
    * updateOrder
    */
   public function updateOrder(array $fields): array {
      return $this->repository->transaction(function () use ($fields): array {
         $fields = array_map(function ($item) {
            return [
               'id' => $item['id'],
               'order' => $item['order']
            ];
         }, $fields);

         $this->repository->update([
            'order' => ['CASE', 'id', $fields]
         ], ['id' => ['IN', array_column($fields, 'id')]]);

         return $this->repository->findAll(['id' => ['IN', array_column($fields, 'id')]]);
      });
   }

   /**
    * upload image
    */
   public function uploadImage(array $files): array {
      return $this->upload($files, 'pictogram');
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
    * check
    */
   private function checkFields(PictogramRequest $request, bool $create = true): void {
      try {
         if (PictogramEnum::tryFrom($request->type) === null) {
            throw new SystemException('Invalid record type', 400);
         }

         $this->check([
            'name' => $request->name
         ], $request, $create);
      } catch (SystemException $e) {
         if ($request->image) {
            $this->unlink($request->image);
         }
         throw $e;
      }
   }
}
