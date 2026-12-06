<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

csrf_check_or_fail();

use GROW\Support\Response;
use GROW\Repositories\PlanRepository;
use GROW\Services\PlanService;

try {
    $payload = json_input();
    $action = (string) ($payload['action'] ?? 'save');

    $repository = new PlanRepository(db());
    $service = new PlanService($repository);

    match ($action) {
        'save' => (function () use ($service, $payload) {
            $result = $service->save($payload);
            Response::success($result);
        })(),

        'change_status' => (function () use ($service, $payload) {
            $id = (int) ($payload['id'] ?? 0);
            $status = (string) ($payload['status'] ?? '');
            $result = $service->changeStatus($id, $status);
            Response::success($result);
        })(),

        'delete' => (function () use ($repository, $payload) {
            $id = (int) ($payload['id'] ?? 0);
            if ($id <= 0) Response::error('شناسه نامعتبر است.', 400);
            if (!$repository->delete($id)) Response::error('برنامه پیدا نشد.', 404);
            Response::success(['message' => 'برنامه حذف شد.']);
        })(),

        default => Response::error('اکشن نامعتبر است.', 400),
    };

} catch (Throwable $e) {
    Response::error(APP_DEBUG ? $e->getMessage() : 'خطای سرور', 500);
}