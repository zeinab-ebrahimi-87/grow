<?php

declare(strict_types=1);

namespace GROW\Repositories;

use PDO;

final class PlanRepository
{
    public function __construct(
        private readonly PDO $db
    ) {
    }

    public function findByType(string $type): array
    {
        $sql = match ($type) {
            'daily'   => "SELECT * FROM plans WHERE type = 'daily' ORDER BY start_time, id",
            'weekly'  => "SELECT * FROM plans WHERE type = 'weekly' ORDER BY day_of_week, id",
            'monthly' => "SELECT * FROM plans WHERE type = 'monthly' ORDER BY week_of_month, id",
            default   => "SELECT * FROM plans WHERE type = ? ORDER BY id",
        };

        $stmt = $this->db->prepare($sql);
        $stmt->execute(in_array($type, ['daily', 'weekly', 'monthly']) ? [] : [$type]);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM plans WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function save(array $data): int
    {
        $id = (int) ($data['id'] ?? 0); 

        if ($id > 0) {
            // آپدیت رکورد قبلی
            $stmt = $this->db->prepare(
                "UPDATE plans 
                SET title = ?, description = ?, type = ?, status = ?, 
                    day_of_week = ?, week_of_month = ?, start_time = ?, end_time = ?
                WHERE id = ?"
            );
            $stmt->execute([
                $data['title'],
                $data['description'] ?? '',
                $data['type'],
                $data['status'],
                $data['day_of_week'],
                $data['week_of_month'],
                $data['start_time'],
                $data['end_time'],
                $id,
            ]);
            return $id;
        }

        // ایجاد رکورد جدید
        $stmt = $this->db->prepare(
            "INSERT INTO plans (title, description, type, start_date, status, day_of_week, week_of_month, start_time, end_time)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['type'],
            date('Y-m-d'),
            $data['status'],
            $data['day_of_week'],
            $data['week_of_month'],
            $data['start_time'],
            $data['end_time'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM plans WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function changeStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare("UPDATE plans SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
}