<?php

declare(strict_types=1);

namespace GROW\Support;

/**
 * کلاس پاسخ‌های استاندارد JSON
 */
final class Response
{
    /**
     * ارسال پاسخ موفق
     *
     * @param array<string, mixed> $data
     * @param int $statusCode
     * @return never
     */
    public static function success(array $data = [], int $statusCode = 200): never
    {
        self::send(['ok' => true, ...$data], $statusCode);
    }

    /**
     * ارسال پاسخ خطا
     *
     * @param string $message
     * @param int $statusCode
     * @return never
     */
    public static function error(string $message, int $statusCode = 400): never
    {
        self::send(['ok' => false, 'error' => $message], $statusCode);
    }

    /**
     * ارسال JSON
     *
     * @param array<string, mixed> $data
     * @param int $statusCode
     * @return never
     */
    private static function send(array $data, int $statusCode): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        
        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        
        exit;
    }
}