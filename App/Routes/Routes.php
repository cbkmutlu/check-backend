<?php

declare(strict_types=1);

use App\Core\Middlewares\Auth;
use App\Core\Middlewares\RateLimit;
use App\Modules\Unit\UnitController;
use App\Modules\File\FileController;
use App\Modules\Auth\AuthController;
use App\Modules\Source\SourceController;
use App\Modules\Method\MethodController;
use App\Modules\Region\RegionController;
use App\Modules\Branch\BranchController;
use App\Modules\Company\CompanyController;
use App\Modules\Facility\FacilityController;
use App\Modules\Employee\EmployeeController;
use App\Modules\Pictogram\PictogramController;
use App\Modules\Equipment\EquipmentController;
use App\Modules\Procedure\ProcedureController;

/** @var System\Router\Router $router */

// Public routes
$router->prefix('api/v1/auth')->middleware([RateLimit::class])->group(function () use ($router) {
   $router->post('/login', [AuthController::class, 'login']);
   $router->post('/refresh', [AuthController::class, 'refresh']);
});

// Auth routes
$router->prefix('api/v1/auth')->middleware([Auth::class])->group(function () use ($router) {
   $router->post('/logout', [AuthController::class, 'logout']);
   $router->post('/logoutall', [AuthController::class, 'logoutAll']);
   $router->get('/me', [AuthController::class, 'me']);
});

// File routes
$router->get('api/v1/file', [FileController::class, 'proxyFile']);
$router->prefix('api/v1/file')->middleware([Auth::class])->group(function () use ($router) {
   $router->post('/', [FileController::class, 'uploadFile']);
   $router->patch('/', [FileController::class, 'unlinkFile']);
});

// Source routes
$router->prefix('api/v1/source')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [SourceController::class, 'getAll']);
   $router->get('/{id}', [SourceController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [SourceController::class, 'create']);
   $router->put('/', [SourceController::class, 'update']);
   $router->put('/order', [SourceController::class, 'updateOrder']);
   $router->delete('/{id}', [SourceController::class, 'delete'])->where(['id' => '([0-9]+)']);
   $router->post('/image', [SourceController::class, 'uploadImage']);
   $router->delete('/image/{id}', [SourceController::class, 'deleteImage'])->where(['id' => '([0-9]+)']);
});

// Pictogram routes
$router->prefix('api/v1/pictogram')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [PictogramController::class, 'getAll']);
   $router->get('/{id}', [PictogramController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [PictogramController::class, 'create']);
   $router->put('/', [PictogramController::class, 'update']);
   $router->put('/order', [PictogramController::class, 'updateOrder']);
   $router->delete('/{id}', [PictogramController::class, 'delete'])->where(['id' => '([0-9]+)']);
   $router->post('/image', [PictogramController::class, 'uploadImage']);
   $router->delete('/image/{id}', [PictogramController::class, 'deleteImage'])->where(['id' => '([0-9]+)']);
});

// Equipment routes
$router->prefix('api/v1/equipment')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [EquipmentController::class, 'getAll']);
   $router->get('/{id}', [EquipmentController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->get('/source/{id}', [EquipmentController::class, 'getBySource'])->where(['id' => '([0-9]+)']);
   $router->post('/', [EquipmentController::class, 'create']);
   $router->put('/', [EquipmentController::class, 'update']);
   $router->delete('/{id}', [EquipmentController::class, 'delete'])->where(['id' => '([0-9]+)']);
   $router->post('/image', [EquipmentController::class, 'uploadImage']);
   $router->delete('/image/{id}', [EquipmentController::class, 'deleteImage'])->where(['id' => '([0-9]+)']);
});

// Method routes
$router->prefix('api/v1/method')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [MethodController::class, 'getAll']);
   $router->get('/{id}', [MethodController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->get('/source/{id}', [MethodController::class, 'getBySource'])->where(['id' => '([0-9]+)']);
   $router->post('/', [MethodController::class, 'create']);
   $router->put('/', [MethodController::class, 'update']);
   $router->delete('/{id}', [MethodController::class, 'delete'])->where(['id' => '([0-9]+)']);
});

// Company routes
$router->prefix('api/v1/company')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [CompanyController::class, 'getAll']);
   $router->get('/{id}', [CompanyController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [CompanyController::class, 'create']);
   $router->put('/', [CompanyController::class, 'update']);
   $router->delete('/{id}', [CompanyController::class, 'delete'])->where(['id' => '([0-9]+)']);
   $router->post('/image', [CompanyController::class, 'uploadImage']);
   $router->delete('/image/{id}', [CompanyController::class, 'deleteImage'])->where(['id' => '([0-9]+)']);
});

// Region routes
$router->prefix('api/v1/region')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [RegionController::class, 'getAll']);
   $router->get('/{id}', [RegionController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [RegionController::class, 'create']);
   $router->put('/', [RegionController::class, 'update']);
   $router->delete('/{id}', [RegionController::class, 'delete'])->where(['id' => '([0-9]+)']);
});

// Branch routes
$router->prefix('api/v1/branch')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [BranchController::class, 'getAll']);
   $router->get('/{id}', [BranchController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [BranchController::class, 'create']);
   $router->put('/', [BranchController::class, 'update']);
   $router->delete('/{id}', [BranchController::class, 'delete'])->where(['id' => '([0-9]+)']);
});

// Facility routes
$router->prefix('api/v1/facility')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [FacilityController::class, 'getAll']);
   $router->get('/{id}', [FacilityController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [FacilityController::class, 'create']);
   $router->put('/', [FacilityController::class, 'update']);
   $router->delete('/{id}', [FacilityController::class, 'delete'])->where(['id' => '([0-9]+)']);
});

// Unit routes
$router->prefix('api/v1/unit')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [UnitController::class, 'getAll']);
   $router->get('/{id}', [UnitController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->post('/', [UnitController::class, 'create']);
   $router->put('/', [UnitController::class, 'update']);
   $router->delete('/{id}', [UnitController::class, 'delete'])->where(['id' => '([0-9]+)']);
});

// Employee routes
$router->prefix('api/v1/employee')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [EmployeeController::class, 'getAll']);
   $router->get('/{id}', [EmployeeController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->get('/source/{id}', [EmployeeController::class, 'getBySource'])->where(['id' => '([0-9]+)']);
   $router->post('/', [EmployeeController::class, 'create']);
   $router->put('/', [EmployeeController::class, 'update']);
   $router->delete('/{id}', [EmployeeController::class, 'delete'])->where(['id' => '([0-9]+)']);
});

// Procedure routes
$router->prefix('api/v1/procedure')->middleware([Auth::class])->group(function () use ($router) {
   $router->get('/', [ProcedureController::class, 'getAll']);
   $router->get('/{id}', [ProcedureController::class, 'getById'])->where(['id' => '([0-9]+)']);
   $router->get('/ref/{reference}', [ProcedureController::class, 'getByReference'])->where(['reference' => '([a-zA-Z0-9]+)']);
   $router->post('/draft', [ProcedureController::class, 'createDraft']);
   $router->post('/', [ProcedureController::class, 'create']);
   $router->put('/', [ProcedureController::class, 'update']);
   $router->put('/status', [ProcedureController::class, 'updateStatus']);
   $router->delete('/{id}', [ProcedureController::class, 'delete'])->where(['id' => '([0-9]+)']);
   $router->delete('/image/{id}', [ProcedureController::class, 'deleteImage'])->where(['id' => '([0-9]+)']);
   $router->post('/image', [ProcedureController::class, 'uploadImage']);
});
