<?php

declare(strict_types=1);

namespace App\Modules\Employee;

use App\Core\Abstracts\Service;
use App\Core\Enums\EmployeeEnum;
use System\Exception\SystemException;
use App\Modules\Employee\EmployeeRequest;
use App\Modules\Employee\EmployeeRepository;

class EmployeeService extends Service {
   /** @var EmployeeRepository */
   protected mixed $repository;

   public function __construct(
      EmployeeRepository $repository
   ) {
      $this->repository = $repository;
   }

   /**
    * getAll
    */
   public function getAll(): array {
      $employees = $this->repository->findAll();

      return array_map(function ($employee) {
         $employee = $this->getRelation($employee);
         return $employee;
      }, $employees);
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
   public function createEmployee(EmployeeRequest $request): array {
      $this->checkFields($request);

      return $this->repository->transaction(function () use ($request): array {
         $create = $this->repository->create([
            'company_id' => $request->company_id,
            'name' => $request->name,
            'surname' => $request->surname,
            'title' => $request->title,
            'type' => $request->type
         ]);

         $employee = $this->repository->findOne($create->lastInsertId());
         if (!empty($request->employee_source)) {
            $this->createRelation($employee, $request);
         }

         return $this->getRelation($employee);
      });
   }

   /**
    * update
    */
   public function updateEmployee(EmployeeRequest $request): array {
      $this->checkFields($request, false);

      return $this->repository->transaction(function () use ($request): array {
         $update = $request->filterArray([
            'company_id' => $request->company_id,
            'name' => $request->name,
            'surname' => $request->surname,
            'title' => $request->title,
            'type' => $request->type
         ]);
         $this->repository->update($update, ['id' => $request->id]);

         $employee = $this->getOne($request->id);
         if (isset($request->employee_source)) {
            $this->updateRelation($employee, $request);
         }

         return $this->getOne($request->id);
      });
   }

   /**
    * delete
    */
   public function deleteEmployee(int $id): bool {
      $this->repository->softDelete([
         'id' => $id,
         'deleted_at' => ['IS NULL']
      ]);

      // relation
      $this->repository->hardDelete([
         'employee_id' => $id
      ], 'employee_source');

      return true;
   }

   /**
    * get relation
    */
   private function getRelation(array $employee): array {
      $employeeId = $employee['id'];
      $employee['source_list'] = $this->repository->getSourcesByEmployee($employeeId);

      return $employee;
   }

   /**
    * create relation
    */
   private function createRelation(array $employee, EmployeeRequest $request): void {
      $diff = array_values(array_diff($request->employee_source, array_column($employee['source_list'] ?? [], 'id')));

      if (!empty($diff)) {
         $fields = array_map(function ($sourceId) use ($employee) {
            return [
               'employee_id' => $employee['id'],
               'source_id' => $sourceId,
            ];
         }, $diff);
         $this->repository->create($fields, 'employee_source');
      }
   }

   /**
    * update relation
    */
   private function updateRelation(array $employee, EmployeeRequest $request): void {
      $this->deleteRelation($employee, $request);
      $this->createRelation($employee, $request);
   }

   /**
    * delete relation
    */
   private function deleteRelation(array $employee, EmployeeRequest $request): void {
      $diff = array_values(array_diff(array_column($employee['source_list'] ?? [], 'id'), $request->employee_source));

      if (!empty($diff)) {
         $this->repository->hardDelete([
            'employee_id' => $employee['id'],
            'source_id' => ['IN', $diff]
         ], 'employee_source');
      }
   }

   /**
    * check
    */
   private function checkFields(EmployeeRequest $request, bool $create = true): void {
      if (EmployeeEnum::tryFrom($request->type) === null) {
         throw new SystemException('Invalid record type', 400);
      }

      $this->check([
         'company_id' => $request->company_id,
         'name' => $request->name,
         'surname' => $request->surname
      ], $request, $create);
   }
}
