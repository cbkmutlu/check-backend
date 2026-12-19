<?php

declare(strict_types=1);

namespace App\Modules\Method;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Controller;
use App\Modules\Method\MethodRequest;
use App\Modules\Method\MethodService;
use App\Modules\Method\MethodResponse;

/**
 * @OA\Tag(name="Method", description="Metod işlemleri")
 */
class MethodController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected MethodService $service
   ) {
   }

   /**
    * @OA\Get(
    *    tags={"Method"}, path="/method", summary="Metod listesi",
    *    @OA\Response(response=200, description="Success")
    * )
    */
   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new MethodResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Get(tags={"Method"}, path="/method/{id}", summary="Metod detayı (ID'ye göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new MethodResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Get(tags={"Method"}, path="/method/source/{id}", summary="Metod detayı (Source'a göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getBySource(int $id): void {
      $result = $this->service->getBySource($id);
      $list = array_map(function ($item) {
         $response = new MethodResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Post(tags={"Method"}, path="/method", summary="Metod ekle",
    *    @OA\Response(response=201, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"type"},
    *       @OA\Property(property="content", type="string", example="Uygulama metodu açıklaması"),
    *       @OA\Property(property="type", type="integer", example=300),
    *       @OA\Property(property="method_source", type="array", @OA\Items(type="integer"), example={1, 2, 3})
    *    ))
    * )
    */
   public function create(): void {
      $json = $this->request->json();
      $method = new MethodRequest();
      $method->assignData($json);

      $result = $this->service->createMethod($method);
      $response = new MethodResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   /**
    * @OA\Put(tags={"Method"}, path="/method", summary="Metod güncelle",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"id", "type"},
    *       @OA\Property(property="id", type="integer", example=1),
    *       @OA\Property(property="content", type="string", example="Uygulama metodu açıklaması"),
    *       @OA\Property(property="type", type="integer", example=300),
    *       @OA\Property(property="method_source", type="array", @OA\Items(type="integer"), example={1, 2, 3})
    *    ))
    * )
    */
   public function update(): void {
      $json = $this->request->json();
      $method = new MethodRequest();
      $method->assignData($json);

      $result = $this->service->updateMethod($method);
      $response = new MethodResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Delete(
    *    tags={"Method"}, path="/method/{id}", summary="Metod sil",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function delete(int $id): void {
      $result = $this->service->deleteMethod($id);

      $this->response->json($result);
   }
}
