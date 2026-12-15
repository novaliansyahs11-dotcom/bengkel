<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model
{
    protected $fillable=['code','booking_id','total_amount','payment_method','payment_status','paid_at'];
    protected function casts(): array{return ['paid_at'=>'datetime','total_amount'=>'decimal:2'];}
    public function booking(){return $this->belongsTo(Booking::class);}
}
