<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ServiceHistory extends Model
{
    protected $fillable=['booking_id','motorcycle_id','mechanic_action','total_cost','notes'];
    public function booking(){return $this->belongsTo(Booking::class);}
    public function motorcycle(){return $this->belongsTo(Motorcycle::class);}
}
