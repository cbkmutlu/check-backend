<?php

declare(strict_types=1);

namespace App\Modules\Source;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Controller;
use App\Modules\Source\SourceRequest;
use App\Modules\Source\SourceService;
use App\Modules\Source\SourceResponse;

/**
 * @OA\Tag(name="Source", description="Enerji Kaynağı işlemleri")
 */
class SourceController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected SourceService $service
   ) {
   }

   /**
    * @OA\Get(
    *    tags={"Source"}, path="/source", summary="Enerji Kaynağı listesi",
    *    @OA\Response(response=200, description="Success")
    * )
    */
   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new SourceResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Get(tags={"Source"}, path="/source/{id}", summary="Enerji Kaynağı detayı (ID'ye göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new SourceResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Post(tags={"Source"}, path="/source", summary="Enerji Kaynağı ekle",
    *    @OA\Response(response=201, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"name", "abbr"},
    *       @OA\Property(property="name", type="string", example="Su"),
    *       @OA\Property(property="abbr", type="string", example="S"),
    *       @OA\Property(property="image", type="string", example="/images/sources/su.jpg"),
    *       @OA\Property(property="color", type="string", example="#000000")
    *    ))
    * )
    */
   public function create(): void {
      $json = $this->request->json();
      $request = new SourceRequest();
      $request->assignData($json);

      $result = $this->service->createSource($request);
      $response = new SourceResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   /**
    * @OA\Put(tags={"Source"}, path="/source", summary="Enerji Kaynağı güncelle",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"id", "name", "abbr"},
    *       @OA\Property(property="id", type="integer", example=1),
    *       @OA\Property(property="name", type="string", example="Su"),
    *       @OA\Property(property="abbr", type="string", example="S"),
    *       @OA\Property(property="image", type="string", example="/images/sources/su.jpg"),
    *       @OA\Property(property="color", type="string", example="#000000")
    *    ))
    * )
    */
   public function update(): void {
      $json = $this->request->json();
      $request = new SourceRequest();
      $request->assignData($json);

      $result = $this->service->updateSource($request);
      $response = new SourceResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Delete(
    *    tags={"Source"}, path="/source/{id}", summary="Enerji Kaynağı sil (image unlink)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function delete(int $id): void {
      $result = $this->service->deleteSource($id);

      $this->response->json($result);
   }

   /**
    * @OA\Put(tags={"Source"}, path="/source/order", summary="Enerji Kaynağı sıralamasını toplu güncelle",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(type="array",
    *       @OA\Items(required={"id", "order"},
    *          @OA\Property(property="id", type="integer", example=1),
    *          @OA\Property(property="order", type="integer", example=1)
    *       )
    *    ))
    * )
    */
   public function updateOrder(): void {
      $json = $this->request->json();
      $result = $this->service->updateOrder($json);
      $list = array_map(function ($item) {
         $response = new SourceResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Post(tags={"Source"}, path="/source/image", summary="Enerji Kaynağı resmini yükle",
    *    @OA\Response(response=201, description="Success"),
    *    @OA\RequestBody(required=true, @OA\MediaType(mediaType="multipart/form-data",
    *       @OA\Schema(required={"files[]"},
    *          @OA\Property(property="files[]", type="array", @OA\Items(type="string", format="binary"))
    *       )
    *    ))
    * )
    */
   public function uploadImage(): void {
      $files = $this->request->files('files');
      $result = $this->service->uploadImage($files);

      $this->response->json($result);
   }

   /**
    * @OA\Delete(
    *    tags={"Source"}, path="/source/image/{id}", summary="Enerji Kaynağı resmini sil",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function deleteImage(int $id): void {
      $result = $this->service->deleteImage($id);

      $this->response->json($result);
   }
}
