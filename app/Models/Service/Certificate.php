<?php

namespace App\Models\Service;

use App\Models\Auth\User;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Certificate extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'user_id',
        'track_id',
        'certificate_number',
        'verification_code',
        'snapshot',
        'pdf_media_id',
        'issued_at',
        'revoked_at',
        'revocation_reason',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'issued_at' => 'datetime',
        'revoked_at' => 'datetime',
        'certificate_number' => 'string',
        'verification_code' => 'string',
        'snapshot' => 'array',
        'pdf_media_id' => 'integer',
        'issued_at' => 'datetime',
        'revoked_at' => 'datetime',
        'revocation_reason' => 'string',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function pdfMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'pdf_media_id');
    }

    // Scopes
    public function scopeValid($query)
    {
        return $query->whereNull('revoked_at');
    }

    public function scopeRevoked($query)
    {
        return $query->whereNotNull('revoked_at');
    }

    public function scopeByVerificationCode($query, string $code)
    {
        return $query->where('verification_code', $code);
    }

    // Methods
    public function isValid(): bool
    {
        return $this->revoked_at === null;
    }

    public function revoke(string $reason): void
    {
        $this->revoked_at = now();
        $this->revocation_reason = $reason;
        $this->save();
    }

    public function getVerificationUrl(): string
    {
        return route('certificates.verify', ['code' => $this->verification_code]);
    }

    public function getSnapshotData(): array
    {
        $defaults = [
            'user_name' => $this->user->name,
            'track_title' => $this->track->title,
            'section_name' => $this->track->section->name,
            'hours' => $this->track->estimated_hours,
            'score' => 100, // Could be calculated from enrollment
            'issued_at' => $this->issued_at?->format('Y-m-d'),
            'certificate_number' => $this->certificate_number,
            'verification_code' => $this->verification_code,
            'instructor_name' => $this->track->mentors->first()?->name ?? 'Merge Academy',
        ];

        return array_merge($defaults, $this->snapshot ?? []);
    }
}
