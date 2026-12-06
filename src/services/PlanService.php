<?php

declare(strict_types=1);

namespace GROW\Services;

use GROW\Repositories\PlanRepository;
use RuntimeException;

final class PlanService
{
    public function __construct(
        private readonly PlanRepository $repository
    ) {
    }

    public function save(array $input): array
    {
        $data = $this->validate($input);
        $id = $this->repository->save($data);

        return [
            'id' => $id,
            'message' => !empty($data['id']) ? 'برنامه به‌روزرسانی شد.' : 'برنامه ساخته شد.',
        ];
    }

    public function changeStatus(int $id, string $status): array
    {
        if (!in_array($status, ['pending', 'in_progress', 'done', 'failed', 'canceled'], true)) {
            throw new RuntimeException('وضعیت نامعتبر است.');
        }
        $this->repository->changeStatus($id, $status);
        return ['status' => $status, 'message' => 'وضعیت به‌روزرسانی شد.'];
    }

    private function validate(array $input): array
    {
        $title = trim((string) ($input['title'] ?? ''));
        $type = (string) ($input['type'] ?? 'daily');
        $status = (string) ($input['status'] ?? 'pending');

        if (mb_strlen($title) < 2) {
            throw new RuntimeException('عنوان حداقل ۲ کاراکتر.');
        }

        $start_time = null;
        $end_time = null;
        if ($type === 'daily') {
            $start_time = $input['start_time'] ?? null;
            $end_time = $input['end_time'] ?? null;
            
            if (!empty($start_time) && !preg_match('/^\d{2}:\d{2}$/', $start_time)) $start_time = null;
            if (!empty($end_time) && !preg_match('/^\d{2}:\d{2}$/', $end_time)) $end_time = null;
        }

        $day_of_week = null;
        if ($type === 'weekly' && isset($input['day_of_week']) && is_numeric($input['day_of_week'])) {
            $day_of_week = (int) $input['day_of_week'];
        }

        $week_of_month = null;
        if ($type === 'monthly' && isset($input['week_of_month']) && is_numeric($input['week_of_month'])) {
            $week_of_month = (int) $input['week_of_month'];
        }

        return [
            'id' => (int) ($input['id'] ?? 0),
            'title' => $title,
            'description' => trim((string) ($input['description'] ?? '')),
            'type' => $type,
            'status' => $status,
            'day_of_week' => $day_of_week,
            'week_of_month' => $week_of_month,
            'start_time' => $start_time,
            'end_time' => $end_time,
        ];
    }
}