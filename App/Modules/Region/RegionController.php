<?php

declare(strict_types=1);

namespace App\Modules\Region;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Controller;
use App\Modules\Region\RegionRequest;
use App\Modules\Region\RegionService;
use App\Modules\Region\RegionResponse;

class RegionController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected RegionService $service
   ) {
   }

   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new RegionResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new RegionResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   public function create(): void {
      $json = $this->request->json();
      $request = new RegionRequest();
      $request->assignData($json);

      $result = $this->service->createRegion($request);
      $response = new RegionResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   public function update(): void {
      $json = $this->request->json();
      $request = new RegionRequest();
      $request->assignData($json);

      $result = $this->service->updateRegion($request);
      $response = new RegionResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   public function delete(int $id): void {
      $result = $this->service->deleteRegion($id);

      $this->response->json($result);
   }
}
