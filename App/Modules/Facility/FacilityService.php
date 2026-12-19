<?php

declare(strict_types=1);

namespace App\Modules\Facility;

use System\Exception\SystemException;
use App\Core\Abstracts\Service;
use App\Modules\Facility\{FacilityRepository, FacilityRequest};

class FacilityService extends Service {
    /** @var FacilityRepository */
    protected mixed $repository;

    public function __construct(
        FacilityRepository $repository
    ) {
        $this->repository = $repository;
    }

    /**
     * getAll
     */
    public function getAll(): array {
        return $this->repository->findAll();
    }

    /**
     * getOne
     */
    public function getOne(int $id): array {
        $result = $this->repository->findOne($id);

        if (empty($result)) {
            throw new SystemException('Record not found', 404);
        }

        return $result;
    }

    /**
     * create
     */
    public function createFacility(FacilityRequest $request): array {
        $this->checkFields($request);

        return $this->repository->transaction(function () use ($request): array {
            $create = $this->repository->create([
                'company_id' => $request->company_id,
                'name' => $request->name
            ]);

            return $this->repository->findOne($create->lastInsertId());
        });
    }

    /**
     * update
     */
    public function updateFacility(FacilityRequest $request): array {
        $this->checkFields($request, false);

        return $this->repository->transaction(function () use ($request): array {
            $update = $request->filterArray([
                'company_id' => $request->company_id,
                'name' => $request->name
            ]);
            $this->repository->update($update, ['id' => $request->id]);

            return $this->repository->findOne($request->id);
        });
    }

    /**
     * delete
     */
    public function deleteFacility(int $id): bool {
        $this->repository->softDelete([
            'id' => $id,
            'deleted_at' => ['IS NULL']
        ]);

        return true;
    }

    /**
     * check
     */
    private function checkFields(FacilityRequest $request, bool $create = true): void {
        $this->check([
            'company_id' => $request->company_id,
            'name' => $request->name
        ], $request, $create);
    }
}
