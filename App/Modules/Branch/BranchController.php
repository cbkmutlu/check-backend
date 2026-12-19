<?php

declare(strict_types=1);

namespace App\Modules\Branch;

use System\Http\Request;
use System\Http\Response;
use App\Core\Abstracts\Controller;
use App\Modules\Branch\BranchRequest;
use App\Modules\Branch\BranchService;
use App\Modules\Branch\BranchResponse;

class BranchController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected BranchService $service
   ) {
   }

   public function getAll(): void {
      $result = $this->service->getAll();
      $list = array_map(function ($item) {
         $response = new BranchResponse();
         return $response->withData($item);
      }, $result);

      $this->response->json($list);
   }

   public function getById(int $id): void {
      $result = $this->service->getOne($id);
      $response = new BranchResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   public function create(): void {
      $json = $this->request->json();
      $request = new BranchRequest();
      $request->assignData($json);

      $result = $this->service->createBranch($request);
      $response = new BranchResponse();
      $response->withData($result);

      $this->response->json($response, 201);
   }

   public function update(): void {
      $json = $this->request->json();
      $request = new BranchRequest();
      $request->assignData($json);

      $result = $this->service->updateBranch($request);
      $response = new BranchResponse();
      $response->withData($result);

      $this->response->json($response);
   }

   public function delete(int $id): void {
      $result = $this->service->deleteBranch($id);

      $this->response->json($result);
   }
}
