<?php

namespace App\Models;

use Carbon\Carbon;
use Orchid\Screen\AsSource;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documents extends Model
{
    use AsSource;

    protected $fillable = [
        'title',
        'uuid',
        'organization_id',
        'status_id',
        'initiator',
        'expires_at',
        'description',
        'meta'
    ];

    protected static function booted()
    {
        static::creating(function ($document) {
            $document->uuid = (string) Str::uuid();
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organizations::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(DocumentFiles::class, 'document_id', 'id');
    }


    public function signers(): HasMany
    {
        return $this->hasMany(DocumentSigners::class, 'document_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(DocumentStatus::class);
    }

    public static function getChartMetrics(): array
    {
        $fromDate = Carbon::now()->subDays(9)->startOfDay();

        $stats = self::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', $fromDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $labels = [];
        $values = [];

        for ($i = 9; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');

            $labels[] = Carbon::parse($date)->format('d.m');
            $values[] = $stats[$date]->total ?? 0;
        }
        
         return [
            'name'   => 'Принятые документы',
            'values' => $values,
            'labels' => $labels,
        ];
    }

}
