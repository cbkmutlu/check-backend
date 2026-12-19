<?php

declare(strict_types=1);

namespace App\Modules\Company;

use System\Upload\Upload;
use App\Core\Abstracts\Service;
use System\Exception\SystemException;
use App\Modules\Company\CompanyRequest;
use App\Modules\Company\CompanyRepository;

class CompanyService extends Service {
   /** @var CompanyRepository */
   protected mixed $repository;

   public function __construct(
      protected Upload $upload,
      CompanyRepository $repository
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
   public function createCompany(CompanyRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $create = $this->repository->create([
               'name' => $request->name,
               'description' => $request->description,
               'image' => $request->image,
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
   public function updateCompany(CompanyRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         try {
            $image = $this->repository->findOne($request->id)['image'] ?? null;
            $update = $request->filterArray([
               'name' => $request->name,
               'description' => $request->description,
               'image' => $request->image,
            ]);
            $this->repository->update($update, ['id' => $request->id]);

            $company = $this->repository->findOne($request->id);
            if (isset($request->image)) {
               $this->unlink($image);
            }

            return $company;
         } catch (SystemException $e) {
            $this->unlink($request->image);
            throw $e;
         }
      });
   }

   /**
    * delete
    */
   public function deleteCompany(int $id): bool {
      $image = $this->repository->findOne($id)['image'] ?? null;

      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      $this->unlink($image);

      return true;
   }

   /**
    * upload image
    */
   public function uploadImage(array $files): array {
      return $this->upload($files, 'company');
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
   private function checkFields(CompanyRequest $request, bool $create = true): void {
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
