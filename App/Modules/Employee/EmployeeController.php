<?php

declare(strict_types=1);

namespace App\Modules\Employee;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Controller;
use App\Modules\Employee\EmployeeRequest;
use App\Modules\Employee\EmployeeService;
use App\Modules\Employee\EmployeeResponse;

/**
 * @OA\Tag(name="Employee", description="Çalışan işlemleri")
 */
class EmployeeController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected EmployeeService $service
   ) {
   }

   /**
    * @OA\Get(
    *    tags={"Employee"}, path="/employee", summary="Çalışan listesi",
    *    @OA\Response(response=200, description="Success")
    * )
    */
   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new EmployeeResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Get(tags={"Employee"}, path="/employee/{id}", summary="Çalışan detayı (ID'ye göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new EmployeeResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Get(tags={"Employee"}, path="/employee/source/{id}", summary="Çalışan detayı (Source'a göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getBySource(int $id): void {
      $result = $this->service->getBySource($id);
      $list = array_map(function ($item) {
         $response = new EmployeeResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Post(tags={"Employee"}, path="/employee", summary="Çalışan ekle",
    *    @OA\Response(response=201, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"name", "surname", "type"},
    *       @OA\Property(property="name", type="string", example="Ahmet"),
    *       @OA\Property(property="surname", type="string", example="Yılmaz"),
    *       @OA\Property(property="type", type="integer", example=100),
    *       @OA\Property(property="employee_source", type="array", @OA\Items(type="integer"), example={1, 2, 3})
    *    ))
    * )
    */
   public function create(): void {
      $json = $this->request->json();
      $request = new EmployeeRequest();
      $request->assignData($json);

      $result = $this->service->createEmployee($request);
      $response = new EmployeeResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   /**
    * @OA\Put(tags={"Employee"}, path="/employee", summary="Çalışan güncelle",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"id", "name", "surname", "type"},
    *       @OA\Property(property="id", type="integer", example=1),
    *       @OA\Property(property="name", type="string", example="Ahmet"),
    *       @OA\Property(property="surname", type="string", example="Yılmaz"),
    *       @OA\Property(property="type", type="integer", example=100),
    *       @OA\Property(property="employee_source", type="array", @OA\Items(type="integer"), example={1, 2, 3})
    *    ))
    * )
    */
   public function update(): void {
      $json = $this->request->json();
      $request = new EmployeeRequest();
      $request->assignData($json);

      $result = $this->service->updateEmployee($request);
      $response = new EmployeeResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Delete(
    *    tags={"Employee"}, path="/employee/{id}", summary="Çalışan sil",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function delete(int $id): void {
      $result = $this->service->deleteEmployee($id);

      $this->response->json($result);
   }
}
