<?php
namespace App\Http\Controllers;
use App\Models\{Booking,Customer,Motorcycle,Mechanic,Service,Transaction,ServiceHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AdminController extends Controller
{
    public function dashboard(){
        $stats=[
            'customers'=>Customer::count(),'bookings'=>Booking::count(),
            'waiting'=>Booking::where('status','menunggu')->count(),'confirmed'=>Booking::where('status','dikonfirmasi')->count(),
            'done'=>Booking::where('status','selesai')->count(),'cancelled'=>Booking::where('status','dibatalkan')->count(),
            'revenue'=>Transaction::where('payment_status','lunas')->sum('total_amount')
        ];
        $monthly=Booking::whereYear('created_at',now()->year)->get()->groupBy(fn($b)=>(int)$b->created_at->format('n'))->map->count();
        $revenue=Transaction::where('payment_status','lunas')->whereYear('created_at',now()->year)->get()->groupBy(fn($t)=>(int)$t->created_at->format('n'))->map(fn($rows)=>$rows->sum('total_amount'));
        $latest=Booking::with(['customer.user','motorcycle','service'])->latest()->take(8)->get();
        return view('admin.dashboard',compact('stats','monthly','revenue','latest'));
    }
    public function customers(){ $customers=Customer::with('user','motorcycles')->paginate(10); return view('admin.customers',compact('customers')); }
    public function mechanicIndex(){ $mechanics=Mechanic::paginate(10); return view('admin.mechanics',compact('mechanics')); }
    public function mechanicStore(Request $r){Mechanic::create($r->validate(['name'=>'required','phone'=>'nullable','specialization'=>'nullable','is_active'=>'boolean']));return back()->with('success','Mekanik berhasil ditambahkan.');}
    public function mechanicDestroy(Mechanic $mechanic){$mechanic->delete();return back()->with('success','Mekanik berhasil dihapus.');}
    public function motorcycles(){ $motorcycles=Motorcycle::with('customer.user')->paginate(10); return view('admin.motorcycles',compact('motorcycles')); }
    public function motorcycleStore(Request $r){
        $data=$r->validate(['customer_id'=>'required|exists:customers,id','brand'=>'required','type'=>'required','year'=>'required|integer','plate_number'=>'required|unique:motorcycles,plate_number','frame_number'=>'nullable','engine_number'=>'nullable']);
        Motorcycle::create($data);return back()->with('success','Motor berhasil ditambahkan.');
    }
    public function motorcycleDestroy(Motorcycle $motorcycle){$motorcycle->delete();return back()->with('success','Motor berhasil dihapus.');}
    public function services(){ $services=Service::paginate(10); return view('admin.services',compact('services')); }
    public function serviceStore(Request $r){Service::create($r->validate(['name'=>'required','description'=>'nullable','estimated_price'=>'required|numeric|min:0','duration_minutes'=>'required|integer|min:1','is_active'=>'boolean']));return back()->with('success','Layanan berhasil disimpan.');}
    public function serviceUpdate(Request $r,Service $service){$service->update($r->validate(['name'=>'required','description'=>'nullable','estimated_price'=>'required|numeric|min:0','duration_minutes'=>'required|integer|min:1','is_active'=>'boolean']));return back()->with('success','Layanan berhasil diperbarui.');}
    public function serviceDestroy(Service $service){$service->delete();return back()->with('success','Layanan berhasil dihapus.');}
    public function bookings(Request $r){
        $query=Booking::with(['customer.user','motorcycle','service','mechanic'])->latest();
        if($r->filled('search')){$s=$r->search;$query->where('code','like',"%$s%")->orWhereHas('customer.user',fn($q)=>$q->where('name','like',"%$s%"));}
        if($r->filled('status'))$query->where('status',$r->status);
        $bookings=$query->paginate(10)->withQueryString();
        $mechanics=Mechanic::where('is_active',true)->get();
        return view('admin.bookings',compact('bookings','mechanics'));
    }
    public function bookingShow(Booking $booking){$booking->load(['customer.user','motorcycle','service','mechanic','history','transaction']);return view('admin.booking-show',compact('booking')); }
    public function bookingUpdate(Request $r,Booking $booking){
        $data=$r->validate(['status'=>'required|in:menunggu,dikonfirmasi,dikerjakan,selesai,ditolak,dibatalkan','mechanic_id'=>'nullable|exists:mechanics,id','booking_date'=>'nullable|date','booking_time'=>'nullable','admin_note'=>'nullable']);
        $booking->update($data);
        if($data['status']==='selesai'&&!$booking->history){
            ServiceHistory::create(['booking_id'=>$booking->id,'motorcycle_id'=>$booking->motorcycle_id,'mechanic_action'=>'Servis telah dikerjakan','total_cost'=>$booking->service->estimated_price,'notes'=>$data['admin_note']??null]);
            Transaction::firstOrCreate(['booking_id'=>$booking->id],['code'=>'TRX-'.$booking->code,'total_amount'=>$booking->service->estimated_price,'payment_method'=>'tunai','payment_status'=>'belum_bayar']);
        }
        return back()->with('success','Status booking berhasil diperbarui.');
    }
    public function transactions(){ $transactions=Transaction::with(['booking.customer.user','booking.motorcycle'])->latest()->paginate(10); return view('admin.transactions',compact('transactions')); }
    public function transactionUpdate(Request $r,Transaction $transaction){
        $data=$r->validate(['payment_status'=>'required|in:belum_bayar,lunas,dibatalkan','payment_method'=>'required|in:tunai,transfer']);
        if($data['payment_status']==='lunas')$data['paid_at']=now();
        $transaction->update($data);return back()->with('success','Transaksi berhasil diperbarui.');
    }
    public function reports(){
        $monthly=Booking::whereYear('created_at',now()->year)->get()->groupBy(fn($b)=>(int)$b->created_at->format('n'))->map->count();
        $revenue=Transaction::where('payment_status','lunas')->whereYear('created_at',now()->year)->get()->groupBy(fn($t)=>(int)$t->created_at->format('n'))->map(fn($rows)=>$rows->sum('total_amount'));
        $rows=ServiceHistory::with('booking.customer.user','motorcycle')->latest()->paginate(10);
        return view('admin.reports',compact('monthly','revenue','rows'));
    }
}
