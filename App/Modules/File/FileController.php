<?php

declare(strict_types=1);

namespace App\Modules\File;

use System\Http\Request;
use System\Http\Response;
use App\Modules\File\FileService;
use App\Core\Abstracts\Controller;

class FileController extends Controller {
   public function __construct(
      protected Response $response,
      protected Request $request,
      protected FileService $service
   ) {
   }

   public function uploadFile(): void {
      $files = $this->request->files('files');
      $result = $this->service->uploadFile($files);

      $this->response->json($result, 201);
   }

   public function unlinkFile(): void {
      $json = $this->request->json('path');
      $result = $this->service->unlinkFile($json);

      $this->response->json($result);
   }

   public function proxyFile(): void {
      $path = $this->request->get('path');
      $result = $this->service->proxyFile($path);

      $this->response->json($result);
   }
}
