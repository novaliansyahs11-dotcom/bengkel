<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Motorcycle extends Model
{
    protected $fillable=['customer_id','brand','type','year','plate_number','frame_number','engine_number'];
    public function customer(){return $this->belongsTo(Customer::class);}
    public function bookings(){return $this->hasMany(Booking::class);}
}
