<?php

declare(strict_types=1);

namespace App\Modules\Equipment;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Resource;
use App\Core\Abstracts\Controller;
use App\Modules\Equipment\EquipmentService;
use App\Modules\Equipment\EquipmentRequest;
use App\Modules\Equipment\EquipmentResponse;

/**
 * @OA\Tag(name="Equipment", description="Ekipman işlemleri")
 */
class EquipmentController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected EquipmentService $service
   ) {
   }

   /**
    * @OA\Get(
    *    tags={"Equipment"}, path="/equipment", summary="Ekipman listesi",
    *    @OA\Response(response=200, description="Success")
    * )
    */
   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new EquipmentResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Get(tags={"Equipment"}, path="/equipment/{id}", summary="Ekipman detayı (ID'ye göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new EquipmentResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Get(tags={"Equipment"}, path="/equipment/source/{id}", summary="Ekipman detayı (Source'a göre)",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function getBySource(int $id): void {
      $result = $this->service->getBySource($id);
      $list = array_map(function ($item) {
         $response = new EquipmentResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   /**
    * @OA\Post(tags={"Equipment"}, path="/equipment", summary="Ekipman ekle",
    *    @OA\Response(response=201, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"name"},
    *       @OA\Property(property="name", type="string", example="Güvenlik Kamerası"),
    *       @OA\Property(property="description", type="string", example="Yüksek çözünürlüklü güvenlik kamerası"),
    *       @OA\Property(property="image", type="string", example="/images/equipments/camera.jpg"),
    *       @OA\Property(property="equipment_source", type="array", @OA\Items(type="integer"), example={1, 2, 3})
    *    ))
    * )
    */
   public function create(): void {
      $json = $this->request->json();
      $request = new EquipmentRequest();
      $request->assignData($json);

      $result = $this->service->createEquipment($request);
      $response = new EquipmentResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   /**
    * @OA\Put(tags={"Equipment"}, path="/equipment", summary="Ekipman güncelle",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\RequestBody(required=true, @OA\JsonContent(
    *       required={"id", "name"},
    *       @OA\Property(property="id", type="integer", example=1),
    *       @OA\Property(property="name", type="string", example="Güvenlik Kamerası"),
    *       @OA\Property(property="description", type="string", example="Yüksek çözünürlüklü güvenlik kamerası"),
    *       @OA\Property(property="image", type="string", example="/images/equipments/camera.jpg"),
    *       @OA\Property(property="equipment_source", type="array", @OA\Items(type="integer"), example={1, 2, 3})
    *    ))
    * )
    */
   public function update(): void {
      $json = $this->request->json();
      $request = new EquipmentRequest();
      $request->assignData($json);

      $result = $this->service->updateEquipment($request);
      $response = new EquipmentResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   /**
    * @OA\Delete(
    *    tags={"Equipment"}, path="/equipment/{id}", summary="Ekipman sil",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function delete(int $id): void {
      $result = $this->service->deleteEquipment($id);

      $this->response->json($result);
   }

   /**
    * @OA\Post(tags={"Equipment"}, path="/equipment/image", summary="Ekipman resmini yükle",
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
    *    tags={"Equipment"}, path="/equipment/image/{id}", summary="Ekipman resmini sil",
    *    @OA\Response(response=200, description="Success"),
    *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
    * )
    */
   public function deleteImage(int $id): void {
      $result = $this->service->deleteImage($id);

      $this->response->json($result);
   }
}
