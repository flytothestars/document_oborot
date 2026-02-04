<?php

namespace App\Enums;

enum DocumentStatusEnum: int
{
    case NOT_SIGNED = 1;
    case SENT_FOR_SIGNATURE = 2;
    case RE_SENT = 3;

    case SIGNED_BY_COMPANY = 4;
    case SIGNED_BY_CLIENT = 5;
    case FULLY_SIGNED = 6;

    case REVOKED_BY_COMPANY = 7;
    case REVOKED_BY_CLIENT = 8;
    case COMPANY_INITIATED_TERMINATION = 9;

    case CLIENT_REFUSED_TO_TERMINATE = 10;
    case CLIENT_REFUSED_TO_SIGN_CONTRACT = 11;

    case TERMINATED = 12;
    case EXPIRED = 13;

    /**
     * slug для enum
     */
    public function slug(): string
    {
        return match ($this) {
            self::NOT_SIGNED => 'not_signed',
            self::SENT_FOR_SIGNATURE => 'sent_for_signature',
            self::RE_SENT => 're_sent',

            self::SIGNED_BY_COMPANY => 'signed_by_company',
            self::SIGNED_BY_CLIENT => 'signed_by_client',
            self::FULLY_SIGNED => 'fully_signed',

            self::REVOKED_BY_COMPANY => 'revoked_by_company',
            self::REVOKED_BY_CLIENT => 'revoked_by_client',
            self::COMPANY_INITIATED_TERMINATION => 'company_initiated_termination',

            self::CLIENT_REFUSED_TO_TERMINATE => 'client_refused_to_terminate',
            self::CLIENT_REFUSED_TO_SIGN_CONTRACT => 'client_refused_to_sign_contract',

            self::TERMINATED => 'terminated',
            self::EXPIRED => 'expired',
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
