<?php

declare(strict_types=1);

namespace App\Modules\Unit;

use System\Http\Request;
use System\Http\Response;
use App\Modules\Unit\UnitRequest;
use App\Modules\Unit\UnitService;
use App\Modules\Unit\UnitResponse;
use App\Core\Abstracts\Controller;

class UnitController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected UnitService $service
   ) {
   }

   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new UnitResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new UnitResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   public function create(): void {
      $json = $this->request->json();
      $request = new UnitRequest();
      $request->assignData($json);

      $result = $this->service->createUnit($request);
      $response = new UnitResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   public function update(): void {
      $json = $this->request->json();
      $request = new UnitRequest();
      $request->assignData($json);

      $result = $this->service->updateUnit($request);
      $response = new UnitResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   public function delete(int $id): void {
      $result = $this->service->deleteUnit($id);

      $this->response->json($result);
   }
}
