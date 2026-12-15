<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model
{
    protected $fillable=['name','description','estimated_price','duration_minutes','is_active'];
    protected function casts(): array{return ['estimated_price'=>'decimal:2','is_active'=>'boolean'];}
    public function bookings(){return $this->hasMany(Booking::class);}
}
