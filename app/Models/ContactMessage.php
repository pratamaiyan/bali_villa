<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    /**
     * Pilihan subjek: kunci => label.
     */
    public const SUBJECTS = [
        'booking' => 'Pertanyaan pemesanan',
        'partnership' => 'Kerja sama',
        'complaint' => 'Keluhan',
        'feedback' => 'Feedback & saran',
        'other' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'is_read',
        'read_at',
        'read_by',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function reader()
    {
        return $this->belongsTo(User::class, 'read_by');
    }

    public function markAsRead(?int $adminId): void
    {
        if (! $this->is_read) {
            $this->update(['is_read' => true, 'read_at' => now(), 'read_by' => $adminId]);
        }
    }

    public function markAsUnread(): void
    {
        $this->update(['is_read' => false, 'read_at' => null, 'read_by' => null]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getSubjectLabelAttribute(): string
    {
        return self::SUBJECTS[$this->subject] ?? ucfirst($this->subject);
    }
}
