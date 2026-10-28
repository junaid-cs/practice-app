<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  public  function register(Request $request){
      $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required|confirmed'
      ]);

     $user = User::create($data);
      if($user){
        return redirect()->route('login');
      }

    }
    public function login(Request $request){
        $check = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        if( Auth::attempt($check)){
            return redirect()->route('dashboard');
        }
        else{
            return redirect()->route('login')->with('message','somthing went wrong');
        }
        
    }

    public function dashboard(){
              return view('auth.dashboard');
        
    }
    public function logout()  {
        Auth::logout();
        return view('auth.login');
    }
}
