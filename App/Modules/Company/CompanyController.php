<?php

declare(strict_types=1);

namespace App\Modules\Company;

use System\Http\{Request, Response};
use App\Core\Abstracts\Controller;
use App\Modules\Company\{CompanyRequest, CompanyResponse, CompanyService};

/**
 * @OA\Tag(name="Company", description="Şirket işlemleri")
 */
class CompanyController extends Controller {
    public function __construct(
        protected Response $response,
        protected Request $request,
        protected CompanyService $service
    ) {
    }

    /**
     * @OA\Get(
     *    tags={"Company"}, path="/company", summary="Şirket listesi",
     *    @OA\Response(response=200, description="Success")
     * )
     */
    public function getAll(): void {
        $result = $this->service->getAll();
        $list = array_map(function ($item) {
            $response = new CompanyResponse();
            return $response->withData($item);
        }, $result);

        $this->response->json($list);
    }

    /**
     * @OA\Get(tags={"Company"}, path="/company/{id}", summary="Şirket detayı (ID'ye göre)",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function getById(int $id): void {
        $result = $this->service->getOne($id);
        $response = new CompanyResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Post(tags={"Company"}, path="/company", summary="Şirket ekle",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"name"},
     *       @OA\Property(property="name", type="string", example="ABC Şirketi"),
     *       @OA\Property(property="description", type="string", example="Şirket açıklaması"),
     *       @OA\Property(property="image", type="string", example="/images/companies/abc.jpg")
     *    ))
     * )
     */
    public function create(): void {
        $json = $this->request->json();
        $request = new CompanyRequest();
        $request->assignData($json);

        $result = $this->service->createCompany($request);
        $response = new CompanyResponse();
        $response->withData($result);

        $this->response->json($response, 201);
    }

    /**
     * @OA\Put(tags={"Company"}, path="/company", summary="Şirket güncelle",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"id", "name"},
     *       @OA\Property(property="id", type="integer", example=1),
     *       @OA\Property(property="name", type="string", example="ABC Şirketi"),
     *       @OA\Property(property="description", type="string", example="Şirket açıklaması"),
     *       @OA\Property(property="image", type="string", example="/images/companies/abc.jpg")
     *    ))
     * )
     */
    public function update(): void {
        $json = $this->request->json();
        $request = new CompanyRequest();
        $request->assignData($json);

        $result = $this->service->updateCompany($request);
        $response = new CompanyResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Delete(
     *    tags={"Company"}, path="/company/{id}", summary="Şirket sil",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function delete(int $id): void {
        $result = $this->service->deleteCompany($id);

        $this->response->json($result);
    }

    /**
     * @OA\Post(tags={"Company"}, path="/company/image", summary="Firma resmini yükle",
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
     *    tags={"Company"}, path="/company/image/{id}", summary="Firma resmini sil",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function deleteImage(int $id): void {
        $result = $this->service->deleteImage($id);

        $this->response->json($result);
    }
}
