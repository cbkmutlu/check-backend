<?php

declare(strict_types=1);

namespace App\Modules\Facility;

use System\Http\{Request, Response};
use App\Core\Abstracts\Controller;
use App\Modules\Facility\{FacilityRequest, FacilityResponse, FacilityService};

/**
 * @OA\Tag(name="Facility", description="Tesis işlemleri")
 */
class FacilityController extends Controller {
    public function __construct(
        protected Response $response,
        protected Request $request,
        protected FacilityService $service
    ) {
    }

    /**
     * @OA\Get(
     *    tags={"Facility"}, path="/facility", summary="Tesis listesi",
     *    @OA\Response(response=200, description="Success")
     * )
     */
    public function getAll(): void {
        $result = $this->service->getAll();
        $list = array_map(function ($item) {
            $response = new FacilityResponse();
            return $response->withData($item);
        }, $result);

        $this->response->json($list);
    }

    /**
     * @OA\Get(tags={"Facility"}, path="/facility/{id}", summary="Tesis detayı (ID'ye göre)",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function getById(int $id): void {
        $result = $this->service->getOne($id);
        $response = new FacilityResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Post(tags={"Facility"}, path="/facility", summary="Tesis ekle",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"company_id", "name"},
     *       @OA\Property(property="company_id", type="integer", example=1),
     *       @OA\Property(property="name", type="string", example="Ana Fabrika")
     *    ))
     * )
     */
    public function create(): void {
        $json = $this->request->json();
        $request = new FacilityRequest();
        $request->assignData($json);

        $result = $this->service->createFacility($request);
        $response = new FacilityResponse();
        $response->withData($result);

        $this->response->json($response, 201);
    }

    /**
     * @OA\Put(tags={"Facility"}, path="/facility", summary="Tesis güncelle",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"id", "company_id", "name"},
     *       @OA\Property(property="id", type="integer", example=1),
     *       @OA\Property(property="company_id", type="integer", example=1),
     *       @OA\Property(property="name", type="string", example="Ana Fabrika")
     *    ))
     * )
     */
    public function update(): void {
        $json = $this->request->json();
        $request = new FacilityRequest();
        $request->assignData($json);

        $result = $this->service->updateFacility($request);
        $response = new FacilityResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Delete(
     *    tags={"Facility"}, path="/facility/{id}", summary="Tesis sil",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function delete(int $id): void {
        $result = $this->service->deleteFacility($id);

        $this->response->json($result);
    }
}
