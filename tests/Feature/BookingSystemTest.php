<?php
namespace Tests\Feature;
use App\Models\{User,Customer,Motorcycle,Service};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class BookingSystemTest extends TestCase
{
    use RefreshDatabase;
    public function test_landing_page_and_login_pages_are_available(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }
    public function test_customer_cannot_access_admin_pages(): void
    {
        $user=User::create(['name'=>'Pelanggan','email'=>'customer@example.com','password'=>'password','role'=>'pelanggan']);
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin=User::create(['name'=>'Admin','email'=>'admin@example.com','password'=>'password','role'=>'admin']);
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }
    public function test_customer_can_create_motorcycle_and_booking(): void
    {
        $user=User::create(['name'=>'Pelanggan','email'=>'customer@example.com','password'=>'password','role'=>'pelanggan']);
        $customer=Customer::create(['user_id'=>$user->id,'phone'=>'0812','address'=>'Jakarta']);
        $service=Service::create(['name'=>'Ganti Oli','description'=>'Oli mesin','estimated_price'=>65000,'duration_minutes'=>30,'is_active'=>true]);
        $response=$this->actingAs($user)->post('/pelanggan/motorcycles',['brand'=>'Honda','type'=>'Vario','year'=>2024,'plate_number'=>'B 1234 XYZ']);
        $response->assertRedirect();
        $motor=Motorcycle::first();
        $response=$this->actingAs($user)->post('/pelanggan/bookings',['motorcycle_id'=>$motor->id,'service_id'=>$service->id,'booking_date'=>now()->addDay()->toDateString(),'booking_time'=>'08:00','complaint'=>'Mesin kasar']);
        $response->assertRedirect();
        $this->assertDatabaseHas('bookings',['customer_id'=>$customer->id,'motorcycle_id'=>$motor->id,'status'=>'menunggu']);
    }
}
