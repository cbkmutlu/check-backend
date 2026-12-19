<?php

declare(strict_types=1);

namespace App\Modules\Source;

use System\Upload\Upload;
use App\Core\Abstracts\Service;
use System\Exception\SystemException;
use App\Modules\Source\SourceRequest;
use App\Modules\Source\SourceRepository;

class SourceService extends Service {
   /** @var SourceRepository */
   protected mixed $repository;

   public function __construct(
      protected Upload $upload,
      SourceRepository $repository
   ) {
      $this->repository = $repository;
   }

   /**
    * getAll
    */
   public function getAll(?array $where = []): array {
      $orderBy = [
         '(order = 0)' => 'ASC',
         'order'       => 'ASC',
         'id'          => 'ASC'
      ];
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
   public function createSource(SourceRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $create = $this->repository->create([
               'name' => $request->name,
               'abbr' => $request->abbr,
               'image' => $request->image,
               'color' => $request->color,
               'order' => $request->order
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
   public function updateSource(SourceRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $image = $this->getOne($request->id)['image'] ?? null;
            $update = $request->filterArray([
               'name' => $request->name,
               'abbr' => $request->abbr,
               'image' => $request->image,
               'color' => $request->color,
               'order' => $request->order
            ]);
            $this->repository->update($update, ['id' => $request->id]);

            $source = $this->repository->findOne($request->id);
            if (isset($request->image)) {
               $this->unlink($image);
            }

            return $source;
         } catch (SystemException $e) {
            $this->unlink($request->image);
            throw $e;
         }
      });
   }

   /**
    * delete
    */
   public function deleteSource(int $id): bool {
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
      return $this->upload($files, 'source');
   }

   /**
    * deleteImage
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
   private function checkFields(SourceRequest $request, bool $create = true): void {
      try {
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
