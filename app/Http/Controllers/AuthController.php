<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(){
        return view('user');
    }
     public function showlogin(){
        return view('login');
    }
    public function admin(){
        return view('admin');
    }
    public function karyawan(){
        return view('karyawan');
    }
    public function tambahdata(){
        return view('tambahdata');
    }
    public function ourprogam(){
        return view('ourprogam');
    }
    public function profile(){
        return view('profile');

    }    public function user(){
        return view('user');
    }
    public function alumni(){
        return view('data_alumni');
    }
    public function infoloker(){
        return view('infoloker');
    }
    private function getUsers() : array{

     return [                                          
     
    [
     'email'=> 'admin@gmail.com',
      'password'=> '$2y$12$/nvuF4RF.PXa1ner0ynbiujsZFt.UISk8P3AamAs3TeKeiuFOPVKm',
      
    ],
    [
        'email'=>'user@gmail.com',
        'password'=>'$2y$12$l2eUbwXXUrqgEi2Msm4x4unsT87lfu02MIRftmc80.CJJ4yT7ioSG',
        
    ],
];
        
    }
public function login(Request $request){
    $auth =$request->only('email','password');
    foreach($this->getUsers()as $user){
        if($user['email']==$auth['email']
        && Hash::check($auth['password'],$user['password'])
        ){
       session::put('user', $user);
       return redirect()->route('dashboard');
        }
}
return back()->withError(['error'=>'username atau password salah!']);
}
public function dashboard(){
    if(!Session::has('user')){
        return view('login');
    }
    $user = Session::get('user');
    return view('admin',compact('user'));

}
public function logout(){
    Session::forget('user');
    return redirect()->route('login');
}

}