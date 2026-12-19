<?php

declare(strict_types=1);

namespace App\Modules\Procedure;

use System\Date\Date;
use System\Exception\SystemException;
use System\Upload\Upload;
use System\Validation\Validation;
use App\Core\Abstracts\Service;
use App\Modules\Employee\EmployeeRepository;
use App\Modules\Facility\FacilityRepository;
use App\Modules\Procedure\ProcedureRepository;
use App\Modules\Procedure\Resources\{ProcedureRequest, ProcedureRequestDraft};
use App\Modules\Source\SourceRepository;

class ProcedureService extends Service {
    /** @var ProcedureRepository */
    protected mixed $repository;

    public function __construct(
        protected Upload $upload,
        protected Date $date,
        protected Validation $validation,
        protected FacilityRepository $facilityRepository,
        protected EmployeeRepository $employeeRepository,
        protected SourceRepository $sourceRepository,
        ProcedureRepository $repository
    ) {
        $this->repository = $repository;
    }

    /**
     * pagination
     */
    public function pagination(array $params): array {
        $page    = max(1, $params['page'] ?? 1);
        $limit   = min(100, max(1, $params['limit'] ?? 20));
        $filter  = $params['filter'] ?? null;

        $count   = $this->repository->findAllCount($filter);

        return [
            'total' => $count,
            'per_page' => $limit,
            'current_page' => $page,
            'last_page' => ceil($count / $limit)
        ];
    }

    /**
     * getAll
     */
    public function getAll(array $params): array {
        $page    = max(1, $params['page'] ?? 1);
        $limit   = min(100, max(1, $params['limit'] ?? 20));
        $offset  = ($page - 1) * $limit;
        $filter  = $params['filter'] ?? null;
        $sortBy  = $params['sortBy'] ?? 'id';
        $orderBy = $params['orderBy'] ?? null;

        $result = $this->repository->findAllLimit([
            'limit' => $limit,
            'offset' => $offset,
            'filter' => $filter,
            'sortBy' => $sortBy,
            'orderBy' => $orderBy
        ]);

        return array_map(function ($procedure) {
            $procedure['facility'] = $this->facilityRepository->findOne($procedure['facility_id']) ?: [];
            $procedure['facility']['company_name'] = $this->facilityRepository->findCompanyById($procedure['facility']['company_id'])['name'];
            return $procedure;
        }, $result);
    }

    /**
     * getOne
     */
    public function getOne(int $id): array {
        $result = $this->repository->findOne($id);

        if (empty($result)) {
            throw new SystemException('Record not found', 404);
        }

        return $this->getRelation($result);
    }

    /**
     * getByReference
     */
    public function getByReference(string $reference): array {
        $result = $this->repository->findOneByReference($reference);

        if (empty($result)) {
            throw new SystemException('Record not found', 404);
        }

        return $this->getRelation($result);
    }

    /**
     * createDraft
     */
    public function createDraftProcedure(ProcedureRequestDraft $request): array {
        return $this->repository->transaction(function () use ($request): array {
            $this->checkFields($request);

            $create = $this->repository->create([
                'facility_id' => $request->facility_id,
                'unit' => $request->unit,
                'no' => $request->no,
                'status' => 0,
                'reference' => $this->generateReferenceCode(),
                'notes' => $request->notes,
                'prepared_at' => $request->prepared_at ? $this->date->setDate($request->prepared_at)->getDate(Date::GENERIC3) : null,
                'prepared_by' => $request->prepared_by
            ]);

            return $this->getOne($create->lastInsertId());
        });
    }

