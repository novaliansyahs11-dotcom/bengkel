<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Mechanic extends Model
{
    protected $fillable=['name','phone','specialization','is_active'];
    protected function casts(): array{return ['is_active'=>'boolean'];}
    public function bookings(){return $this->hasMany(Booking::class);}
}
