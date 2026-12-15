<?php
namespace App\Http\Controllers;
use App\Models\{Booking,Motorcycle,Service,Schedule,ServiceHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class CustomerController extends Controller
{
    private function customer(Request $r){return $r->user()->customer;}
    public function dashboard(Request $r){$c=$this->customer($r);$stats=['motor'=>Motorcycle::where('customer_id',$c->id)->count(),'booking'=>Booking::where('customer_id',$c->id)->count(),'waiting'=>Booking::where('customer_id',$c->id)->where('status','menunggu')->count(),'done'=>Booking::where('customer_id',$c->id)->where('status','selesai')->count()];$latest=Booking::with(['motorcycle','service'])->where('customer_id',$c->id)->latest()->take(5)->get();return view('customer.dashboard',compact('stats','latest')); }
    public function profile(Request $r){return view('customer.profile',['user'=>$r->user(),'customer'=>$this->customer($r)]);}
    public function profileUpdate(Request $r){$data=$r->validate(['name'=>'required','phone'=>'required','address'=>'nullable']);$r->user()->update(['name'=>$data['name'],'phone'=>$data['phone'],'address'=>$data['address']??null]);$r->user()->customer->update(['phone'=>$data['phone'],'address'=>$data['address']??null]);return back()->with('success','Profil diperbarui.');}
    public function motorcycles(Request $r){$motorcycles=Motorcycle::where('customer_id',$this->customer($r)->id)->paginate(10);return view('customer.motorcycles',compact('motorcycles')); }
    public function motorcycleStore(Request $r){$data=$r->validate(['brand'=>'required','type'=>'required','year'=>'required|integer','plate_number'=>'required|unique:motorcycles,plate_number','frame_number'=>'nullable','engine_number'=>'nullable']);$data['customer_id']=$this->customer($r)->id;Motorcycle::create($data);return back()->with('success','Motor berhasil ditambahkan.');}
    public function motorcycleDestroy(Request $r,Motorcycle $motorcycle){abort_unless($motorcycle->customer_id=== $this->customer($r)->id,403);$motorcycle->delete();return back()->with('success','Motor berhasil dihapus.');}
    public function services(){return view('customer.services',['services'=>Service::where('is_active',true)->get()]);}
    public function bookingCreate(Request $r){$c=$this->customer($r);return view('customer.booking-create',['motorcycles'=>Motorcycle::where('customer_id',$c->id)->get(),'services'=>Service::where('is_active',true)->get(),'schedules'=>Schedule::where('date','>=',today())->orderBy('date')->orderBy('time')->get()]);}
    public function bookingStore(Request $r){
        $c=$this->customer($r);
        $data=$r->validate(['motorcycle_id'=>'required|exists:motorcycles,id','service_id'=>'required|exists:services,id','booking_date'=>'required|date|after_or_equal:today','booking_time'=>'required','complaint'=>'nullable|max:1000']);
        abort_unless(Motorcycle::where('id',$data['motorcycle_id'])->where('customer_id',$c->id)->exists(),403);
        $count=Booking::where('booking_date',$data['booking_date'])->where('booking_time',$data['booking_time'])->whereNotIn('status',['ditolak','dibatalkan'])->count();
        abort_if($count>=4,422,'Slot pada waktu tersebut sudah penuh.');
        $booking=Booking::create(['code'=>'BM'.date('ymd').'-'.Str::upper(Str::random(5)),'customer_id'=>$c->id,...$data,'status'=>'menunggu']);
        $booking->details()->create(['service_id'=>$data['service_id'],'price'=>Service::findOrFail($data['service_id'])->estimated_price]);
        return redirect('/pelanggan/bookings/'.$booking->id)->with('success','Booking berhasil dibuat.');
    }
    public function bookings(Request $r){$c=$this->customer($r);$bookings=Booking::with(['motorcycle','service'])->where('customer_id',$c->id)->latest()->paginate(10);return view('customer.bookings',compact('bookings')); }
    public function bookingShow(Request $r,Booking $booking){abort_unless($booking->customer_id=== $this->customer($r)->id,403);$booking->load(['motorcycle','service','mechanic','history','transaction']);return view('customer.booking-show',compact('booking')); }
    public function bookingCancel(Request $r,Booking $booking){abort_unless($booking->customer_id=== $this->customer($r)->id,403);abort_unless(in_array($booking->status,['menunggu','dikonfirmasi']),422);$booking->update(['status'=>'dibatalkan']);return back()->with('success','Booking dibatalkan.');}
    public function history(Request $r){$c=$this->customer($r);$histories=ServiceHistory::with(['booking.service','motorcycle'])->whereHas('booking',fn($q)=>$q->where('customer_id',$c->id))->latest()->paginate(10);return view('customer.history',compact('histories')); }
}
