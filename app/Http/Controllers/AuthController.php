<?php
namespace App\Http\Controllers;
use App\Models\{Customer,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function loginForm(){ return view('auth.login'); }
    public function login(Request $request){
        $credentials=$request->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($credentials,$request->boolean('remember'))){
            $request->session()->regenerate();
            return redirect()->intended(Auth::user()->isAdmin()?'/admin/dashboard':'/pelanggan/dashboard');
        }
        return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
    }
    public function registerForm(){return view('auth.register');}
    public function register(Request $request){
        $data=$request->validate([
            'name'=>'required|string|max:100','email'=>'required|email|unique:users,email',
            'phone'=>'required|string|max:20','address'=>'nullable|string|max:500',
            'password'=>'required|string|min:8|confirmed'
        ]);
        $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone'],'address'=>$data['address']??null,'role'=>'pelanggan','password'=>Hash::make($data['password'])]);
        Customer::create(['user_id'=>$user->id,'phone'=>$data['phone'],'address'=>$data['address']??null]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/pelanggan/dashboard')->with('success','Registrasi berhasil.');
    }
    public function logout(Request $request){
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect('/');
    }
}