    /**
     * create
     */
    public function createProcedure(ProcedureRequest $request): array {
        return $this->repository->transaction(function () use ($request): array {
            try {
                $this->checkFields($request);

                $create = $this->repository->create([
                    'facility_id' => $request->facility_id,
                    'unit' => $request->unit,
                    'no' => $request->no,
                    'status' => $request->status,
                    'reference' => $this->generateReferenceCode(),
                    'notes' => $request->notes,
                    'steps' => $request->steps,
                    'removes' => $request->removes,
                    'prepared_at' => $request->prepared_at ? $this->date->setDate($request->prepared_at)->getDate(Date::GENERIC3) : null,
                    'prepared_by' => $request->prepared_by
                ]);

                $procedure = $this->repository->findOne($create->lastInsertId());
                $this->createRelation($request, $procedure);

                return $this->getRelation($procedure);
            } catch (SystemException $e) {
                $this->unlinkImage($request);
                throw $e;
            }
        });
    }

    /**
     * update
     */
    public function updateProcedure(ProcedureRequest $request): array {
        return $this->repository->transaction(function () use ($request): array {
            try {
                $this->checkFields($request, false);

                $update = $request->filterArray([
                    'procedure_id' => $request->procedure_id,
                    'facility_id' => $request->facility_id,
                    'unit' => $request->unit,
                    'no' => $request->no,
                    'status' => $request->status,
                    'notes' => $request->notes,
                    'steps' => $request->steps,
                    'removes' => $request->removes,
                    'version' => $request->version,
                    'revised_at' => $request->revised_at ? $this->date->setDate($request->revised_at)->getDate(Date::GENERIC3) : null,
                    'revised_by' => $request->revised_by,
                    'prepared_at' => $request->prepared_at ? $this->date->setDate($request->prepared_at)->getDate(Date::GENERIC3) : null,
                    'prepared_by' => $request->prepared_by
                ]);
                $this->repository->update($update, ['id' => $request->id]);

                $procedure = $this->getOne($request->id);
                $this->updateRelation($request, $procedure);

                return $this->getOne($request->id);
            } catch (SystemException $e) {
                $this->unlinkImage($request);
                throw $e;
            }
        });
    }

    /**
     * delete
     */
    public function deleteProcedure(int $id): bool {
        return $this->repository->transaction(function () use ($id): bool {
            $procedure = $this->getOne($id);
            $images = array_values(array_column($procedure['image_list'], 'image'));
            $thumbs = array_values(array_filter(array_column($procedure['image_list'], 'thumb'), function ($thumb) {
                return !empty($thumb);
            }));
            $image_list = array_values(array_column($procedure['image_list'], 'id'));
            $directive_list = array_values(array_column($procedure['directive_list'], 'id'));

            // procedure
            $this->repository->softDelete([
                'id' => $id,
                'deleted_at' => ['IS NULL']
            ]);

            // approver
            $this->repository->hardDelete([
                'procedure_id' => $id
            ], 'procedure_approver');

            // pictogram
            $this->repository->hardDelete([
                'procedure_id' => $id
            ], 'procedure_pictogram');

            // image
            $this->repository->hardDelete([
                'procedure_id' => $id
            ], 'procedure_image');

            if (!empty($image_list)) {
                // image source
                $this->repository->hardDelete([
                    'image_id' => ['IN', $image_list],
                ], 'image_source');
            }

            // directive
            $this->repository->hardDelete([
                'procedure_id' => $id
            ], 'procedure_directive');

            if (!empty($directive_list)) {
                // directive equipment
                $this->repository->hardDelete([
                    'directive_id' => ['IN', $directive_list],
                ], 'directive_equipment');
                // directive responsible
                $this->repository->hardDelete([
                    'directive_id' => ['IN', $directive_list],
                ], 'directive_responsible');
            }

            // unlink image
            $this->unlink($images);

            // unlink thumb
            $this->unlink($thumbs);

            return true;
        });
    }

    /**
     * upload image
     */
    public function uploadImage(array $files, ?int $procedureId = null): array {
        $upload = $this->upload($files, 'procedure');

        try {
            if ($procedureId) {
                $images = [];
                foreach ($upload as $path) {
                    $images[] = [
                        'procedure_id' => $procedureId,
                        'image' => $path
                    ];
                }

                // bulk insert
                $this->repository->create($images, 'procedure_image');
            }
            return $upload;
        } catch (SystemException $e) {
            $this->unlink($upload);
            throw $e;
        }
    }

