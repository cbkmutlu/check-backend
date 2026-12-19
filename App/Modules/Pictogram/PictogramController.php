<?php

declare(strict_types=1);

namespace App\Modules\Pictogram;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Controller;
use App\Modules\Pictogram\PictogramRequest;
use App\Modules\Pictogram\PictogramService;
use App\Modules\Pictogram\PictogramResponse;

/**
 * @OA\Tag(name="Pictogram", description="Pictogram işlemleri")
 */
class PictogramController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected PictogramService $service
   ) {
   }

   /**
    * @OA\Get(
    *    tags={"Pictogram"}, path="/pictogram", summary="Pictogram listesi",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="type", in="query", required=false, @OA\Schema(type="integer"))
    * )
    */
   public function getAll(): void {
      $type = $this->request->get('type');
      $result = $this->service->getAll($type);
      $list = array_map(function ($item) {
         $response = new PictogramResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Get(tags={"Pictogram"}, path="/pictogram/{id}", summary="Pictogram detayı (ID'ye göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new PictogramResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Post(tags={"Pictogram"}, path="/pictogram", summary="Pictogram ekle",
    *    @OA\Response(response=201, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"name", "type", "status", "order"},
    *       @OA\Property(property="name", type="string", example="Tehlikeli Madde"),
    *       @OA\Property(property="description", type="string", example="Tehlikeli madde pictogramı"),
    *       @OA\Property(property="type", type="integer", example=200),
    *       @OA\Property(property="image", type="string", example="/images/pictograms/hazard.jpg"),
    *       @OA\Property(property="status", type="integer", example=1),
    *       @OA\Property(property="order", type="integer", example=0)
    *    ))
    * )
    */
   public function create(): void {
      $json = $this->request->json();
      $request = new PictogramRequest();
      $request->assignData($json);

      $result = $this->service->createPictogram($request);
      $response = new PictogramResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   /**
    * @OA\Put(tags={"Pictogram"}, path="/pictogram", summary="Pictogram güncelle",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"id", "name", "type", "status", "order"},
    *       @OA\Property(property="id", type="integer", example=1),
    *       @OA\Property(property="name", type="string", example="Tehlikeli Madde"),
    *       @OA\Property(property="description", type="string", example="Tehlikeli madde pictogramı"),
    *       @OA\Property(property="type", type="integer", example=200),
    *       @OA\Property(property="image", type="string", example="/images/pictograms/hazard.jpg"),
    *       @OA\Property(property="status", type="integer", example=1),
    *       @OA\Property(property="order", type="integer", example=0)
    *    ))
    * )
    */
   public function update(): void {
      $json = $this->request->json();
      $request = new PictogramRequest();
      $request->assignData($json);

      $result = $this->service->updatePictogram($request);
      $response = new PictogramResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Delete(
    *    tags={"Pictogram"}, path="/pictogram/{id}", summary="Pictogram sil (image unlink)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function delete(int $id): void {
      $result = $this->service->deletePictogram($id);

      $this->response->json($result);
   }

   /**
    * @OA\Put(tags={"Pictogram"}, path="/pictogram/order", summary="Pictogram sıralamasını toplu güncelle",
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
         $response = new PictogramResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Post(tags={"Pictogram"}, path="/pictogram/image", summary="Pictogram resmini yükle",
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
    *    tags={"Pictogram"}, path="/pictogram/image/{id}", summary="Pictogram resmini sil",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function deleteImage(int $id): void {
      $result = $this->service->deleteImage($id);

      $this->response->json($result);
   }
}
