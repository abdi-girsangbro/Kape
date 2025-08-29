<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'date', 'start_time', 'division_id', 'type', 'status',
        'approval_status', 'location', 'participants', 'created_by',
        'approved_by', 'approved_at', 'rejection_reason',
    ];

    protected $casts = [
    'date' => 'date', // Tambahkan ini
    'participants' => 'array',
    'approved_at' => 'datetime',
    'time' => 'datetime:H:i',
];

    // Relasi
    public function division() { return $this->belongsTo(Division::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
    public function photos() { return $this->hasMany(Photo::class); }

    // Scope
    public function scopeApproved($query) { return $query->where('approval_status', 'approved'); }
    public function scopePending($query) { return $query->where('approval_status', 'pending'); }
    public function scopeRejected($query) { return $query->where('approval_status', 'rejected'); }
    
    // Helper
    public function isApproved() { return $this->approval_status === 'approved'; }
    public function isRejected() { return $this->approval_status === 'rejected'; }

    //==============================================//
    //== BAGIAN YANG DITAMBAHKAN UNTUK PERSETUJUAN ==//
    //==============================================//

    /**
     * Menyetujui kegiatan.
     */
    public function approve()
    {
        $this->approval_status = 'approved';
        $this->approved_by = auth()->id();
        $this->approved_at = now();
        $this->rejection_reason = null; // Hapus alasan penolakan jika ada
        $this->save();
    }

    /**
     * Menolak kegiatan dengan alasan.
     */
    public function reject($reason = null)
    {
        $this->approval_status = 'rejected';
        $this->approved_by = auth()->id(); // Tetap catat siapa yang memproses
        $this->approved_at = now(); // Catat waktu penolakan
        $this->rejection_reason = $reason;
        $this->save();
    }

    /**
     * Mengembalikan kegiatan ke status pending.
     */
    public function markAsPending()
    {
        $this->approval_status = 'pending';
        $this->approved_by = null;
        $this->approved_at = null;
        $this->rejection_reason = null;
        $this->save();
    }

    public function getDisplayStatusAttribute()
    {
        // Jika status sudah diatur manual (misal: oleh admin), gunakan itu.
        if ($this->status === 'Selesai' || $this->status === 'Dibatalkan') {
            return $this->status;
        }

        // Jika tidak, hitung status berdasarkan tanggal.
        if (today()->isAfter($this->date)) {
            return 'Selesai';
        }

        if (today()->isSameDay($this->date)) {
            return 'Berlangsung';
        }

        return 'Terjadwal'; // Default untuk kegiatan di masa depan
    }
}