    /**
     * delete image
     */
    public function deleteImageById(int $imageId): bool {
        // get image path
        $image = $this->repository->findBy([
            'id' => $imageId
        ], 'procedure_image');
        $image_path = $image['image'];

        // delete image
        $this->repository->hardDelete([
            'id' => $imageId
        ], 'procedure_image');

        // unlink image
        return $this->unlink($image_path);
    }

    /**
     * update status
     */
    public function updateStatus(array $data): bool {
        return $this->repository->transaction(function () use ($data): bool {
            $this->repository->update([
                'status' => $data['status']
            ], ['id' => $data['id']]);

            return true;
        });
    }

    /**
     * get relation
     */
    private function getRelation(array $procedure): array {
        $procedureId = $procedure['id'];
        $procedure['prepared_by'] = $this->employeeRepository->findOne($procedure['prepared_by']) ?: [];
        $procedure['facility'] = $this->facilityRepository->findOne($procedure['facility_id']) ?: [];
        $procedure['pictogram_list'] = $this->repository->getPictogramsByProcedure($procedureId);
        $procedure['approver_list'] = $this->repository->getApproversByProcedure($procedureId);
        $procedure['image_list'] = array_map(function ($item) {
            $item['thumb'] = $this->repository->getThumbByImageId($item['id'])['image'] ?? $item['image'];
            $item['source'] = $this->repository->getSourcesByImage($item['id']);
            return $item;
        }, $this->repository->getImagesByProcedure($procedureId));
        $procedure['directive_list'] = array_map(function ($item) {
            $item['source'] = $this->sourceRepository->findOne($item['source_id']) ?: [];
            $item['responsible_list'] = $this->repository->getResponsiblesByDirective($item['id']);
            $item['equipment_list'] = $this->repository->getEquipmentsByDirective($item['id']);
            return $item;
        }, $this->repository->getDirectivesByProcedure($procedureId));

        return $procedure;
    }

    /**
     * create relation
     */
    private function createRelation(ProcedureRequest $request, array $procedure): void {
        // approver
        if (!empty($request->procedure_approver)) {
            $this->createApprover($request, $procedure);
        }

        // pictogram
        if (!empty($request->procedure_pictogram)) {
            $this->createPictogram($request, $procedure);
        }

        // directive
        if (!empty($request->procedure_directive)) {
            $this->createDirective($request, $procedure);
        }

        // image
        if (!empty($request->procedure_image)) {
            $this->createImage($request, $procedure);
        }
    }

    /**
     * update relation
     */
    private function updateRelation(ProcedureRequest $request, array $procedure): void {
        $this->deleteRelation($request, $procedure);
        $this->createRelation($request, $procedure);
    }

    /**
     * delete relation
     */
    private function deleteRelation(ProcedureRequest $request, array $procedure): void {
        // approver
        $this->deleteApprover($request, $procedure);

        // pictogram
        $this->deletePictogram($request, $procedure);

        // directive
        $this->deleteDirective($request, $procedure);

        // image
        $this->deleteImage($request, $procedure);
    }

    /**
     * create pictogram
     */
    private function createPictogram(ProcedureRequest $request, array $procedure): void {
        $pictogram_list = array_fill_keys(array_column($procedure['pictogram_list'] ?? [], 'id'), true);
        $pictogram_create = [];
        foreach ($request->procedure_pictogram as $pictogramId) {
            if (!isset($pictogram_list[$pictogramId])) {
                $pictogram_create[] = [
                    'procedure_id' => $procedure['id'],
                    'pictogram_id' => $pictogramId
                ];
            }
        }

        if (!empty($pictogram_create)) {
            $this->repository->create($pictogram_create, 'procedure_pictogram');
        }
    }

