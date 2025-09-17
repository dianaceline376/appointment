<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use App\Models\User;
use App\Mail\ForgotPasswordMail;
use Mail;
use Str;
class authcontroller extends Controller
{
    public function login()
    {
     if(!empty(Auth::check()))
      {
        if(Auth::user()->user_type ==1){
            return redirect('admin/dashboard');
        }
        elseif (Auth::user()->user_type ==2) {
            return redirect('staff/dashboard');
        }
        elseif (Auth::user()->user_type ==3) {
            return redirect('client/dashboard');
        }
        
      }else
        return view('auth.login');
    }
    public function authlogin(Request $request)
    {
      $remember = !empty($request->remember)? true:false;
      if(Auth::attempt(['email'=>$request->email,'password'=>$request->password],$remember))
      {
        if(Auth::user()->user_type ==1){
            return redirect('admin/dashboard');
        }
        elseif (Auth::user()->user_type ==2) {
            return redirect('staff/dashboard');
        }
          elseif (Auth::user()->user_type ==3) {
            return redirect('client/dashboard');
        }

       
    }
   else
    {
      return redirect()->back()->with('error','please enter correct email and password');
    }
  }
  public function forgotpassword(){
    return view('auth.forgot');
  }
  public function postforgotpassword(Request $request){
  $user= User::getEmailSingle($request->email);
  if(!empty($user))
  {
    $user->remember_token=Str::random(30);
    $user->save();
Mail::to($user->email)->send(new ForgotPasswordMail($user));
return redirect()->back()->with('success','Check your email for password reset');
  }
  else{
    return redirect()->back()->with('error','Email not found in the system');
  }
  }
  public function reset($remember_token){
    $user= User::getTokenSingle($remember_token);
    if(!empty($user))
    {
      $data['user']=$user;
return view('auth.reset',$data);
    }
    else{
      abort(404);
    }
  }
  public function postreset($token, Request $request){
    if($request->password==$request->cpassword){
    $user= User::getTokenSingle($remember_token);
    $user->password=Hash::make($request->password);
    $user->save();
    return redirect('login')->with('success',"Password successfully reset");
    }
    else{
        return redirect()->back()->with('error','Password and Confirm Password does not match');
    }
  }
  public function logout()
  {
    Auth::logout();
    return redirect (url(''));
}
}
