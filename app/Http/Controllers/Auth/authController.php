<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;

class authController extends Controller
{
    public function adminLogin(){
        return view('Auth.admin');
    } 
    public function adminCheckLogin(Request $request){
        $credentials=$request->validate([
            'email'=>['required','email'],
            'password'=>['required']
        ]);
        $admin=Admin::where('email',$credentials['email'])->first();
        if($admin && Hash::check($credentials['password'],$admin->password))
         {
            Auth::guard('admin')->login($admin);
            return redirect()->route('dashboard.index')->with('success','welcome');
         }
         return redirect()->back()->withErrors(['email'=>'Invalid credentials']);
        
   }

    public function userLogin(){
        return view('Auth.user');
    }
    public function userCheckLogin(Request $request){
        $credentials=$request->validate([
            'email'=>['required','email'],
            'password'=>['required']
        ]);
        $user=User::where('email',$credentials['email'])->first();
        if($user && Hash::check($credentials['password'],$user->password))
         {
            Auth::guard('web')->login($user);
            return redirect()->route('home.index')->with('success','welcome');
         }
         return redirect()->back()->withErrors(['email'=>'Invalid credentials']);
        
   }
     public function userRegister(){
        return view('Auth.register');
    }
     public function userCheckRegister(Request $request){
        $input=$request->validate([
            'name'=>['required'],
            'email'=>['required','email'],
            'password'=>['required']
        ]);
        User::create($input);
         return redirect()->route('home.index')->with('success','you can login');
        
   }

   public function adminLogout(Request $request){
    $guard=['admin','web'];
    foreach($guard as $guard){
        if(Auth::guard($guard)->check()){
            Auth::guard($guard)->logout();
        }
    }
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home.index');
   }
}

