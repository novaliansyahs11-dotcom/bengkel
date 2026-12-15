<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model
{
    protected $fillable=['code','customer_id','motorcycle_id','service_id','mechanic_id','booking_date','booking_time','complaint','status','admin_note'];
    protected function casts(): array{return ['booking_date'=>'date'];}
    public function customer(){return $this->belongsTo(Customer::class);}
    public function motorcycle(){return $this->belongsTo(Motorcycle::class);}
    public function service(){return $this->belongsTo(Service::class);}
    public function mechanic(){return $this->belongsTo(Mechanic::class);}
    public function details(){return $this->hasMany(BookingDetail::class);}
    public function history(){return $this->hasOne(ServiceHistory::class);}
    public function transaction(){return $this->hasOne(Transaction::class);}
}
