<?php

namespace App\Models;

use Orchid\Screen\AsSource;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationApiToken extends Model
{    
    use AsSource;

    protected $fillable = [
        'organization_id',
        'name',
        'token',
        'hash',
        'token_prefix',
        'last_used_at',
        'expires_at',
        'is_active',
        'permissions',
        'rate_limit',
        'ip_restrictions',
        'user_agent_restrictions',
        'metadata'
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'permissions' => 'array',
        'ip_restrictions' => 'array',
        'user_agent_restrictions' => 'array',
        'metadata' => 'array'
    ];

    protected $hidden = [
        'token',
        'hash'
    ];

    /**
     * Генерация нового токена
     */
    public static function generateToken(): array
    {
        $plainToken = Str::random(40);
        $prefix = substr($plainToken, 0, 6);
        $tokenHash = hash('sha256', $plainToken);
        
        return [
            'plain_token' => $plainToken,
            'prefix' => $prefix,
            'hash' => $tokenHash
        ];
    }

    /**
     * Проверка токена
     */
    public static function checkToken(string $token): ?self
    {
        $tokenHash = hash('sha256', $token);
        
        return self::where('hash', $tokenHash)
            ->where('is_active', true)
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->first();
    }

    /**
     * Связь с организацией
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organizations::class);
    }

    /**
     * Проверка разрешений
     */
    public function hasPermission(string $permission): bool
    {
        if (empty($this->permissions)) {
            return true; // Если нет ограничений, доступ разрешен
        }
        
        return in_array($permission, $this->permissions) || 
               in_array('*', $this->permissions); // Звездочка = все права
    }

    /**
     * Проверка IP
     */
    public function isIpAllowed(string $ip): bool
    {
        if (empty($this->ip_restrictions)) {
            return true;
        }
        
        foreach ($this->ip_restrictions as $range) {
            if ($this->ipInRange($ip, $range)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Проверка User-Agent
     */
    public function isUserAgentAllowed(string $userAgent): bool
    {
        if (empty($this->user_agent_restrictions)) {
            return true;
        }
        
        foreach ($this->user_agent_restrictions as $pattern) {
            if (preg_match($pattern, $userAgent)) {
                return true;
            }
        }
        
        return false;
    }

    private function ipInRange($ip, $range): bool
    {
        if (strpos($range, '/') !== false) {
            // CIDR notation
            list($subnet, $mask) = explode('/', $range);
            $ipLong = ip2long($ip);
            $subnetLong = ip2long($subnet);
            $maskLong = -1 << (32 - $mask);
            
            return ($ipLong & $maskLong) == ($subnetLong & $maskLong);
        }
        
        // Single IP
        return $ip === $range;
    }

    /**
     * Scope для активных токенов
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Обновить время последнего использования
     */
    public function markAsUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }
}