    /**
     * create approver
     */
    private function createApprover(ProcedureRequest $request, array $procedure): void {
        $approver_list = array_fill_keys(array_column($procedure['approver_list'] ?? [], 'id'), true);
        $approver_create = [];
        foreach ($request->procedure_approver as $employeeId) {
            if (!isset($approver_list[$employeeId])) {
                $approver_create[] = [
                    'procedure_id' => $procedure['id'],
                    'employee_id' => $employeeId
                ];
            }
        }

        if (!empty($approver_create)) {
            $this->repository->create($approver_create, 'procedure_approver');
        }
    }

    /**
     * create directive
     */
    private function createDirective(ProcedureRequest $request, array $procedure): void {
        $responsible_list = [];
        $equipment_list = [];
        foreach ($procedure['directive_list'] ?? [] as $item) {
            $responsible_list[$item['id']] = array_flip(array_column($item['responsible_list'], 'id'));
            $equipment_list[$item['id']] = array_flip(array_column($item['equipment_list'], 'id'));
        }

        foreach ($request->procedure_directive as $directive) {
            $directiveId = $directive['id'] ?? null;
            $directive_payload = [
                'procedure_id'       => $procedure['id'],
                'source_id'          => $directive['source_id'],
                'no'                 => $directive['no'],
                'order'              => $directive['order'],
                'application_method' => $directive['application_method'],
                'control_method'     => $directive['control_method']
            ];

            if (empty($directiveId)) {
                $directiveId = $this->repository->create($directive_payload, 'procedure_directive')->lastInsertId();
            } else {
                $this->repository->update($directive_payload, ['id' => $directiveId], 'procedure_directive');
            }

            if (isset($directive['directive_responsible'])) {
                $responsible_create = [];
                foreach ($directive['directive_responsible'] as $responsibleId) {
                    if (!isset($responsible_list[$directiveId][$responsibleId])) {
                        $responsible_create[] = [
                            'directive_id' => $directiveId,
                            'employee_id'  => $responsibleId
                        ];
                    }
                }

                if (!empty($responsible_create)) {
                    $this->repository->create($responsible_create, 'directive_responsible');
                }

                $responsible_delete = [];
                foreach (array_flip($responsible_list[$directiveId] ?? []) as $employeeId) {
                    if (!in_array($employeeId, $directive['directive_responsible'], true)) {
                        $responsible_delete[] = $employeeId;
                    }
                }

                if (!empty($responsible_delete)) {
                    $this->repository->hardDelete([
                        'directive_id' => $directiveId,
                        'employee_id' => ['IN', $responsible_delete]
                    ], 'directive_responsible');
                }
            }

            if (isset($directive['directive_equipment'])) {
                $equipment_create = [];
                foreach ($directive['directive_equipment'] as $equipment) {
                    if (!isset($equipment_list[$directiveId][$equipment['id']])) {
                        $equipment_create[] = [
                            'directive_id' => $directiveId,
                            'equipment_id' => $equipment['id'],
                            'order' => $equipment['order']
                        ];
                    } else {
                        $equipment_update[] = [
                            'directive_id' => $directiveId,
                            'equipment_id' => $equipment['id'],
                            'order' => $equipment['order']
                        ];
                    }
                }

                if (!empty($equipment_create)) {
                    $this->repository->create($equipment_create, 'directive_equipment');
                }

                if (!empty($equipment_update)) {
                    $this->repository->update([
                        'order' => ['CASE', 'equipment_id', $equipment_update]
                    ], [
                        'directive_id' => $directive['id'],
                        'equipment_id' => ['IN', array_column($equipment_update, 'equipment_id')]
                    ], 'directive_equipment');
                }

                $equipment_delete = [];
                foreach (array_flip($equipment_list[$directiveId] ?? []) as $equipmentId) {
                    if (!in_array($equipmentId, array_column($directive['directive_equipment'], 'id'), true)) {
                        $equipment_delete[] = $equipmentId;
                    }
                }

                if (!empty($equipment_delete)) {
                    $this->repository->hardDelete([
                        'directive_id' => $directive['id'],
                        'equipment_id' => ['IN', $equipment_delete]
                    ], 'directive_equipment');
                }
            }
        }
    }

