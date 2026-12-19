<?php

declare(strict_types=1);

namespace App\Modules\Procedure;

use System\Http\{Request, Response};
use App\Core\Abstracts\Controller;
use App\Modules\Procedure\ProcedureService;
use App\Modules\Procedure\Resources\{ProcedureRequest, ProcedureRequestDraft, ProcedureResponse, ProcedureResponseAll};

/**
 * @OA\Tag(name="Procedure", description="Talimat işlemleri")
 */
class ProcedureController extends Controller {
    public function __construct(
        protected Response $response,
        protected Request $request,
        protected ProcedureService $service
    ) {
    }

    /**
     * @OA\Get(
     *    tags={"Procedure"}, path="/procedure", summary="Talimat listesi",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="page", in="query", required=false, @OA\Schema(type="integer")),
     *    @OA\Parameter(name="limit", in="query", required=false, @OA\Schema(type="integer")),
     *    @OA\Parameter(name="filter", in="query", required=false, @OA\Schema(type="string")),
     *    @OA\Parameter(name="sortBy", in="query", required=false, @OA\Schema(type="string")),
     *    @OA\Parameter(name="orderBy", in="query", required=false, @OA\Schema(type="string", enum={"asc", "desc"}))
     * )
     */
    public function getAll(): void {
        $get = $this->request->get();
        $result = $this->service->getAll($get);
        $meta = $this->service->pagination($get);
        $response = array_map(function ($item) {
            $procedure = new ProcedureResponseAll();
            return $procedure->withData($item);
        }, $result);

        $this->response->json([
            'data' => $response,
            'meta' => $meta
        ]);
    }

