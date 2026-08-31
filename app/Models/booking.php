<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    protected $fillable = ['user_id', 'kost_id', 'start_date', 'duration_months', 'total_price', 'status', 'payment_deadline'];

    protected $casts = [
        'start_date' => 'date',
        'payment_deadline' => 'datetime',
    ];
    
    public function user() { return $this->belongsTo(User::class); }
    public function kost() { return $this->belongsTo(Kost::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}