    /**
     * create image
     */
    private function createImage(ProcedureRequest $request, array $procedure): void {
        foreach ($request->procedure_image as $image) {
            $imageId = $image['id'] ?? null;
            $image_payload = [
                'image'              => $image['image'] ?? null,
                'image_style'        => $image['image_style'] ?? null,
                'image_rotate'       => $image['image_rotate'] ?? 0,
                'dimension_style'    => $image['dimension_style'] ?? null,
                'dimension_portrait' => $image['dimension_portrait'] ?? 0,
                'dimension_ratio'    => $image['dimension_ratio'] ?? '11',
                'order'              => $image['order'] ?? 0,
                'length'             => $image['length'] ?? 0
            ];

            if (empty($imageId)) {
                $imageId = $this->repository->create(array_merge($image_payload, ['procedure_id' => $procedure['id']]), 'procedure_image')->lastInsertId();
            } else {
                $this->repository->update($image_payload, ['id' => $imageId], 'procedure_image');
            }

            if (!empty($image['source'])) {
                $source_create = [];
                $source_update = [];
                foreach ($image['source'] as $source) {
                    $source_payload = [
                        'text'        => $source['text'],
                        'color'       => $source['color'],
                        'label_style' => $source['label_style'],
                        'point_style' => $source['point_style'],
                        'line_style'  => $source['line_style']
                    ];

                    if (!isset($source['id'])) {
                        $source_create[] = array_merge($source_payload, ['image_id' => $imageId]);
                    } else {
                        $source_update[] = array_merge($source_payload, ['image_id' => $imageId, 'id' => $source['id']]);
                    }
                }

                if (!empty($source_create)) {
                    $this->repository->create($source_create, 'image_source');
                }

                if (!empty($source_update)) {
                    $this->repository->update([
                        'image_id'    => ['CASE', 'id', $source_update],
                        'text'        => ['CASE', 'id', $source_update],
                        'color'       => ['CASE', 'id', $source_update],
                        'label_style' => ['CASE', 'id', $source_update],
                        'point_style' => ['CASE', 'id', $source_update],
                        'line_style'  => ['CASE', 'id', $source_update]
                    ], ['id' => ['IN', array_column($source_update, 'id')]], 'image_source');
                }
            }

            if (!empty($image['thumb'])) {
                $this->updateThumb($procedure['id'], $imageId, $image['thumb']);
            }
        }
    }

    /**
     * delete approver
     */
    private function deleteApprover(ProcedureRequest $request, array $procedure): void {
        $approver_list = array_fill_keys($request->procedure_approver, true);
        $approver_diff = [];
        foreach ($procedure['approver_list'] ?? [] as $approver) {
            if (!isset($approver_list[$approver['id']])) {
                $approver_diff[] = $approver['id'];
            }
        }

        if (!empty($approver_diff)) {
            $this->repository->hardDelete([
                'procedure_id' => $procedure['id'],
                'employee_id' => ['IN', $approver_diff]
            ], 'procedure_approver');
        }
    }

    /**
     * delete pictogram
     */
    private function deletePictogram(ProcedureRequest $request, array $procedure): void {
        $pictogram_list = array_fill_keys($request->procedure_pictogram, true);
        $pictogram_diff = [];
        foreach ($procedure['pictogram_list'] ?? [] as $pictogram) {
            if (!isset($pictogram_list[$pictogram['id']])) {
                $pictogram_diff[] = $pictogram['id'];
            }
        }

        if (!empty($pictogram_diff)) {
            $this->repository->hardDelete([
                'procedure_id' => $procedure['id'],
                'pictogram_id' => ['IN', $pictogram_diff]
            ], 'procedure_pictogram');
        }
    }