    /**
     * @OA\Get(tags={"Procedure"}, path="/procedure/{id}", summary="Talimat detayı (ID'ye göre)",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function getById(int $id): void {
        $result = $this->service->getOne($id);
        $response = new ProcedureResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Get(tags={"Procedure"}, path="/procedure/ref/{reference}", summary="Talimat detayı (Referans'a göre)",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="reference", in="path", required=true, @OA\Schema(type="string"))
     * )
     */
    public function getByReference(string $reference): void {
        $result = $this->service->getByReference($reference);
        $response = new ProcedureResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Post(tags={"Procedure"}, path="/procedure", summary="Talimat ekle",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"facility_id", "no", "unit", "prepared_by"},
     *       @OA\Property(property="facility_id", type="integer", example=1),
     *       @OA\Property(property="unit", type="string", example="Unite"),
     *       @OA\Property(property="no", type="string", example="001"),
     *       @OA\Property(property="status", type="integer", example=1),
     *       @OA\Property(property="notes", type="string", example="Talimatın Kullanılacağı İşler"),
     *       @OA\Property(property="steps", type="string", example="Kilitleme Adımları"),
     *       @OA\Property(property="removes", type="string", example="Kilit ve Etiketlerin Kaldırılması"),
     *       @OA\Property(property="revised_at", type="string", format="date-time", example="2025-10-13 10:00:00"),
     *       @OA\Property(property="revised_by", type="integer", example=1),
     *       @OA\Property(property="prepared_at", type="string", format="date-time", example="2025-10-13 10:00:00"),
     *       @OA\Property(property="prepared_by", type="integer", example=1),
     *       @OA\Property(property="procedure_approver", type="array", example={1}, @OA\Items(type="integer")),
     *       @OA\Property(property="procedure_pictogram", type="array", example={1, 3}, @OA\Items(type="integer")),
     *       @OA\Property(property="procedure_image", type="array", example={}, @OA\Items(type="integer")),
     *       @OA\Property(property="procedure_directive", type="array", example={}, @OA\Items(type="integer"))
     *    ))
     * )
     */
    public function create(): void {
        $json = $this->request->json();
        $request = new ProcedureRequest();
        $request->assignData($json);

        $result = $this->service->createProcedure($request);
        $response = new ProcedureResponse();
        $response->withData($result);

        $this->response->json($response, 201);
    }

    /**
     * @OA\Post(tags={"Procedure"}, path="/procedure/draft", summary="Talimat ekle (Draft)",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"facility_id", "unit"},
     *       @OA\Property(property="facility_id", type="integer", example=1),
     *       @OA\Property(property="unit", type="string", example="Unite"),
     *       @OA\Property(property="no", type="string", example="001"),
     *       @OA\Property(property="notes", type="string", example="Talimatın Kullanılacağı İşler")
     *    ))
     * )
     */
    public function createDraft(): void {
        $json = $this->request->json();
        $user = $this->request->getUser();
        $request = new ProcedureRequestDraft();
        $request->assignData(array_merge($json, [
            'prepared_by' => $user['id']
        ]));

        $result = $this->service->createDraftProcedure($request);
        $response = new ProcedureResponse();
        $response->withData($result);

        $this->response->json($response, 201);
    }

    /**
     * @OA\Put(tags={"Procedure"}, path="/procedure", summary="Talimat güncelle",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"id", "facility_id", "no", "unit", "prepared_by"},
     *       @OA\Property(property="id", type="integer", example=1),
     *       @OA\Property(property="facility_id", type="integer", example=1),
     *       @OA\Property(property="unit", type="string", example="Unite"),
     *       @OA\Property(property="no", type="string", example="001"),
     *       @OA\Property(property="status", type="integer", example=1),
     *       @OA\Property(property="notes", type="string", example="Talimatın Kullanılacağı İşler"),
     *       @OA\Property(property="steps", type="string", example="Kilitleme Adımları"),
     *       @OA\Property(property="removes", type="string", example="Kilit ve Etiketlerin Kaldırılması"),
     *       @OA\Property(property="revised_at", type="string", format="date-time", example="2025-10-13 10:00:00"),
     *       @OA\Property(property="revised_by", type="integer", example=1),
     *       @OA\Property(property="prepared_at", type="string", format="date-time", example="2025-10-13 10:00:00"),
     *       @OA\Property(property="prepared_by", type="integer", example=1),
     *       @OA\Property(property="procedure_approver", type="array", example={1}, @OA\Items(type="integer")),
     *       @OA\Property(property="procedure_pictogram", type="array", example={1, 3}, @OA\Items(type="integer")),
     *       @OA\Property(property="procedure_image", type="array", example={}, @OA\Items(type="integer")),
     *       @OA\Property(property="procedure_directive", type="array", example={}, @OA\Items(type="integer")),
     *    ))
     * )
     */
    public function update(): void {
        $json = $this->request->json();
        $request = new ProcedureRequest();
        $request->assignData($json);

        $result = $this->service->updateProcedure($request);
        $response = new ProcedureResponse();
        $response->withData($result);

        $this->response->json($response);
    }

    /**
     * @OA\Delete(
     *    tags={"Procedure"}, path="/procedure/{id}", summary="Talimat sil",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function delete(int $id): void {
        $result = $this->service->deleteProcedure($id);

        $this->response->json($result);
    }

    /**
     * @OA\Delete(
     *    tags={"Procedure"}, path="/procedure/image/{image_id}", summary="Talimat resmini sil",
     *    @OA\Response(response=200, description="Success"),
     *    @OA\Parameter(name="image_id", in="path", required=true, @OA\Schema(type="integer"))
     * )
     */
    public function deleteImage(int $image_id): void {
        $result = $this->service->deleteImageById($image_id);

        $this->response->json($result);
    }

    /**
     * @OA\Post(tags={"Procedure"}, path="/procedure/image", summary="Talimat resmini yükle",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\Parameter(name="id", in="query", required=false, @OA\Schema(type="integer")),
     *    @OA\RequestBody(required=true, @OA\MediaType(mediaType="multipart/form-data",
     *       @OA\Schema(required={"files[]"},
     *          @OA\Property(property="files[]", type="array", @OA\Items(type="string", format="binary"))
     *       )
     *    ))
     * )
     */
    public function uploadImage(): void {
        $this->service->validate($this->request->get(), [
            'id' => ['nullable', 'integer']
        ]);
        $files = $this->request->files('files');
        $id = $this->request->get('id');
        $result = $this->service->uploadImage($files, (int) $id);

        $this->response->json($result);
    }

    /**
     * @OA\Put(tags={"Procedure"}, path="/procedure/status", summary="Talimat durumunu güncelle",
     *    @OA\Response(response=201, description="Success"),
     *    @OA\RequestBody(required=true, @OA\JsonContent(
     *       required={"id", "status"},
     *       @OA\Property(property="id", type="integer", example=1),
     *       @OA\Property(property="status", type="boolean", example=true)
     *    ))
     * )
     */
    public function updateStatus(): void {
        $this->service->validate($this->request->json(), [
            'id'     => ['required', 'integer'],
            'status' => ['required', 'boolean']
        ]);
        $result = $this->service->updateStatus($this->request->json());

        $this->response->json($result);
    }
}
