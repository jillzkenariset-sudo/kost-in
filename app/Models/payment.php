<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $fillable = ['booking_id', 'amount', 'status', 'payment_method', 'proof_image', 'paid_at'];

    public function getProofImageUrlAttribute(): ?string
    {
        if (!$this->proof_image) return null;
        if (str_starts_with($this->proof_image, 'http')) return $this->proof_image;
        return asset($this->proof_image);
    }

    public function booking() { return $this->belongsTo(Booking::class); }
}