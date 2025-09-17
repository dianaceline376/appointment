<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Auth;
use Str;

class ClientController extends Controller
{
    public function list() {
    $data['getRecord']=User::getClient();
    $data['header_title']= "Client List";
    return view('admin.client.list',$data);
  }

   public function add() {
    $data['header_title']= "Add New Client";
    return view('admin.client.add',$data);
  }

  public function insert(Request $request) {
    request()->validate([
      'email'=>'required|email|unique:users'
    ]);

    $user= new User;
    $user->name=trim($request->name);
    $user->email=trim($request->email);
    $user->password=Hash::make($request->password);
    $user->user_type=3;
    $user->save();
    return redirect('admin/client/list')->with('success',"Client successfully created");
  }
}
