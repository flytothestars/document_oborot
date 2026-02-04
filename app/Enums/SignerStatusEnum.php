<?php

namespace App\Enums;

enum SignerStatusEnum: string
{
    case PENDING = 1;
    case WAITING_PREVIOUS = 2;
    case VIEWED = 3;
    case SIGNED = 4;
    case REJECTED = 5;

    case EXPIRED = 6;
    case REVOKED = 7;
    case ERROR = 8;

    public function slug(): string
    {
        return match ($this) {
            self::PENDING => 'pending',
            self::WAITING_PREVIOUS => 'waiting_previous',
            self::VIEWED => 'viewed',
            self::SIGNED => 'signed',
            self::REJECTED => 'rejected',
            self::EXPIRED => 'expired',
            self::REVOKED => 'revoked',
            self::ERROR => 'error',
        };
    }

    /**
     * Получить enum по slug
     */
    public static function fromSlug(string $slug): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->slug() === $slug) {
                return $case;
            }
        }

        return null;
    }
}