    /**
     * delete directive
     */
    private function deleteDirective(ProcedureRequest $request, array $procedure): void {
        $directive_list = array_fill_keys(array_column($request->procedure_directive, 'id'), true);
        $directive_diff = [];
        foreach ($procedure['directive_list'] ?? [] as $directive) {
            if (!isset($directive_list[$directive['id']])) {
                $directive_diff[] = $directive['id'];
            }
        }

        if (!empty($directive_diff)) {
            $this->repository->hardDelete([
                'procedure_id' => $procedure['id'],
                'id' => ['IN', $directive_diff]
            ], 'procedure_directive');

            $this->repository->hardDelete([
                'directive_id' => ['IN', $directive_diff]
            ], 'directive_responsible');

            $this->repository->hardDelete([
                'directive_id' => ['IN', $directive_diff]
            ], 'directive_equipment');
        }
    }

    /**
     * delete image
     */
    private function deleteImage(ProcedureRequest $request, array $procedure): void {
        $image_list = array_fill_keys(array_column($request->procedure_image, 'id'), true);
        $image_diff = [];
        foreach ($procedure['image_list'] ?? [] as $image) {
            if (!isset($image_list[$image['id']])) {
                $image_diff[] = $image['id'];
            }
        }

        if (!empty($image_diff)) {
            $image_relation = $this->repository->getImagesByIdList(implode(',', $image_diff));
            $images = array_values(array_column($image_relation, 'image'));
            $thumbs = array_values(array_filter(array_column($image_relation, 'thumb'), function ($thumb) {
                return !empty($thumb);
            }));

            // delete image
            $this->repository->hardDelete([
                'procedure_id' => $procedure['id'],
                'id' => ['IN', $image_diff]
            ], 'procedure_image');

            // delete image thumb
            $this->repository->hardDelete([
                'procedure_id' => $procedure['id'],
                'image_id' => ['IN', $image_diff]
            ], 'procedure_image');

            // delete image source
            $this->repository->hardDelete([
                'image_id' => ['IN', $image_diff]
            ], 'image_source');

            // unlink image
            $this->unlink($images);

            // unlink thumb
            $this->unlink($thumbs);
        }
    }

    private function unlinkImage(ProcedureRequest $request) {
        $images = [];
        $thumbs = [];
        foreach ($request->procedure_image as $item) {
            if (empty($item['id'])) {
                $images[] = $item['image'];
            }
            if (!empty($item['thumb'])) {
                $thumbs[] = $item['thumb'];
            }
        }

        // unlink image
        $this->unlink($images);

        // unlink thumb
        $this->unlink($thumbs);
    }

    /**
     * update image thumb
     */
    private function updateThumb($procedureId, $imageId, $thumb) {
        $image = $this->repository->getThumbByImageId($imageId)['image'] ?? null;

        $this->repository->hardDelete([
            'procedure_id' => $procedureId,
            'image_id' => $imageId,
        ], 'procedure_image');

        $this->repository->create([
            'procedure_id' => $procedureId,
            'image_id' => $imageId,
            'image' => $thumb,
            'order' => 0,
        ], 'procedure_image');

        $this->unlink($image);
    }

    /**
     * check
     */
    private function checkFields(ProcedureRequest|ProcedureRequestDraft $request, bool $create = true): void {
        $this->check([
            'no' => $request->no
        ], $request, $create);

        // check facility_id
        $facility = $this->repository->findBy([
            'id' => $request->facility_id
        ], 'facility');

        if (empty($facility)) {
            throw new \Exception('Facility not found');
        }
    }

    /**
     * generate reference code
     */
    private function generateReferenceCode(int $length = 6): string {
        $entropy = microtime(true) . random_int(1000, 9999);
        $hash = strtoupper(base_convert(substr(sha1($entropy), 0, 16), 16, 36));
        return substr($hash, 0, $length);
    }
}
